<?php

namespace Modules\User\Entities;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Modules\User\Notifications\QueuedResetPassword;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    public const MOBILE_REGEX = '/^01[3-9]\d{8}$/';

    protected $dates = [
        'email_verified_at',
        'mobile_verified_at',
        'package_ends_at',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role',
        'name',
        'photo',
        'father_name',
        'mother_name',
        'date_of_birth',
        'gender',
        'religion',
        'marital_status',
        'nationality',
        'national_id',
        'passport_number',
        'passport_issue_date',
        'primary_mobile',
        'secondary_mobile',
        'emergency_contact',
        'email',
        'alternate_email',
        'blood_group',
        'height_meters',
        'weight_kg',
        'email_verified_at',
        'mobile_verified_at',
        'password',
        'package_id',
        'package_ends_at',
        'settings',
        'present_address',
        'parmanent_address',
        'objective',
        'present_salary',
        'expected_salary',
        'job_level',
        'job_nature',
        'career_summary',
        'special_qualification',
        'keywords'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'settings' => 'array',
        'keywords' => 'array'
    ];
    
    
    public function scopeEmployer($query)
    {
        return $query->where('role', '=', 'employer');
    }

    public function scopeCandidate($query)
    {
        return $query->where('role', '=', 'candidate');
    }

    public function resumecvs()
    {
        return $this->hasMany('Modules\ResumeCV\Entities\Resumecv');
    }

    public function experiences()
    {
        return $this->hasMany('Modules\User\Entities\Experience');
    }
    public function qualifications()
    {
        return $this->hasMany('Modules\User\Entities\Qualification');
    }
    
    public function skills()
    {
        return $this->hasMany('Modules\User\Entities\Skill');
    }
    public function preferredJobCategories()
    {
        return $this->hasMany('Modules\User\Entities\PreferredJobCategory');
    }
    public function languageProficiencies()
    {
        return $this->hasMany('Modules\User\Entities\LanguageProficiency');
    }

    public function savedJobs()
    {
        return $this->hasMany('Modules\Jobs\Entities\SavedJob', 'user_id');
    }

    public function profileViews()
    {
        return $this->hasMany('Modules\User\Entities\ProfileView', 'user_id');
    }

    public function viewedProfiles()
    {
        return $this->hasMany('Modules\User\Entities\ProfileView', 'viewer_id');
    }
    
    public function payments()
    {
        return $this->hasMany('Modules\Saas\Entities\Payment');
    }

    public function package()
    {
        return $this->belongsTo('Modules\Saas\Entities\Package')->withDefault();
    }

    public function company()
    {
        return $this->hasOne('Modules\Jobs\Entities\Company', 'user_id', 'id');
    }

    public function subscribed()
    {
        if (is_null($this->package_ends_at)) {
            return false;
        }
        return $this->package_ends_at->isFuture();
    }
    public function checkRemoveBrand()
    {
        if (!$this->subscribed()) {
            # code...
            if (config('saas.remove_branding') == true) {
                return true;
            }
            return false;
        }
        else{
            if ($this->package->remove_branding == true) {
                return true;
            }
            return false;
        }
    }

    public function checkDownloadPDF()
    {
        if (!$this->subscribed()) {
            # code...
            if (config('saas.download_pdf') == true) {
                return true;
            }
            return false;
        }
        else{
            if ($this->package->remove_branding == true) {
                return true;
            }
            return false;
        }
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new QueuedResetPassword($token));
    }

    public static function normalizeMobile($mobile): ?string
    {
        if (!is_string($mobile)) {
            return null;
        }

        $normalized = preg_replace('/[\s\-]+/', '', trim($mobile));

        if ($normalized === null || $normalized === '') {
            return null;
        }

        if (preg_match('/^\+?88(01[3-9]\d{8})$/', $normalized, $matches)) {
            return $matches[1];
        }

        return $normalized;
    }

    public static function mobileValidationMessages(): array
    {
        return [
            'primary_mobile.required' => __('The mobile number field is required.'),
            'primary_mobile.regex'    => __('Please enter a valid Bangladesh mobile number (e.g. 017XXXXXXXX or +88017XXXXXXXX).'),
            'primary_mobile.unique'   => __('This mobile number is already registered.'),
        ];
    }

    public static function findByEmailOrMobile($identifier): ?self
    {
        if (!is_string($identifier)) {
            return null;
        }

        $trimmed = trim($identifier);
        if ($trimmed === '') {
            return null;
        }

        if (filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
            return static::where('email', $trimmed)->first();
        }

        $normalized = static::normalizeMobile($trimmed);
        if ($normalized === null || preg_match(static::MOBILE_REGEX, $normalized) !== 1) {
            return null;
        }

        return static::whereIn('primary_mobile', [
            $normalized,
            '+88' . $normalized,
            '88' . $normalized,
        ])->first();
    }

    public static function maskEmail(string $email): string
    {
        $parts = explode('@', $email, 2);
        if (count($parts) !== 2) {
            return '***';
        }

        $local = $parts[0];
        $domain = $parts[1];
        $visibleLength = min(2, max(1, mb_strlen($local) - 1));
        $visible = mb_substr($local, 0, $visibleLength);
        $maskedCount = max(3, mb_strlen($local) - mb_strlen($visible));

        return $visible . str_repeat('*', $maskedCount) . '@' . $domain;
    }

    public static function maskMobile(?string $mobile): string
    {
        $normalized = static::normalizeMobile($mobile);
        if ($normalized === null || strlen($normalized) < 7) {
            return '***';
        }

        return substr($normalized, 0, 3)
            . str_repeat('*', strlen($normalized) - 7)
            . substr($normalized, -4);
    }

    public function hasVerifiedMobile(): bool
    {
        return $this->mobile_verified_at !== null;
    }

    public function mobileOtps()
    {
        return $this->hasMany('Modules\User\Entities\MobileOtp');
    }

    public static function boot() {
        parent::boot();
        static::deleting(function($user) {
            $user->resumecvs()->delete();
       });
    }
    
}
