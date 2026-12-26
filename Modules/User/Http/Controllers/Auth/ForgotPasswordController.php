<?php

namespace Modules\User\Http\Controllers\Auth;

use Modules\User\Entities\User;
use Modules\User\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
     */

    use SendsPasswordResetEmails;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLinkRequestForm()
    {
        return view('themes::' . config('app.SITE_LANDING') . '.auth.passwords.email');
    }

    /**
     * Validate the email or mobile number for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function validateEmail(Request $request)
    {
        $request->validate(
            ['email' => 'required|string'],
            ['email.required' => __('The email or mobile number field is required.')]
        );
    }

    /**
     * Resolve email or mobile number into credentials for the password broker.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function credentials(Request $request)
    {
        $identifier = $request->input('email');
        $user = User::findByEmailOrMobile($identifier);

        return ['email' => $user ? $user->email : $identifier];
    }

    /**
     * Get the response for a successful password reset link.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    protected function sendResetLinkResponse(Request $request, $response)
    {
        $identifier = trim((string) $request->input('email'));
        $message = trans($response);

        if (!filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $user = User::findByEmailOrMobile($identifier);
            if ($user) {
                $message = __('We have sent a password reset link to your registered email (:email).', [
                    'email' => User::maskEmail($user->email),
                ]);
            }
        }

        return $request->wantsJson()
            ? new JsonResponse(['message' => $message], 200)
            : back()->with('status', $message);
    }

    /**
     * Get the response for a failed password reset link.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendResetLinkFailedResponse(Request $request, $response)
    {
        $identifier = trim((string) $request->input('email'));
        $message = ($response === Password::INVALID_USER && !filter_var($identifier, FILTER_VALIDATE_EMAIL))
            ? __('We could not find a user with that email address or mobile number.')
            : trans($response);

        if ($request->wantsJson()) {
            throw ValidationException::withMessages([
                'email' => [$message],
            ]);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $message]);
    }
}
