<?php

namespace Modules\User\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\User\Entities\ProfileView;
use Modules\User\Entities\User;
use Modules\User\Http\Resources\ProfileViewResource;
use Modules\User\Http\Resources\PublicProfileResource;

class ProfileViewController extends BaseApiController
{
    public function show(Request $request, $id): JsonResponse
    {
        $candidate = User::with([
            'experiences',
            'qualifications',
            'skills',
            'preferredJobCategories',
            'languageProficiencies',
            'company',
        ])->findOrFail($id);

        $this->recordView($request, $candidate);

        return $this->success(new PublicProfileResource($candidate));
    }

    public function record(Request $request, $id): JsonResponse
    {
        $candidate = User::findOrFail($id);

        $view = $this->recordView($request, $candidate);

        return $this->success([
            'profile_user_id' => $candidate->id,
            'recorded'        => !is_null($view),
            'total_views'     => ProfileView::forUser($candidate->id)->count(),
        ], 'Profile view recorded.');
    }

    public function index(Request $request): JsonResponse
    {
        $query = ProfileView::with('viewer.company')
            ->forUser($request->user()->id)
            ->orderBy('created_at', 'desc');

        $perPage = min((int) $request->input('per_page', 15), 50);
        $views = $query->paginate($perPage);

        return $this->paginated($views, ProfileViewResource::class);
    }

    public function viewers(Request $request): JsonResponse
    {
        $viewerIds = ProfileView::forUser($request->user()->id)
            ->whereNotNull('viewer_id')
            ->select('viewer_id')
            ->distinct()
            ->pluck('viewer_id');

        $viewers = User::with('company')
            ->whereIn('id', $viewerIds)
            ->get()
            ->map(function ($viewer) {
                return [
                    'id'      => $viewer->id,
                    'name'    => $viewer->name,
                    'role'    => $viewer->role,
                    'photo'   => $viewer->photo
                        ? url('storage/user_storage/' . $viewer->id . '/' . $viewer->photo)
                        : null,
                    'company' => $viewer->company ? [
                        'id'           => $viewer->company->id,
                        'company_name' => $viewer->company->company_name,
                        'logo'         => $viewer->company->logo
                            ? $viewer->company->getLogoLink()
                            : null,
                    ] : null,
                ];
            })
            ->values();

        return $this->success($viewers, 'Profile viewers.', 200, [
            'meta' => ['total' => $viewers->count()],
        ]);
    }

    public function count(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        return $this->success([
            'total_views'    => ProfileView::forUser($userId)->count(),
            'unique_viewers' => ProfileView::forUser($userId)
                ->whereNotNull('viewer_id')
                ->distinct()
                ->count('viewer_id'),
            'today'          => ProfileView::forUser($userId)->whereDate('created_at', now()->toDateString())->count(),
            'this_week'      => ProfileView::forUser($userId)->where('created_at', '>=', now()->startOfWeek())->count(),
            'this_month'     => ProfileView::forUser($userId)->where('created_at', '>=', now()->startOfMonth())->count(),
        ]);
    }

    protected function recordView(Request $request, User $candidate): ?ProfileView
    {
        if ((int) $request->user()->id === (int) $candidate->id) {
            return null;
        }

        return ProfileView::create([
            'user_id'    => $candidate->id,
            'viewer_id'  => $request->user()->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
