<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Mail\ForgotPasswordMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Register a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'email'        => 'required|string|email|max:255|unique:users',
            'phone_number' => ['required','regex:/^[6-9]\d{9}$/'],
            'address'      => 'required|string|max:255',
            'pin_code'     => 'required|digits:6',
            'city'         => 'required|string|max:100',
            'state'        => 'required|string|max:100',
            'country'      => 'required|string|max:100',
            'password'     => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[@$!%*#?&]/',
                'confirmed',
            ],
        ], [
            'phone_number.regex'    => 'The phone number must be a valid 10 digit',
            'password.min'      => 'The password must be at least 8 characters long.',
            'password.regex'    => 'The password must contain at least one uppercase, lowercase letter and one special character.',
            'password.confirmed'=> 'The Password confirmation does not match.',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()
            ], 422);
        }

        try {
            // DB::beginTransaction();
            // create a user and save in DB
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'address' => $request->address,
                'pin_code' => $request->pin_code,
                'city' => $request->city,
                'state' => $request->state,
                'country' => $request->country,
                'password' => Hash::make($request->password),
            ]);

            // Generate token after save
            $token = $user->createToken('auth_token')->plainTextToken;

            // DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'User registered successfully',
                'user'    => $user,
                'token'   => $token,
            ], 201);

        } catch (\Exception $e) {
            // DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Registration failed. Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }

    }


    /**
     * Login user and generate token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        // Validate request and check email exists
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email|exists:users,email',
            'password' => 'required',
        ], [
            'email.exists' => 'This email is not registered with us.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()
            ], 422);
        }

        try {

            // get user in DB
            $user = User::where('email', $request->email)->first();

            // Check user & password
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'message' => 'Invalid email or password.'
                ], 401);
            }

            // Generate token
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'User login successfully.',
                'token'   => $token,
                'user'    => $user
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Login failed. Please try again later.'
            ], 500);
        }
    }


    /**
     * Logout user and revoke token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'message' => 'User logged out successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Logout failed. Please try again later.'
            ], 500);
        }
    }

    /**
     * Handle sending a password reset link to the user's email.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     *
     */
    public function forgotPassword(Request $request)
    {
        // check Validate request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'This email is not registered with us.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::where('email', $request->email)->first();

            // Generate token
            $token = Str::random(60);

            // Save token in password_resets
            $data = DB::table('password_resets')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => $token,
                    'created_at' => Carbon::now()
                ]
            );

            // Send email using custom Blade template
            Mail::to($user->email)->send(new ForgotPasswordMail($token, $user->name, $user->email));

            return response()->json([
                'status'  => true,
                'message' => 'Password reset link sent to your email.',
                'reset_token' => $token,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to send password reset email. Please try again later.'
            ], 500);
        }
    }

    /**
     * Handle resetting the user's password using a valid reset token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     *
     */
    public function resetPassword(Request $request)
    {
        // check Validate request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password'     => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[@$!%*#?&]/',
                'confirmed',
            ],
        ], [
            'password.min'      => 'The password must be at least 8 characters long.',
            'password.regex'    => 'The password must contain at least one uppercase, lowercase letter and one special character.',
            'password.confirmed'=> 'The Password confirmation does not match.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()
            ], 422);
        }

        try {
            // Check if token exists for email
            $reset = DB::table('password_resets')
                ->where('email', $request->email)
                ->where('token', $request->token)
                ->first();

            if (!$reset) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid token or email.'
                ], 400);
            }

            // Update users password
            $user = User::where('email', $request->email)->first();
            $user->password = Hash::make($request->password);
            $user->save();

            // Delete token
            DB::table('password_resets')
                ->where('email', $request->email)
                ->delete();

            return response()->json([
                'status' => true,
                'message' => 'Password has been reset successfully.'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Password reset failed. Please try again later.'
            ], 500);
        }
    }
}
