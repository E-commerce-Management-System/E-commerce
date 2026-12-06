<?php

namespace App\Services;

use App\Enums\UserStatus;
use App\Notifications\ResetPasswordNotification;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Traits\UploadImageTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

class AuthService
{
    use UploadImageTrait;

    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function register(array $data): array
    {
        $user = $this->userRepository->create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'status'   => UserStatus::Active->value,
        ]);

        $user->assignRole('customer');
        Mail::to($user->email)->queue(new WelcomeMail($user));

        $user->sendEmailVerificationNotification();

        $abilities = $user->hasRole('admin') ? ['admin:*'] : ['customer:*'];

        $token = $user->createToken('auth_token', $abilities)->plainTextToken;

        return ['user' => $user->load('roles'), 'token' => $token];
    }

    public function login(array $credentials, ?string $deviceName = null): array
    {
        $user = $this->userRepository->findByEmail($credentials['email']);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if ($user->status === UserStatus::Banned->value) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been banned.'],
            ]);
        }

        $abilities = $user->hasRole('admin') ? ['admin:*'] : ['customer:*'];

        $token = $user->createToken($deviceName ?? 'auth_token', $abilities)->plainTextToken;

        return ['user' => $user->load('roles'), 'token' => $token];
    }

    public function logout($user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function logoutAllDevices($user): void
    {
        $user->tokens()->delete();
    }

    public function listTokens($user)
    {
        return $user->tokens()->get();
    }

    public function revokeToken($user, int $tokenId): bool
    {
        $token = $user->tokens()->where('id', $tokenId)->first();

        if (! $token) {
            return false;
        }

        $token->delete();

        return true;
    }

    public function me($user)
    {
        return $user->load('roles');
    }

    public function updateProfile($user, array $data)
    {
        $this->userRepository->update($user->id, $data);

        return $user->fresh()->load('roles');
    }

    public function updateAvatar($user, UploadedFile $file)
    {
        $path = $this->replaceImage($user->avatar, $file, 'avatars', 400);

        $this->userRepository->update($user->id, ['avatar' => $path]);

        return $user->fresh()->load('roles');
    }

    public function forgotPassword(string $email): void
    {
        $user = $this->userRepository->findByEmail($email);

        $token = Password::createToken($user);

        $user->notify(new ResetPasswordNotification($token));
    }

    public function resetPassword(array $data): void
    {
        $status = Password::reset(
            $data,
            function ($user, $password) {
                $this->userRepository->update($user->id, [
                    'password' => Hash::make($password),
                ]);

                $user->tokens()->delete();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }
    }

    public function changePassword($user, array $data): void
    {
        if (! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        $this->userRepository->update($user->id, [
            'password' => Hash::make($data['password']),
        ]);

        $user->tokens()->where('id', '!=', $user->currentAccessToken()->id)->delete();
    }
}