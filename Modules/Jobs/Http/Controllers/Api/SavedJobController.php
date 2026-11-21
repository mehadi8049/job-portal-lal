<?php

namespace Modules\Jobs\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Jobs\Entities\Job;
use Modules\Jobs\Entities\SavedJob;
use Modules\Jobs\Http\Resources\SavedJobResource;

class SavedJobController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = SavedJob::with(['job.company', 'job.city', 'job.job_type', 'job.functional_area'])
            ->forUser($request->user()->id)
            ->orderBy('created_at', 'desc');

        if ($search = $request->input('search')) {
            $query->whereHas('job', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        $perPage = min((int) $request->input('per_page', 15), 50);
        $saved = $query->paginate($perPage);

        return $this->paginated($saved, SavedJobResource::class);
    }

    public function count(Request $request): JsonResponse
    {
        return $this->success([
            'count' => SavedJob::forUser($request->user()->id)->count(),
        ]);
    }

    public function store(Request $request, $jobId): JsonResponse
    {
        $job = Job::active()->findOrFail($jobId);

        $saved = SavedJob::firstOrCreate([
            'user_id' => $request->user()->id,
            'job_id'  => $job->id,
        ]);

        $saved->load(['job.company', 'job.city', 'job.job_type']);

        $message = $saved->wasRecentlyCreated
            ? 'Job saved successfully.'
            : 'Job is already saved.';

        return $this->success(new SavedJobResource($saved), $message, $saved->wasRecentlyCreated ? 201 : 200);
    }

    public function destroy(Request $request, $jobId): JsonResponse
    {
        $saved = SavedJob::forUser($request->user()->id)
            ->where('job_id', $jobId)
            ->first();

        if (!$saved) {
            return $this->error('Saved job not found.', 404);
        }

        $saved->delete();

        return $this->success(null, 'Job removed from saved jobs.');
    }

    public function toggle(Request $request, $jobId): JsonResponse
    {
        $job = Job::findOrFail($jobId);

        $saved = SavedJob::forUser($request->user()->id)
            ->where('job_id', $job->id)
            ->first();

        if ($saved) {
            $saved->delete();

            return $this->success([
                'job_id' => $job->id,
                'saved'  => false,
            ], 'Job removed from saved jobs.');
        }

        SavedJob::create([
            'user_id' => $request->user()->id,
            'job_id'  => $job->id,
        ]);

        return $this->success([
            'job_id' => $job->id,
            'saved'  => true,
        ], 'Job saved successfully.', 201);
    }

    public function check(Request $request, $jobId): JsonResponse
    {
        $saved = SavedJob::forUser($request->user()->id)
            ->where('job_id', $jobId)
            ->exists();

        return $this->success([
            'job_id' => (int) $jobId,
            'saved'  => $saved,
        ]);
    }
}
