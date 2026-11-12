<?php

namespace Modules\Jobs\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use URL;
use Module;
use Modules\Jobs\Entities\Company;
use Modules\Jobs\Entities\Industry;
use Modules\Jobs\Entities\OwnershipType;
use Modules\Jobs\Entities\Job;
use Modules\Jobs\Entities\JobApplicant;
use Modules\Saas\Entities\Package;

use Modules\Location\Entities\City;
use Illuminate\Support\Str;

class EmployerController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */

    public function dashboard(Request $request)
    {
        $user = $request->user();

        $company = Company::where('user_id', $user->id)->first();

        if (!$company) {
            // Auto create first data company
            $company = Company::create([
                'user_id'       => $user->id,
                'company_name'  => $user->name,
                'company_email' => $user->email,
                'slug'          => "company_" . $user->id . rand(),
            ]);
        }

        $jobsBase = Job::where('company_id', $company->id);

        $total_jobs          = (clone $jobsBase)->count();
        $total_jobs_featured = (clone $jobsBase)->featured()->count();
        $active_jobs         = (clone $jobsBase)->where('is_active', 1)->count();
        $published_jobs      = (clone $jobsBase)->where('status', 'published')->count();
        $draft_jobs          = (clone $jobsBase)->where('status', 'draft')->count();

        $applicantsBase = JobApplicant::where('company_id', $company->id);

        $total_applicants = (clone $applicantsBase)->count();

        $rawStatusCounts = (clone $applicantsBase)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = collect(JobApplicant::STATUSES)
            ->mapWithKeys(function ($status) use ($rawStatusCounts) {
                return [$status => (int) ($rawStatusCounts[$status] ?? 0)];
            });

        $new_applicants = (clone $applicantsBase)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        $pending_review = $statusCounts['pending'] + $statusCounts['reviewed'];
        $shortlisted    = $statusCounts['shortlisted'];
        $interviews     = $statusCounts['interview'];
        $hired          = $statusCounts['approved'];
        $rejected       = $statusCounts['rejected'];

        $shortlist_rate = $total_applicants > 0
            ? (int) round((($shortlisted + $interviews + $hired) / $total_applicants) * 100)
            : 0;

        $response_rate = $total_applicants > 0
            ? (int) round((($total_applicants - $pending_review) / $total_applicants) * 100)
            : 0;

        $trendStart = now()->subDays(13)->startOfDay();

        $trendRows = (clone $applicantsBase)
            ->where('created_at', '>=', $trendStart)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $applicationTrend = collect(range(13, 0))->map(function ($daysAgo) use ($trendRows) {
            $date = now()->subDays($daysAgo);
            $key  = $date->toDateString();

            return [
                'label' => $date->format('d M'),
                'total' => (int) ($trendRows[$key] ?? 0),
            ];
        })->values();

        $recentApplicants = (clone $applicantsBase)
            ->with('jobDetail')
            ->orderBy('created_at', 'DESC')
            ->limit(6)
            ->get();

        $topJobs = (clone $jobsBase)
            ->withCount('applicants')
            ->orderByDesc('applicants_count')
            ->limit(5)
            ->get();

        $bestJob = $topJobs->first();

        $packages = [];

        if (Module::find('Saas')) {
            $packages = Package::active()->get();
        }

        $subscribed              = $user->subscribed();
        $currency_symbol         = config('app.CURRENCY_SYMBOL');
        $currency_code           = config('app.CURRENCY_CODE');
        $subscription_title      = null;
        $subscription_expires_in = 0;

        if ($subscribed) {
            $subscription_title      = $user->package->title;
            $subscription_expires_in = $user->package_ends_at->diffInDays();
        }

        return view('jobs::employer.dashboard',
            compact(
                'company',
                'total_jobs',
                'total_jobs_featured',
                'active_jobs',
                'published_jobs',
                'draft_jobs',
                'total_applicants',
                'new_applicants',
                'statusCounts',
                'pending_review',
                'shortlisted',
                'interviews',
                'hired',
                'rejected',
                'shortlist_rate',
                'response_rate',
                'applicationTrend',
                'recentApplicants',
                'topJobs',
                'bestJob',
                'packages',
                'subscribed',
                'currency_code',
                'currency_symbol',
                'subscription_title',
                'subscription_expires_in'
            )
        );
    }
    public function companyProfile(Request $request)
    {
        $company = Company::where('user_id',$request->user()->id)->first();
        $user_id = $request->user()->id;
        
        $industries = Industry::active()->get();
        $ownershipType = OwnershipType::active()->get();
        $cities = City::active()->get();

        $no_of_offices = Industry::active()->get();
        $no_of_employees = OwnershipType::active()->get();
        $established_in = City::active()->get();

        return view('jobs::employer.company-profile', compact(
            'company','industries','ownershipType','cities'
        ));
    }

    public function updateCompanyProfile(Request $request)
    {
       
        $request->validate([
                'company_id' => 'required',
                'company_name' => 'required|max:155', 
                'company_email' => 'required',
                'industry_id' => 'required',
            ]
        );
        $item = Company::findorFail($request->input('company_id'));

        $image = $request->file('logo');
        
        $inputData = $request->all();
        
        $inputData['slug'] = Str::slug($inputData['company_name'], '-') . '-' . $item->id;;
        
        if ($image != '')
        {
            $request->validate([
                'logo' => 'sometimes|required|mimes:jpg,jpeg,png,svg|max:20000', ], 
                ['logo.mimes' => __('The :attribute must be an jpg,jpeg,png,svg') , ]
            );
            $path_folder = public_path('storage/user_storage/'.$request->user()->id);

            $path = $path_folder."/".$item->logo;
            deleteImageWithPath($path);
            
            $image_name = "company_logo_" . rand() . '.' . $image->getClientOriginalExtension();
            $image->move($path_folder , $image_name);

            $inputData['logo'] = $image_name;
        }
        
        !$request->filled('is_active') ?  $inputData['is_active'] = false : $inputData['is_active'] = true;

        !$request->filled('is_featured') ?  $inputData['is_featured'] = false : $inputData['is_featured'] = true;

        $item->update($inputData);

        return back()->with('success', __('Updated successfully'));
        
    }

    

    
}
