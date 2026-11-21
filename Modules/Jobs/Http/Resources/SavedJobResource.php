<?php

namespace Modules\Jobs\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SavedJobResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'job_id'     => $this->job_id,
            'saved_at'   => $this->created_at,
            'job'        => new JobResource($this->whenLoaded('job')),
        ];
    }
}
