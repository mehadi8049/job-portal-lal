<?php

namespace App\Http\Controllers\Api;

use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Modules\User\Entities\User;
use Modules\User\Http\Resources\UserResource;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseApiController
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->all();
        $data['primary_mobile'] = User::normalizeMobile($request->input('primary_mobile'));

        $validator = Validator::make($data, [
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', 'unique:users,email'],
            'primary_mobile' => ['nullable', 'string'],
            //'regex:' . User::MOBILE_REGEX, 'unique:users,primary_mobile'
            'password'       => ['required', 'string', 'min:6', 'confirmed'],
            'role'           => ['required', 'string', 'in:candidate,employer'],
        ], User::mobileValidationMessages());

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $user = User::create([
            'name'           => $validated['name'],
            'email'          => $validated['email'],
            'primary_mobile' => $validated['primary_mobile'],
            'password'       => Hash::make($validated['password']),
            'role'           => $validated['role'] ?? 'candidate',
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        $otp = app(OtpService::class);
        $verificationRequired = $otp->isRequiredForUser($user);
        $otpResult = $verificationRequired ? $otp->sendVerificationOtp($user, false) : null;

        return response()->json([
            'success' => true,
            'message' => $verificationRequired
                ? ($otpResult['success']
                    ? 'Registration successful. Please verify your mobile number with the OTP sent via SMS.'
                    : 'Registration successful, but OTP SMS could not be sent: ' . $otpResult['message'])
                : 'Registration successful.',
            'data' => [
                'user'                         => new UserResource($user),
                'token'                        => $token,
                'mobile_verification_required' => $verificationRequired,
                'otp_sent'                     => $otpResult ? $otpResult['success'] : false,
                'otp_message'                  => $otpResult['message'] ?? null,
                'otp_retry_after'              => $otpResult['retry_after'] ?? 0,
            ],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $field = $this->resolveIdentifierField($request);

        $validator = Validator::make($request->all(), [
            $field => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            $field . '.required' => 'The email or mobile number field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $user = User::findByEmailOrMobile($validated[$field]);

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'The provided credentials are incorrect.',
                'errors' => [
                    $field => [
                        'The provided credentials are incorrect.',
                    ],
                ],
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        $otp = app(OtpService::class);
        $verificationRequired = $otp->isRequiredForUser($user);
        $otpResult = $verificationRequired ? $otp->sendVerificationOtp($user, true) : null;

        return response()->json([
            'success' => true,
            'message' => $verificationRequired
                ? 'Login successful. Please verify your mobile number.'
                : 'Login successful.',
            'data' => [
                'user'                         => new UserResource($user),
                'token'                        => $token,
                'mobile_verification_required' => $verificationRequired,
                'otp_sent'                     => $otpResult ? $otpResult['success'] : false,
                'otp_message'                  => $otpResult['message'] ?? null,
                'otp_retry_after'              => $otpResult['retry_after'] ?? 0,
            ],
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(null, 'Logged out successfully');
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load([
            'experiences',
            'qualifications',
            'skills',
            'preferredJobCategories',
            'languageProficiencies',
            'company'
        ]);

        return $this->success(new UserResource($user));
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $field = $this->resolveIdentifierField($request);

        $validator = Validator::make($request->all(), [
            $field => ['required', 'string'],
        ], [
            $field . '.required' => 'The email or mobile number field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $identifier = trim((string) $request->input($field));
        $user = User::findByEmailOrMobile($identifier);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => [
                    $field => [
                        'We could not find a user with that email address or mobile number.',
                    ],
                ],
            ], 422);
        }

        $status = Password::broker()->sendResetLink(
            ['email' => $user->email]
        );

        if ($status === Password::RESET_LINK_SENT) {
            $message = filter_var($identifier, FILTER_VALIDATE_EMAIL)
                ? 'Password reset link sent to your email.'
                : 'Password reset link sent to your registered email (' . User::maskEmail($user->email) . ').';

            return $this->success(null, $message);
        }

        return $this->error('Unable to send reset link.', 500);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $field = $this->resolveIdentifierField($request);

        $validator = Validator::make($request->all(), [
            'token'    => 'required',
            $field     => ['required', 'string'],
            'password' => 'required|string|min:6|confirmed',
        ], [
            $field . '.required' => 'The email or mobile number field is required.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::findByEmailOrMobile($request->input($field));

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => [
                    $field => [
                        'We could not find a user with that email address or mobile number.',
                    ],
                ],
            ], 422);
        }

        $status = Password::broker()->reset(
            [
                'email'                 => $user->email,
                'password'              => $request->input('password'),
                'password_confirmation' => $request->input('password_confirmation'),
                'token'                 => $request->input('token'),
            ],
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return $this->success(null, 'Password reset successfully.');
        }

        return $this->error('Invalid or expired reset token.', 400);
    }

    public function verifyMobile(Request $request, OtpService $otp): JsonResponse
    {
        $user = $request->user();

        if (!filled($user->primary_mobile)) {
            return $this->error('No mobile number is linked to this account.', 422);
        }

        $validator = Validator::make($request->all(), [
            'otp' => ['required', 'string', 'regex:/^\d{' . OtpService::OTP_LENGTH . '}$/'],
        ], [
            'otp.required' => 'Please enter the OTP code.',
            'otp.regex'    => 'Please enter a valid ' . OtpService::OTP_LENGTH . '-digit OTP code.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $result = $otp->verify($user, (string) $request->input('otp'));

        if ($result['success']) {
            return $this->success(new UserResource($user->fresh()), $result['message']);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
            'errors'  => [
                'otp' => [$result['message']],
            ],
        ], 422);
    }

    public function resendMobileOtp(Request $request, OtpService $otp): JsonResponse
    {
        $user = $request->user();

        if (!filled($user->primary_mobile)) {
            return $this->error('No mobile number is linked to this account.', 422);
        }

        if ($user->hasVerifiedMobile()) {
            return $this->success(new UserResource($user), 'Mobile number is already verified.');
        }

        $result = $otp->sendVerificationOtp($user, true);

        if ($result['success']) {
            return $this->success([
                'retry_after' => $result['retry_after'],
                'expires_in'  => $result['expires_in'] ?? (OtpService::EXPIRES_MINUTES * 60),
            ], $result['message']);
        }

        $status = !empty($result['cooldown']) ? 429 : 500;

        return response()->json([
            'success'     => false,
            'message'     => $result['message'],
            'retry_after' => $result['retry_after'] ?? 0,
        ], $status);
    }

    private function resolveIdentifierField(Request $request): string
    {
        if ($request->filled('login')) {
            return 'login';
        }

        if ($request->filled('primary_mobile')) {
            return 'primary_mobile';
        }

        return 'email';
    }
}
