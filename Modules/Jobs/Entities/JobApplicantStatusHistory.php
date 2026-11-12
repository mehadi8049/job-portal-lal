<?php

namespace Modules\Jobs\Entities;

use Illuminate\Database\Eloquent\Model;

class JobApplicantStatusHistory extends Model
{
    protected $table = 'job_applicant_status_histories';

    protected $fillable = [
        'job_applicant_id',
        'status',
        'note',
        'changed_by',
    ];

    public function applicant()
    {
        return $this->belongsTo(JobApplicant::class, 'job_applicant_id');
    }

    public function changedBy()
    {
        return $this->belongsTo('Modules\User\Entities\User', 'changed_by');
    }
}
