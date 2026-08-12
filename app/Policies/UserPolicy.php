<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('user.view');
    }

    public function view(User $user, User $target): bool
    {
        return $user->can('user.view') || $user->id === $target->id;
    }

    public function update(User $user, User $target): bool
    {
        return $user->can('user.update') || $user->id === $target->id;
    }

    public function delete(User $user, User $target): bool
    {
        return $user->can('user.delete') && $user->id !== $target->id;
    }
}