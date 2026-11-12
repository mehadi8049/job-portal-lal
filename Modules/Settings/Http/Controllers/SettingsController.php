<?php

namespace Modules\Settings\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use DateTimeZone;
use JoeDixon\Translation\Drivers\Translation;
use Modules\Jobs\Entities\Company;
use Modules\Jobs\Entities\Industry;
use Modules\Jobs\Entities\OwnershipType;
use Modules\Jobs\Entities\Job;
use Modules\Jobs\Entities\JobApplicant;
use Modules\Saas\Entities\Package;

use Modules\User\Entities\User;

class SettingsController extends Controller
{

    public function __construct(Translation $translation)
    {
        $this->translation = $translation;
    }

    public function dashboard(Request $request)
    {
        $total_employers  = User::employer()->count();
        $total_candidates = User::candidate()->count();
        $total_users      = $total_employers + $total_candidates;

        $total_jobs    = Job::count();
        $active_jobs   = Job::where('is_active', 1)->count();
        $featured_jobs = Job::where('is_featured', 1)->count();
        $draft_jobs    = Job::where('status', 'draft')->count();

        $recent_20_jobs = Job::with(['company', 'city'])
            ->orderBy('created_at', 'DESC')
            ->take(20)
            ->get();

        $total_companies = Company::count();

        $recent_20_companies = Company::with('city')
            ->orderBy('created_at', 'DESC')
            ->take(20)
            ->get();

        $total_applicants = JobApplicant::count();

        $rawStatusCounts = JobApplicant::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = collect(JobApplicant::STATUSES)
            ->mapWithKeys(function ($status) use ($rawStatusCounts) {
                return [$status => (int) ($rawStatusCounts[$status] ?? 0)];
            });

        $pending_review = $statusCounts['pending'] + $statusCounts['reviewed'];
        $shortlisted    = $statusCounts['shortlisted'];
        $interviews     = $statusCounts['interview'];
        $hired          = $statusCounts['approved'];
        $rejected       = $statusCounts['rejected'];

        $new_applicants = JobApplicant::where('created_at', '>=', now()->subDays(7))->count();
        $new_users      = User::where('created_at', '>=', now()->subDays(7))->count();
        $new_jobs       = Job::where('created_at', '>=', now()->subDays(7))->count();
        $new_companies  = Company::where('created_at', '>=', now()->subDays(7))->count();

        $response_rate = $total_applicants > 0
            ? (int) round((($total_applicants - $pending_review) / $total_applicants) * 100)
            : 0;

        $hire_rate = $total_applicants > 0
            ? (int) round(($hired / $total_applicants) * 100)
            : 0;

        $trendStart = now()->subDays(13)->startOfDay();

        $trendRows = JobApplicant::where('created_at', '>=', $trendStart)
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

        $topCompanies = Company::withCount('jobs')
            ->orderByDesc('jobs_count')
            ->limit(5)
            ->get();

        $recentApplicants = JobApplicant::with(['jobDetail.company'])
            ->orderBy('created_at', 'DESC')
            ->limit(6)
            ->get();

        return view(
            'settings::settings.dashboard',
            compact(
                'total_employers',
                'total_candidates',
                'total_users',
                'total_jobs',
                'active_jobs',
                'featured_jobs',
                'draft_jobs',
                'recent_20_jobs',
                'total_companies',
                'recent_20_companies',
                'total_applicants',
                'statusCounts',
                'pending_review',
                'shortlisted',
                'interviews',
                'hired',
                'rejected',
                'new_applicants',
                'new_users',
                'new_jobs',
                'new_companies',
                'response_rate',
                'hire_rate',
                'applicationTrend',
                'topCompanies',
                'recentApplicants'
            )
        );
    }

    public function index(Request $request)
    {
        $skins      = Storage::disk('skins')->directories();
        $time_zones = DateTimeZone::listIdentifiers(DateTimeZone::ALL);

        return view('settings::settings.index', compact(
            'skins',
            'time_zones'
        ));
    }

    public function localization(Request $request)
    {
        $skins      = Storage::disk('skins')->directories();
        $time_zones = DateTimeZone::listIdentifiers(DateTimeZone::ALL);
        $languages = $this->translation->allLanguages();
        $currencies      = config('currencies');

        $CURRENCY_CODE = config('app.CURRENCY_CODE');
        $CURRENCY_SYMBOL = config('app.CURRENCY_SYMBOL');
        $APP_TIMEZONE = config('app.timezone');
        $APP_LOCALE = config('app.locale');

        return view('settings::settings.localization', compact(
            'CURRENCY_CODE',
            'CURRENCY_SYMBOL',
            'APP_TIMEZONE',
            'APP_LOCALE',
            'skins',
            'languages',
            'time_zones',
            'currencies'
        ));
    }

    public function email(Request $request)
    {
        return view('settings::settings.email');
    }

    public function manageAds(Request $request)
    {
        return view('settings::settings.ads');
    }

    public function integrations(Request $request)
    {
        return view('settings::settings.integrations');
    }

    public function update(Request $request, $group = '')
    {

        $data_more = [];

        switch ($group) {

            case 'localization':

                $request->validate([
                    'CURRENCY_CODE'   => 'required',
                    'APP_LOCALE'    => 'required',
                    'APP_TIMEZONE'  => 'required',
                ]);

                break;

            case 'email':

                $request->validate([
                    'MAIL_HOST'         => 'required',
                    'MAIL_PORT'         => 'required|integer',
                    'MAIL_USERNAME'     => 'required',
                    'MAIL_PASSWORD'     => 'required',
                    'MAIL_ENCRYPTION'   => 'required',
                    'MAIL_FROM_ADDRESS' => 'required|email',
                    'MAIL_FROM_NAME'    => 'required',
                ]);

                break;

            case 'integrations':
                break;

            case 'ads':
                break;

            default:

                $message_mimes = __('The :attribute must be an jpg,jpeg,png,svg');

                $request->validate(
                    [
                        'APP_URL'    => 'required|url',
                        'APP_NAME'   => 'required',
                        'SITE_LANDING'  => 'required',
                        'SERVER_IP'  => 'required',
                        'logo_frontend'                 => 'sometimes|required|mimes:jpg,jpeg,png,svg|max:20000',
                        'logo_favicon'                  => 'sometimes|required|mimes:jpg,jpeg,png,svg|max:20000',
                        'logo_light'                     => 'sometimes|required|mimes:jpg,jpeg,png,svg|max:20000',
                    ],
                    [
                        'logo_frontend.mimes' => $message_mimes,
                        'logo_favicon.mimes' => $message_mimes,
                        'logo_light.mimes' => $message_mimes,
                    ]
                );

                if ($request->hasFile('logo_favicon') && $request->file('logo_favicon')->isValid()) {

                    // delete image old
                    $path = public_path('storage') . "/" . config('app.logo_favicon');
                    deleteImageWithPath($path);

                    $logo_favicon = $request->file('logo_favicon')->store('system', 'public');
                    $data_more['logo_favicon'] = "storage/" . $logo_favicon;
                }

                if ($request->hasFile('logo_frontend') && $request->file('logo_frontend')->isValid()) {

                    // delete image old
                    $path = public_path('storage') . "/" . config('app.logo_frontend');
                    deleteImageWithPath($path);

                    $logo_frontend = $request->file('logo_frontend')->store('system', 'public');
                    $data_more['logo_frontend'] = "storage/" . $logo_frontend;
                }
                if ($request->hasFile('logo_light') && $request->file('logo_light')->isValid()) {

                    // delete image old
                    $path = public_path('storage') . "/" . config('app.logo_light');
                    deleteImageWithPath($path);

                    $logo_light = $request->file('logo_light')->store('system', 'public');
                    $data_more['logo_light'] = "storage/" . $logo_light;
                }

                break;
        }

        $data = array_merge($data_more, $request->except(['_token', 'logo_favicon', 'logo_frontend', 'logo_light']));

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                update_option($key, trim($value));
            }
        }
        if ($group == 'ads') {
            return redirect()->route('settings.manage-ads')->with('success', __('Settings saved successfully'));
        }

        return back()->with('success', __('Settings saved successfully'));
    }

    public function updateVersion()
    {
        set_time_limit(900); // 15 minutes
        Artisan::call('migrate', ["--force" => true]);
        Artisan::call('module:publish');
        Artisan::call('translation:sync-missing-translation-keys');
        Artisan::call('optimize:clear');
        die("All Artisan call done");
    }
    public function cacheClear()
    {
        Artisan::call('optimize:clear');
        die("optimize:clear done");
    }

    public function syncMissingTranslationKeys()
    {
        Artisan::call('optimize:clear');
        Artisan::call('translation:sync-missing-translation-keys');
        die("translation:sync-missing-translation-keys done");
    }
}
