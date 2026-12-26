<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use Modules\User\Entities\MobileOtp;
use Modules\User\Entities\User;

class OtpService
{
    public const OTP_LENGTH = 6;
    public const EXPIRES_MINUTES = 5;
    public const RESEND_COOLDOWN_SECONDS = 60;
    public const MAX_ATTEMPTS = 5;

    /** @var SmsService */
    protected $sms;

    public function __construct(SmsService $sms)
    {
        $this->sms = $sms;
    }

    public function isRequiredForUser(?User $user): bool
    {
        if (!$user || $user->role === 'admin') {
            return false;
        }

        if (!$this->sms->isOtpEnabled()) {
            return false;
        }

        if (!filled($user->primary_mobile)) {
            return false;
        }

        return !$user->hasVerifiedMobile();
    }

    public function cooldownRemaining(User $user, string $purpose = 'verify'): int
    {
        $latest = MobileOtp::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (!$latest || !$latest->created_at) {
            return 0;
        }

        $nextAllowedAt = $latest->created_at->copy()->addSeconds(self::RESEND_COOLDOWN_SECONDS);

        return max(0, now()->diffInSeconds($nextAllowedAt, false));
    }

    /**
     * Generate and send a verification OTP SMS to the user's primary mobile number.
     *
     * @return array{success: bool, message: string, cooldown?: bool, retry_after: int, expires_in?: int}
     */
    public function sendVerificationOtp(User $user, bool $respectCooldown = true, string $purpose = 'verify'): array
    {
        $mobile = User::normalizeMobile($user->primary_mobile);
        if ($mobile === null || preg_match(User::MOBILE_REGEX, $mobile) !== 1) {
            return [
                'success'     => false,
                'message'     => __('No valid Bangladesh mobile number is linked to this account.'),
                'retry_after' => 0,
            ];
        }

        if ($user->hasVerifiedMobile()) {
            return [
                'success'     => true,
                'message'     => __('Mobile number is already verified.'),
                'retry_after' => 0,
            ];
        }

        if ($respectCooldown) {
            $wait = $this->cooldownRemaining($user, $purpose);
            if ($wait > 0) {
                return [
                    'success'     => false,
                    'cooldown'    => true,
                    'retry_after' => $wait,
                    'message'     => __('Please wait :seconds seconds before requesting a new OTP.', ['seconds' => $wait]),
                ];
            }
        }

        $code = str_pad((string) random_int(0, (10 ** self::OTP_LENGTH) - 1), self::OTP_LENGTH, '0', STR_PAD_LEFT);

        $message = __('Your :app verification OTP is :code. It expires in :minutes minutes.', [
            'app'     => config('app.name'),
            'code'    => $code,
            'minutes' => self::EXPIRES_MINUTES,
        ]);

        $smsResult = $this->sms->send($mobile, $message);

        if (!$smsResult['success']) {
            return [
                'success'     => false,
                'message'     => $smsResult['message'],
                'retry_after' => 0,
            ];
        }

        MobileOtp::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->delete();

        MobileOtp::create([
            'user_id'    => $user->id,
            'mobile'     => $mobile,
            'code_hash'  => Hash::make($code),
            'purpose'    => $purpose,
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(self::EXPIRES_MINUTES),
        ]);

        return [
            'success'     => true,
            'message'     => __('Verification OTP sent to :mobile.', ['mobile' => User::maskMobile($mobile)]),
            'retry_after' => self::RESEND_COOLDOWN_SECONDS,
            'expires_in'  => self::EXPIRES_MINUTES * 60,
        ];
    }

    /**
     * Verify a submitted OTP code for the user.
     *
     * @return array{success: bool, message: string}
     */
    public function verify(User $user, string $code, string $purpose = 'verify'): array
    {
        if ($user->hasVerifiedMobile()) {
            return [
                'success' => true,
                'message' => __('Mobile number is already verified.'),
            ];
        }

        $code = trim($code);
        $otp = MobileOtp::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (!$otp) {
            return [
                'success' => false,
                'message' => __('No active OTP found. Please request a new code.'),
            ];
        }

        if ($otp->isExpired()) {
            return [
                'success' => false,
                'message' => __('This OTP has expired. Please request a new code.'),
            ];
        }

        if ($otp->attempts >= self::MAX_ATTEMPTS) {
            return [
                'success' => false,
                'message' => __('Too many invalid attempts. Please request a new OTP.'),
            ];
        }

        if (!Hash::check($code, $otp->code_hash)) {
            $otp->increment('attempts');
            $remaining = max(0, self::MAX_ATTEMPTS - $otp->attempts);

            return [
                'success' => false,
                'message' => $remaining > 0
                    ? __('Invalid OTP code. :count attempt(s) remaining.', ['count' => $remaining])
                    : __('Too many invalid attempts. Please request a new OTP.'),
            ];
        }

        $otp->update(['verified_at' => now()]);
        $user->update(['mobile_verified_at' => now()]);

        MobileOtp::where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->delete();

        return [
            'success' => true,
            'message' => __('Mobile number verified successfully.'),
        ];
    }
}
