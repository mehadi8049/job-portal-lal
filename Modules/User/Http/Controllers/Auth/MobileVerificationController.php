<?php

namespace Modules\User\Http\Controllers\Auth;

use App\Services\OtpService;
use Illuminate\Http\Request;
use Modules\User\Entities\User;
use Modules\User\Http\Controllers\Controller;

class MobileVerificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show(Request $request, OtpService $otp)
    {
        $user = $request->user();

        if (!$otp->isRequiredForUser($user)) {
            return redirect($this->redirectPathFor($user));
        }

        return view('themes::' . config('app.SITE_LANDING') . '.auth.verify-mobile', [
            'user'         => $user,
            'maskedMobile' => User::maskMobile($user->primary_mobile),
            'retryAfter'   => $otp->cooldownRemaining($user),
        ]);
    }

    public function verify(Request $request, OtpService $otp)
    {
        $user = $request->user();

        if (!$otp->isRequiredForUser($user)) {
            return redirect($this->redirectPathFor($user));
        }

        $request->validate([
            'otp' => ['required', 'string', 'regex:/^\d{' . OtpService::OTP_LENGTH . '}$/'],
        ], [
            'otp.required' => __('Please enter the OTP code.'),
            'otp.regex'    => __('Please enter a valid :digits-digit OTP code.', ['digits' => OtpService::OTP_LENGTH]),
        ]);

        $result = $otp->verify($user, (string) $request->input('otp'));

        if ($result['success']) {
            return redirect($this->redirectPathFor($user))
                ->with('success', $result['message']);
        }

        return back()->withErrors(['otp' => $result['message']]);
    }

    public function resend(Request $request, OtpService $otp)
    {
        $user = $request->user();

        if (!$otp->isRequiredForUser($user)) {
            return redirect($this->redirectPathFor($user));
        }

        $result = $otp->sendVerificationOtp($user, true);

        if ($result['success']) {
            return back()->with('status', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    protected function redirectPathFor(User $user): string
    {
        switch ($user->role) {
            case 'employer':
                return 'company/dashboard';
            case 'admin':
                return 'settings/dashboard';
            default:
                return 'dashboard';
        }
    }
}
