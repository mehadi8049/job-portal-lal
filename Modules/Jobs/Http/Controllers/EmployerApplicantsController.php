<?php

namespace Modules\Jobs\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Jobs\Entities\Company;
use Modules\Jobs\Entities\Job;
use Modules\Jobs\Entities\JobApplicant;
use Modules\Jobs\Http\Requests\ApplyJobRequest;
use Modules\User\Entities\User;
use Modules\Notification\Notifications\JobApplicationReceived;
use Modules\Notification\Notifications\ApplicationStatusChanged;

class EmployerApplicantsController extends Controller
{
    public function index(Request $request)
    {
        $company = $request->user()->company()->firstOrFail();

        $query = JobApplicant::where('company_id', $company->id)
            ->with('jobDetail')
            ->orderBy('created_at', 'DESC');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('fullname', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status') && in_array($request->status, JobApplicant::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        $data = $query->paginate(10)->appends($request->all());

        $stats = JobApplicant::where('company_id', $company->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = collect(JobApplicant::STATUSES)
            ->mapWithKeys(function ($status) use ($stats) {
                return [$status => (int) ($stats[$status] ?? 0)];
            });

        $jobs = Job::where('company_id', $company->id)
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('jobs::employer_applicants.index', compact('data', 'statusCounts', 'jobs'));
    }

    public function show(Request $request, $id)
    {
        $company = $request->user()->company()->firstOrFail();

        $applicant = JobApplicant::where('company_id', $company->id)
            ->with(['jobDetail', 'statusHistories.changedBy'])
            ->findOrFail($id);

        $candidate = null;
        if ($applicant->user_id) {
            $candidate = User::find($applicant->user_id);
        }
        if (!$candidate) {
            $candidate = User::where('email', $applicant->email)->first();
        }
        if ($candidate) {
            $candidate->load(
                'experiences',
                'qualifications',
                'skills',
                'preferredJobCategories',
                'languageProficiencies'
            );
        }

        return view('jobs::employer_applicants.show', compact('applicant', 'candidate'));
    }

    public function apply(ApplyJobRequest $request)
    {
        $data = $request->validated();

        if (!isset($data['resume_link']) && !isset($data['resume_pdf'])) {
            return back()->withInput()->withErrors([
                'resume_link' => 'Your resume is required',
                'resume_pdf'  => 'Your resume is required',
            ]);
        }

        $pdf = $request->file('resume_pdf');

        if ($pdf != '') {
            $rel_path = 'storage/resume_cvs_apply';

            $path_folder = public_path($rel_path);

            $file_name = "resume_" . strtotime("now") . '.' . $pdf->getClientOriginalExtension();
            $pdf->move($path_folder, $file_name);

            $data['resume_pdf'] = $file_name;
        } else {
            $data['resume_pdf'] = null;
        }

        if ($request->user()) {
            $data['user_id'] = $request->user()->id;
        }

        $data['status'] = 'pending';

        $jobResume = JobApplicant::create($data);

        $jobResume->statusHistories()->create([
            'status' => 'pending',
            'note'   => __('Application submitted'),
        ]);

        // Notify the employer that a new application was received
        if (class_exists(JobApplicationReceived::class)) {
            $job     = Job::find($data['job_id'] ?? null);
            $company = Company::find($data['company_id'] ?? null);
            if ($job && $company) {
                $employer = User::find($company->user_id);
                if ($employer) {
                    $employer->notify(new JobApplicationReceived($jobResume, $job));
                }
            }
        }

        return redirect()->back()->with('success', __('Apply success'));
    }

    public function destroy(Request $request, $id)
    {
        $company = $request->user()->company()->firstOrFail();

        $item = JobApplicant::where('company_id', $company->id)->findOrFail($id);

        $item->delete();

        return redirect()->route('company.applicants.index')
            ->with('success', __('Deleted successfully'));
    }

    /**
     * Update the status of a job applicant and notify the candidate (if registered).
     */
    public function updateStatus(Request $request, $id)
    {
        $company = $request->user()->company()->firstOrFail();

        $request->validate([
            'status'      => 'required|string|in:' . implode(',', JobApplicant::STATUSES),
            'status_note' => 'nullable|string|max:500',
        ]);

        $item = JobApplicant::where('company_id', $company->id)->findOrFail($id);

        DB::transaction(function () use ($item, $request) {
            $item->changeStatus($request->status, $request->status_note, $request->user()->id);
        });

        $this->notifyCandidate($item, $request->status, $request->status_note);

        return redirect()->back()->with('success', __('Applicant status updated and candidate notified.'));
    }

    /**
     * Quickly shortlist a single applicant.
     */
    public function shortlist(Request $request, $id)
    {
        $company = $request->user()->company()->firstOrFail();

        $request->validate([
            'status_note' => 'nullable|string|max:500',
        ]);

        $item = JobApplicant::where('company_id', $company->id)->findOrFail($id);

        DB::transaction(function () use ($item, $request) {
            $item->changeStatus('shortlisted', $request->status_note, $request->user()->id);
        });

        $this->notifyCandidate($item, 'shortlisted', $request->status_note);

        return redirect()->back()->with('success', __('Applicant has been shortlisted.'));
    }

    /**
     * Shortlist multiple applicants at once.
     */
    public function bulkShortlist(Request $request)
    {
        $company = $request->user()->company()->firstOrFail();

        $request->validate([
            'ids'         => 'required|array|min:1',
            'ids.*'       => 'integer',
            'status_note' => 'nullable|string|max:500',
        ]);

        $applicants = JobApplicant::where('company_id', $company->id)
            ->whereIn('id', $request->ids)
            ->get();

        DB::transaction(function () use ($applicants, $request) {
            foreach ($applicants as $applicant) {
                $applicant->changeStatus('shortlisted', $request->status_note, $request->user()->id);
            }
        });

        foreach ($applicants as $applicant) {
            $this->notifyCandidate($applicant, 'shortlisted', $request->status_note);
        }

        return redirect()->back()->with('success', __(':count applicant(s) shortlisted.', ['count' => $applicants->count()]));
    }

    /**
     * Shortlist every applicant that applied for a specific job.
     */
    public function shortlistJob(Request $request, $jobId)
    {
        $company = $request->user()->company()->firstOrFail();

        $job = Job::where('company_id', $company->id)->findOrFail($jobId);

        $request->validate([
            'status_note' => 'nullable|string|max:500',
        ]);

        $applicants = JobApplicant::where('company_id', $company->id)
            ->where('job_id', $job->id)
            ->where('status', '!=', 'shortlisted')
            ->get();

        DB::transaction(function () use ($applicants, $request) {
            foreach ($applicants as $applicant) {
                $applicant->changeStatus('shortlisted', $request->status_note, $request->user()->id);
            }
        });

        foreach ($applicants as $applicant) {
            $this->notifyCandidate($applicant, 'shortlisted', $request->status_note);
        }

        return redirect()->back()->with('success', __(':count applicant(s) shortlisted for :job.', [
            'count' => $applicants->count(),
            'job'   => $job->title,
        ]));
    }

    protected function notifyCandidate(JobApplicant $item, string $status, $note = null): void
    {
        if (!class_exists(ApplicationStatusChanged::class)) {
            return;
        }

        $job = Job::find($item->job_id);
        $candidate = $item->user_id ? User::find($item->user_id) : null;

        if (!$candidate) {
            $candidate = User::where('email', $item->email)->first();
        }

        if ($job && $candidate) {
            $candidate->notify(new ApplicationStatusChanged($job, $status, $note));
        }
    }
}
