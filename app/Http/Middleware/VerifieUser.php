<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifieUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect('signin')
                ->with('error', 'you must be logged in to access this page.');
        }

        $user = Auth::user();

        // Check if user is verified
        if (!$user->is_verified) {
            // Generate OTP if not exists or expired
            if (!$user->otp || !$user->isOtpValid()) {
                $otp = $user->generateOtp();
                // TODO: Send OTP
                logger()->info("OTP for {$user->email}: {$otp}");
            }

            return redirect()->route('OTP')
                ->with('warning', 'account not verified. please verify to proceed.');
        }

        return $next($request);
    }
}