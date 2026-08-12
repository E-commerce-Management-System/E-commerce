<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\AuthService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class PasswordController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected AuthService $authService
    ) {}

    public function forgot(ForgotPasswordRequest $request)
    {
        $this->authService->forgotPassword($request->validated('email'));

        return $this->successResponse(null, 'Password reset link sent to your email');
    }

    public function reset(ResetPasswordRequest $request)
    {
        $this->authService->resetPassword($request->validated());

        return $this->successResponse(null, 'Password has been reset successfully');
    }

    public function change(ChangePasswordRequest $request)
    {
        $this->authService->changePassword($request->user(), $request->validated());

        return $this->successResponse(null, 'Password changed successfully');
    }
}