<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(6)
                ->mixedCase()
                ->numbers()
                ->symbols()
            ],
        ], [
            'name.required' => 'Name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Invalid email format',
            'email.unique' => 'Email is already taken',
            'password.required' => 'Password is required',
            'password.confirmed' => 'Passwords do not match',
            'password.min' => 'Password must be at least 6 characters',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'is_verified' => false,
            ]);

            // Login user
            Auth::login($user);

            // Generate OTP
            $otp = $user->generateOtp();

            // TODO: Send OTP via email or SMS
            // You can use Laravel Mail or SMS service here
            // Example: Mail::to($user->email)->send(new OtpMail($otp));
            
            // For development, you can log the OTP
            logger()->info("OTP for {$user->email}: {$otp}");

            return redirect()->route('OTP')->with('success', 'Account created successfully. Verification code has been sent.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'An error occurred during registration. Please try again.')
                ->withInput();
        }
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Invalid email format',
            'password.required' => 'Password is required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        // Attempt login
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if user is verified
            if (!$user->is_verified) {
                // Generate new OTP
                $otp = $user->generateOtp();
                
                // TODO: Send OTP
                logger()->info("OTP for {$user->email}: {$otp}");

                return redirect()->route('OTP')
                    ->with('info', 'Please verify your account first. A verification code has been sent.');
            }

            // Redirect to profile if verified
            return redirect()->intended('profile')
                ->with('success', 'Logged in successfully');
        }

        // Login failed
        return redirect()->back()
            ->withErrors(['email' => 'Email or password is incorrect'])
            ->withInput($request->only('email'));
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        // Validate OTP
        $validator = Validator::make($request->all(), [
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.required' => 'Verification code is required',
            'otp.size' => 'Verification code must be 6 digits',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $user = Auth::user();

        // Check if OTP is valid
        if (!$user->otp) {
            return redirect()->back()
                ->with('error', 'No verification code found. Please request a new one.');
        }

        // Check if OTP is expired
        if (!$user->isOtpValid()) {
            return redirect()->back()
                ->with('error', 'Verification code has expired. Please request a new one.');
        }

        // Verify OTP
        if ($user->otp !== $request->otp) {
            return redirect()->back()
                ->with('error', 'Incorrect verification code.');
        }

        // Mark user as verified
        $user->markAsVerified();

        return redirect('profile')
            ->with('success', 'Your account has been verified successfully!');
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request)
    {
        $user = Auth::user();

        if ($user->is_verified) {
            return redirect('profile')
                ->with('info', 'Your account is already verified');
        }

        // Generate new OTP
        $otp = $user->generateOtp();

        // TODO: Send OTP
        logger()->info("OTP for {$user->email}: {$otp}");

        return redirect()->back()
            ->with('success', 'A new verification code has been sent');
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully');
    }
}