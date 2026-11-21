<?php

namespace Modules\Notification\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    public function toArray($request)
    {
        $data = is_array($this->data) ? $this->data : [];

        return [
            'id'         => $this->id,
            'type'       => class_basename($this->type),
            'title'      => $data['title'] ?? null,
            'message'    => $data['message'] ?? null,
            'link'       => $data['link'] ?? null,
            'icon'       => $data['icon'] ?? null,
            'color'      => $data['color'] ?? null,
            'data'       => $data,
            'is_read'    => !is_null($this->read_at),
            'read_at'    => $this->read_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
