<?php

namespace Modules\Jobs\Entities;

use Illuminate\Database\Eloquent\Model;

class JobApplicant extends Model
{
  protected $table = 'job_applicants';

  protected $dates = [
    'created_at',
    'updated_at',
  ];

  public const STATUSES = [
      'pending',
      'reviewed',
      'shortlisted',
      'interview',
      'approved',
      'rejected',
  ];

  protected $fillable = [
    'job_id',
    'company_id',
    'user_id',
    'fullname',
    'email',
    'description',
    'resume_link',
    'resume_pdf',
    'status',
    'status_note',
    'shortlisted_at',
    'shortlisted_by',
  ];

  protected $casts = [
      'shortlisted_at' => 'datetime',
  ];

  public function job()
  {
      return $this->belongsTo('Modules\Jobs\Entities\Job', 'job_id');
  }

  public function jobDetail()
  {
      return $this->belongsTo('Modules\Jobs\Entities\Job', 'job_id');
  }

  public function candidate()
  {
      return $this->belongsTo('Modules\User\Entities\User', 'user_id');
  }

  public function statusHistories()
  {
      return $this->hasMany(JobApplicantStatusHistory::class, 'job_applicant_id')->latest();
  }

  public function scopeStatus($query, $status)
  {
      return $query->where('status', $status);
  }

  public function scopeShortlisted($query)
  {
      return $query->where('status', 'shortlisted');
  }

  public function isShortlisted(): bool
  {
      return $this->status === 'shortlisted';
  }

  /**
   * Apply a status change and record it in the audit trail.
   */
  public function changeStatus(string $status, $note = null, $changedBy = null): void
  {
      $this->status = $status;
      $this->status_note = $note;

      if ($status === 'shortlisted') {
          $this->shortlisted_at = $this->shortlisted_at ?: now();
          $this->shortlisted_by = $changedBy;
      }

      $this->save();

      $this->statusHistories()->create([
          'status'     => $status,
          'note'       => $note,
          'changed_by' => $changedBy,
      ]);
  }
}
