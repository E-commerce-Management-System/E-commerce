<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('roles')->paginate($request->integer('per_page', 15));

        return $this->successResponse(UserResource::collection($users)->response()->getData(true), 'Users list');
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);

        return $this->successResponse(new UserResource($user->load('roles')), 'User detail');
    }

    public function assignRole(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'role' => ['required', 'string', 'exists:roles,name'],
        ]);

        $user->syncRoles([$request->input('role')]);

        return $this->successResponse(new UserResource($user->fresh()->load('roles')), 'Role assigned');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $user->tokens()->delete();
        $user->delete();

        return $this->successResponse(null, 'User deleted');
    }
}