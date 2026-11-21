<?php

namespace Modules\User\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfileViewResource extends JsonResource
{
    public function toArray($request)
    {
        $viewer = $this->whenLoaded('viewer');

        return [
            'id'         => $this->id,
            'viewed_at'  => $this->created_at,
            'ip_address' => $this->ip_address,
            'viewer'     => $viewer ? [
                'id'      => $viewer->id,
                'name'    => $viewer->name,
                'role'    => $viewer->role,
                'photo'   => $viewer->photo
                    ? url('storage/user_storage/' . $viewer->id . '/' . $viewer->photo)
                    : null,
                'company' => $viewer->relationLoaded('company') && $viewer->company
                    ? [
                        'id'           => $viewer->company->id,
                        'company_name' => $viewer->company->company_name,
                        'logo'         => $viewer->company->logo
                            ? $viewer->company->getLogoLink()
                            : null,
                    ]
                    : null,
            ] : null,
        ];
    }
}
