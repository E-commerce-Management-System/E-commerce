<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class EmailVerificationController extends Controller
{
    use ApiResponseTrait;

    /**
     * Send verification email (protected, auth:sanctum)
     */
    public function send(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->successResponse(null, 'Email already verified');
        }

        $request->user()->sendEmailVerificationNotification();

        return $this->successResponse(null, 'Verification link sent to your email');
    }

    /**
     * Verify email via signed URL (id + hash) — this is the link clicked from the email
     */
    public function verify(EmailVerificationRequest $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->successResponse(null, 'Email already verified');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return $this->successResponse(null, 'Email verified successfully');
    }

    /**
     * Resend verification email, rate limited (protected, auth:sanctum)
     */
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->successResponse(null, 'Email already verified');
        }

        $key = 'verify-email:'.$request->user()->id;

        if (RateLimiter::tooManyAttempts($key, 1)) {
            return $this->errorResponse(
                'Please wait before requesting another verification email',
                429
            );
        }

        RateLimiter::hit($key, 60);

        $request->user()->sendEmailVerificationNotification();

        return $this->successResponse(null, 'Verification link resent to your email');
    }
}