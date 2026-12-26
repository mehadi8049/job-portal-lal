<?php

namespace Modules\User\Http\Controllers\Auth;

use App\Services\OtpService;
use Modules\User\Http\Controllers\Controller;
use Modules\User\Entities\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    private $providers = [
        'facebook',
        'twitter',
        'linkedin',
        'google',
        'github',
        'gitlab',
        'bitbucket',
    ];

    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
     */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */

    public function redirectTo(){

        $this->redirectTo = 'dashboard';

        switch (Auth::user()->role) {
            case 'employer':
                $this->redirectTo = 'company/dashboard';
                break;
            case 'admin':
                $this->redirectTo = 'settings/dashboard';
                break;
            default:
                $this->redirectTo = 'dashboard';
                break;
        }
        return $this->redirectTo;

    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('themes::' . config('app.SITE_LANDING') . '.auth.login');
    }

    /**
     * Attempt to log the user into the application using email or mobile number.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        $user = User::findByEmailOrMobile($request->input($this->username()));

        if (!$user) {
            return false;
        }

        return $this->guard()->attempt(
            [
                'email'    => $user->email,
                'password' => $request->input('password'),
            ],
            $request->boolean('remember')
        );
    }

    /**
     * Redirect users with an unverified mobile number to OTP verification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        $otp = app(OtpService::class);
        if (!$otp->isRequiredForUser($user)) {
            return null;
        }

        $result = $otp->sendVerificationOtp($user, true);

        return redirect()->route('mobile.verify.notice')
            ->with($result['success'] ? 'status' : 'error', $result['message']);
    }

    /**
     * Redirect the user to the authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider($provider)
    {
        if (!in_array($provider, $this->providers)) {
            return redirect()->route('login');
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback($provider)
    {
        if (!in_array($provider, $this->providers)) {
            return redirect()->route('login');
        }

        try {

            $social = Socialite::driver($provider)->user();
            
            $role_default = 'candidate';

            $user = User::firstOrCreate(
                [
                    'email' => $social->getEmail(),
                ],
                [
                    'role'          => $role_default,
                    'name'          => $social->getName(),
                    'password'      => Hash::make(Str::random(40)),
                    
                ]
            );

            Auth::login($user);

            return redirect('/');

        } catch (\Exception $e) {

            return redirect()->route('login')->with('error', $e->getMessage());

        }
    }

}
