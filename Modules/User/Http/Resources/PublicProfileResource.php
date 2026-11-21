<?php

namespace Modules\User\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PublicProfileResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'                => $this->id,
            'role'              => $this->role,
            'name'              => $this->name,
            'photo'             => $this->photo ? url('storage/user_storage/' . $this->id . '/' . $this->photo) : null,
            'date_of_birth'     => $this->date_of_birth,
            'gender'            => $this->gender,
            'marital_status'    => $this->marital_status,
            'nationality'       => $this->nationality,
            'primary_mobile'    => $this->primary_mobile,
            'alternate_email'   => $this->alternate_email,
            'present_address'   => $this->present_address,
            'objective'         => $this->objective,
            'present_salary'    => $this->present_salary,
            'expected_salary'   => $this->expected_salary,
            'job_level'         => $this->job_level,
            'job_nature'        => $this->job_nature,
            'career_summary'    => $this->career_summary,
            'special_qualification' => $this->special_qualification,
            'keywords'          => $this->keywords,
            'experiences'       => ExperienceResource::collection($this->whenLoaded('experiences')),
            'qualifications'    => QualificationResource::collection($this->whenLoaded('qualifications')),
            'skills'            => SkillResource::collection($this->whenLoaded('skills')),
            'preferred_job_categories' => PreferredJobCategoryResource::collection($this->whenLoaded('preferredJobCategories')),
            'language_proficiencies'   => LanguageProficiencyResource::collection($this->whenLoaded('languageProficiencies')),
            'profile_views_count' => $this->profileViews()->count(),
            'created_at'        => $this->created_at,
            'updated_at'        => $this->updated_at,
        ];
    }
}
