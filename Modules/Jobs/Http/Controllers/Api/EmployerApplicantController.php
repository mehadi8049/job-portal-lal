<?php

namespace Modules\Jobs\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Jobs\Entities\Job;
use Modules\Jobs\Entities\JobApplicant;
use Modules\Jobs\Http\Resources\ApplicantResource;
use Modules\Notification\Notifications\ApplicationStatusChanged;
use Modules\User\Entities\User;

class EmployerApplicantController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $query = JobApplicant::where('company_id', $company->id)
            ->with('job')
            ->orderBy('created_at', 'desc');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        if ($request->filled('status') && in_array($request->status, JobApplicant::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        $perPage = min((int) $request->input('per_page', 15), 50);
        $applicants = $query->paginate($perPage);

        return $this->paginated($applicants, ApplicantResource::class);
    }

    public function counts(Request $request): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $base = JobApplicant::where('company_id', $company->id);

        $byStatus = [];
        foreach (JobApplicant::STATUSES as $status) {
            $byStatus[$status] = (clone $base)->where('status', $status)->count();
        }

        return $this->success([
            'total'       => (clone $base)->count(),
            'by_status'   => $byStatus,
            'shortlisted' => $byStatus['shortlisted'] ?? 0,
        ]);
    }

    public function shortlisted(Request $request): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $query = JobApplicant::where('company_id', $company->id)
            ->where('status', 'shortlisted')
            ->with(['job', 'statusHistories.changedBy'])
            ->orderBy('shortlisted_at', 'desc');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        $perPage = min((int) $request->input('per_page', 15), 50);
        $applicants = $query->paginate($perPage);

        return $this->paginated($applicants, ApplicantResource::class);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $applicant = JobApplicant::where('company_id', $company->id)
            ->with(['job', 'statusHistories.changedBy'])
            ->findOrFail($id);

        return $this->success([
            'id'             => $applicant->id,
            'job_id'         => $applicant->job_id,
            'user_id'        => $applicant->user_id,
            'fullname'       => $applicant->fullname,
            'email'          => $applicant->email,
            'description'    => $applicant->description,
            'status'         => $applicant->status ?? 'pending',
            'status_note'    => $applicant->status_note,
            'shortlisted_at' => $applicant->shortlisted_at,
            'resume_link'    => $applicant->resume_link,
            'resume_pdf'     => $applicant->resume_pdf
                ? url('storage/resume_cvs_apply/' . $applicant->resume_pdf)
                : null,
            'created_at'     => $applicant->created_at,
            'job'            => $applicant->job ? [
                'id'    => $applicant->job->id,
                'title' => $applicant->job->title,
                'slug'  => $applicant->job->slug,
            ] : null,
            'status_history' => $applicant->statusHistories->map(function ($history) {
                return [
                    'status'     => $history->status,
                    'note'       => $history->note,
                    'changed_by' => optional($history->changedBy)->name,
                    'created_at' => $history->created_at,
                ];
            }),
        ]);
    }

    public function updateStatus(Request $request, $id): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();

        $validator = validator($request->all(), [
            'status'      => 'required|string|in:' . implode(',', JobApplicant::STATUSES),
            'status_note' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $applicant = JobApplicant::where('company_id', $company->id)->findOrFail($id);

        DB::transaction(function () use ($applicant, $request) {
            $applicant->changeStatus($request->status, $request->status_note, $request->user()->id);
        });

        $this->notifyCandidate($applicant, $request->status, $request->status_note);

        return $this->success(
            new ApplicantResource($applicant->fresh()),
            __('Applicant status updated and candidate notified.')
        );
    }

    public function shortlist(Request $request, $id): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();

        $validator = validator($request->all(), [
            'status_note' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

        $applicant = JobApplicant::where('company_id', $company->id)->findOrFail($id);

        DB::transaction(function () use ($applicant, $request) {
            $applicant->changeStatus('shortlisted', $request->status_note, $request->user()->id);
        });

        $this->notifyCandidate($applicant, 'shortlisted', $request->status_note);

        return $this->success(
            new ApplicantResource($applicant->fresh()),
            __('Applicant has been shortlisted.')
        );
    }

    public function bulkShortlist(Request $request): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();

        $validator = validator($request->all(), [
            'ids'         => 'required|array|min:1',
            'ids.*'       => 'integer',
            'status_note' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->error('Validation failed.', 422, $validator->errors());
        }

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

        return $this->success(
            ['shortlisted' => $applicants->count()],
            __('Applicants shortlisted successfully.')
        );
    }

    public function removeShortlist(Request $request, $id): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $applicant = JobApplicant::where('company_id', $company->id)->findOrFail($id);

        DB::transaction(function () use ($applicant, $request) {
            $applicant->changeStatus('reviewed', $request->input('status_note'), $request->user()->id);
            $applicant->update([
                'shortlisted_at' => null,
                'shortlisted_by' => null,
            ]);
        });

        return $this->success(
            new ApplicantResource($applicant->fresh()),
            __('Applicant removed from shortlist.')
        );
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $applicant = JobApplicant::where('company_id', $company->id)->findOrFail($id);
        $applicant->delete();

        return $this->success(null, 'Applicant deleted successfully.');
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
