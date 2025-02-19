<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ForgotPasswordOtp;
use App\Models\EmailOtp;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\LoginHistory;
use Illuminate\Support\Facades\Http;
use Stevebauman\Location\Facades\Location;

class LoginController extends Controller
{
    use ApiResponse;

    /**
     * Send a Forgot Password (OTP) to the user via email.
     *
     * @param  \App\Models\User  $user
     * @return void
     */

    private function sendOtp($user)
    {
        $code = rand(1000, 9999);

        // Store verification code in the database
        $verification = EmailOtp::updateOrCreate(
            ['user_id' => $user->id],
            [
                'verification_code' => $code,
                'expires_at' => Carbon::now()->addMinutes(1)
            ]
        );

        Mail::to($user->email)->send(new ForgotPasswordOtp($user, $code));
    }

    /**
     * User Login
     *
     * @param  \Illuminate\Http\Request  $request  The HTTP request with the Login query.
     * @return \Illuminate\Http\JsonResponse  JSON response with success or error.
     */

    public function userLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors(), 422);
        }
        $user = User::where('email', $request->email)->first();
        // dd($user);

        if($user->status == 'inactive'){
            return $this->error([], 'Your account is inactive. Please contact the administrator.', 422);
        }
        if ($user->two_factor == 1) {
            $responseData = [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'number'    => $user->number,
                'address'    => $user->address,
                'avatar'   => $user->avatar,
                'role'   => $user->role,
                'primary_beneficiary'   => $user->primary_beneficiary,
                'secondary_beneficiary'   => $user->secondary_beneficiary,
                'token'    => null,
            ];
            $this->sendOtp($user);
            return $this->success($responseData, 'Verification code sent', 200);
        } else {

            $credentials = $request->only('email', 'password');

            if (!$token = JWTAuth::attempt($credentials)) {
                return $this->error([], 'Invalid credentials', 401);
            }

            // Get the IP address
            $ipAddress = $request->ip();

            // Fetch location using IP address
            $location = $this->getLocationFromIP($ipAddress);

            // Save login history
            LoginHistory::create([
                'user_id' => $user->id,
                'ip_address' => $ipAddress,
                'location' => $location,
                'login_time' => now(),
            ]);

            $responseData = [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'number'    => $user->number,
                'address'    => $user->address,
                'avatar'   => $user->avatar,
                'role'   => $user->role,
                'primary_beneficiary'   => $user->primary_beneficiary,
                'secondary_beneficiary'   => $user->secondary_beneficiary,
                'token'    => $token,
            ];
            return $this->success($responseData, 'User authenticated successfully', 200);
        }
    }

    private function getLocationFromIP($ipAddress)
    {
        // Example using a free IP geolocation API
        $response = Http::get("http://ip-api.com/json/{$ipAddress}");
        if ($response->successful()) {
            return $response->json('city') . ',' . $response->json('region');
        }
        return 'Unknown';
    }

    /**
     * Two Factor Authentication
     *
     * @param  \Illuminate\Http\Request  $request  The HTTP request with the Login query.
     * @return \Illuminate\Http\JsonResponse  JSON response with success or error.
     */
    public function twoFactorVerify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'two_factor' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {
            $user = User::where('email', $request->email)->first();
            // dd($user);

            $verification = EmailOtp::where('user_id', $user->id)
                ->where('verification_code', $request->two_factor)
                ->where('expires_at', '>', Carbon::now())
                ->first();
            if ($verification) {

                $token = JWTAuth::fromUser($user);

                // Get the IP address
                $ipAddress = $request->ip();

                // Fetch location using IP address
                $location = $this->getLocationFromIP($ipAddress);

                // Save login history
                LoginHistory::create([
                    'user_id' => $user->id,
                    'ip_address' => $ipAddress,
                    'location' => $location,
                    'login_time' => now(),
                ]);

                $responseData = [
                    'id'       => $user->id,
                    'name'     => $user->name,
                    'email'    => $user->email,
                    'number'    => $user->number,
                    'address'    => $user->address,
                    'avatar'   => $user->avatar,
                    'role'   => $user->role,
                    'primary_beneficiary'   => $user->primary_beneficiary,
                    'secondary_beneficiary'   => $user->secondary_beneficiary,
                    'token'    => $token,
                ];
                // Delete the verification code after successful authentication
                $verification->delete();

                return $this->success($responseData, 'User authenticated successfully', 200);
            } else {
                return $this->error([], 'Invalid OTP', 401);
            }
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Verify Email to send otp
     *
     * @param  \Illuminate\Http\Request  $request .
     * @return \Illuminate\Http\JsonResponse  JSON response with success or error.
     */

    public function emailVerify(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors(), 422);
        }

        try {
            // Retrieve the user by email
            $user = User::where('email', $request->input('email'))->first();

            $this->sendOtp($user);

            return $this->success($user, 'OTP has been sent successfully.', 200);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Resend an OTP to the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */

    public function otpResend(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors(), 422);
        }

        try {
            // Retrieve the user by email
            $user = User::where('email', $request->input('email'))->first();

            $this->sendOtp($user);

            return $this->success($user, 'OTP has been sent successfully.', 200);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Verify the OTP sent to the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function otpVerify(Request $request)
    {

        // Validate the request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|numeric|digits:4',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors(), 422);
        }

        try {
            // Retrieve the user by email
            $user = User::where('email', $request->input('email'))->first();

            $verification = EmailOtp::where('user_id', $user->id)
                ->where('verification_code', $request->input('otp'))
                ->where('expires_at', '>', Carbon::now())
                ->first();


            if ($verification) {

                $user->email_verified_at = Carbon::now();
                $user->save();

                $verification->delete();

                return $this->success($user, 'OTP verified successfully', 200);
            } else {

                return $this->error([], 'Invalid or expired OTP', 400);
            }
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Password Reset to the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],
        ], [
            'password.min' => 'The password must be at least 8 characters long.',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors(), 422);
        }

        try {
            // Retrieve the user by email
            $user = User::where('email', $request->input('email'))->first();

            $user->password = Hash::make($request->input('password'));
            $user->save();

            return $this->success($user, 'Password Reset successfully.', 200);
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}
