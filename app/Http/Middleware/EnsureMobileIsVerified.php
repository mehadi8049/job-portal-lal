<?php

namespace App\Http\Middleware;

use App\Services\OtpService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureMobileIsVerified
{
    /** @var OtpService */
    protected $otp;

    public function __construct(OtpService $otp)
    {
        $this->otp = $otp;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        if (!$this->otp->isRequiredForUser($user)) {
            return $next($request);
        }

        if ($request->routeIs(
            'mobile.verify.*',
            'logout',
            'login',
            'register',
            'password.*',
            'account.deletion.*'
        )) {
            return $next($request);
        }

        if ($request->is(
            'mobile/verify*',
            'logout',
            'login*',
            'register*',
            'password/*',
            'settings/*',
            'account-deletion*',
            'api/*'
        )) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success'                      => false,
                'message'                      => __('Please verify your mobile number to continue.'),
                'mobile_verification_required' => true,
            ], 403);
        }

        return redirect()->route('mobile.verify.notice');
    }
}
