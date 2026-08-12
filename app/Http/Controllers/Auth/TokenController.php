<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\TokenResource;
use App\Services\AuthService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class TokenController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected AuthService $authService
    ) {}

    public function index(Request $request)
    {
        $tokens = $this->authService->listTokens($request->user());

        return $this->successResponse(TokenResource::collection($tokens), 'Active sessions');
    }

    public function revoke(Request $request, int $tokenId)
    {
        $revoked = $this->authService->revokeToken($request->user(), $tokenId);

        if (! $revoked) {
            return $this->errorResponse('Token not found', 404);
        }

        return $this->successResponse(null, 'Token revoked successfully');
    }

    public function logoutAll(Request $request)
    {
        $this->authService->logoutAllDevices($request->user());

        return $this->successResponse(null, 'Logged out from all devices');
    }
}