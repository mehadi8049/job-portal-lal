<?php

namespace Modules\Banner\Entities;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'image',
        'mobile_image',
        'link_url',
        'button_text',
        'position',
        'open_in_new_tab',
        'is_active',
        'sort_order',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'open_in_new_tab' => 'boolean',
        'is_active'       => 'boolean',
        'sort_order'      => 'integer',
        'clicks'          => 'integer',
        'starts_at'       => 'datetime',
        'ends_at'         => 'datetime',
    ];

    public static function positions()
    {
        return [
            'global_top'        => __('Global - Top'),
            'home_top'          => __('Home - Top'),
            'home_middle'       => __('Home - Middle'),
            'home_bottom'       => __('Home - Bottom'),
            'home_sidebar'      => __('Home - Sidebar'),
            'jobs_top'          => __('Jobs List - Top'),
            'job_detail_bottom' => __('Job Details - Bottom'),
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeForPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'ASC')->orderByDesc('id');
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getMobileImageUrlAttribute()
    {
        return $this->mobile_image ? asset('storage/' . $this->mobile_image) : null;
    }

    public function getIsScheduledAttribute()
    {
        return $this->starts_at && $this->starts_at->isFuture();
    }

    public function getIsExpiredAttribute()
    {
        return $this->ends_at && $this->ends_at->isPast();
    }
}
