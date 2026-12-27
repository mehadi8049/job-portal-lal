<?php

namespace Modules\User\Http\Controllers\Auth;

use App\Services\OtpService;
use Illuminate\Http\Request;
use Modules\User\Http\Controllers\Controller;
use Modules\User\Entities\User;
use Modules\User\Notifications\UserRegistered;
use Illuminate\Support\Facades\Auth;

use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
     */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        $data['primary_mobile'] = User::normalizeMobile($data['primary_mobile'] ?? null);

        $rules = [
            'name'           => ['required', 'string', 'max:255'],
            'role'           => ['required', 'string', 'max:15', 'in:candidate,employer'],
            'email'          => ['required', 'string', 'email', 'max:255', 'unique:users'],
            //'primary_mobile' => ['required', 'string', 'regex:' . User::MOBILE_REGEX, 'unique:users,primary_mobile'],
            'password'       => ['required', 'string', 'min:6', 'confirmed'],
        ];
        $secret = config('recaptcha.api_secret_key');
        $site_key = config('recaptcha.api_site_key');
        
        if ($secret && $site_key) {
            $rules['g-recaptcha-response'] = 'recaptcha';
        }
        return Validator::make($data, $rules, User::mobileValidationMessages());
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        
        $user = User::create([
               'name'           => $data['name'],
               'email'          => $data['email'],
               'primary_mobile' => User::normalizeMobile($data['primary_mobile']),
               'role'           => $data['role'],
               'password'       => Hash::make($data['password']),
        ]);
        $user->notify((new UserRegistered())->onQueue('mail'));

        return $user; 
        
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showRegistrationForm()
    {
        
        return view('themes::' . config('app.SITE_LANDING') . '.auth.register');
    }

    /**
     * The user has been registered.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function registered(Request $request, $user)
    {
        $otp = app(OtpService::class);
        if (!$otp->isRequiredForUser($user)) {
            return null;
        }

        $result = $otp->sendVerificationOtp($user, false);

        return redirect()->route('mobile.verify.notice')
            ->with($result['success'] ? 'status' : 'error', $result['message']);
    }
}
