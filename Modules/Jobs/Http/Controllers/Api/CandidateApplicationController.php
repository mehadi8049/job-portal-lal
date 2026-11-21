<?php

namespace Modules\Jobs\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Jobs\Entities\JobApplicant;
use Modules\Jobs\Http\Resources\ApplicantResource;

class CandidateApplicationController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = $this->applicationsQuery($request);

        if ($request->filled('status') && in_array($request->status, JobApplicant::STATUSES, true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        if ($search = $request->input('search')) {
            $query->whereHas('job', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        $perPage = min((int) $request->input('per_page', 15), 50);
        $applications = $query->paginate($perPage);

        return $this->paginated($applications, ApplicantResource::class);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $application = $this->applicationsQuery($request)
            ->with(['job.company', 'job.city', 'job.job_type', 'statusHistories.changedBy'])
            ->findOrFail($id);

        return $this->success(new ApplicantResource($application));
    }

    public function count(Request $request): JsonResponse
    {
        $base = $this->applicationsQuery($request);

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
        $query = $this->applicationsQuery($request)->where('status', 'shortlisted');

        $perPage = min((int) $request->input('per_page', 15), 50);
        $applications = $query->paginate($perPage);

        return $this->paginated($applications, ApplicantResource::class);
    }

    protected function applicationsQuery(Request $request)
    {
        $user = $request->user();

        return JobApplicant::with(['job.company', 'job.city', 'job.job_type'])
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere(function ($q) use ($user) {
                        $q->whereNull('user_id')->where('email', $user->email);
                    });
            })
            ->orderBy('created_at', 'desc');
    }
}
