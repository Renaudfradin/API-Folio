<?php

namespace App\Policies;

use App\Models\Camera;
use App\Models\User;

class CameraPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Camera $camera): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Camera $camera): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Camera $camera): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Camera $camera): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Camera $camera): bool
    {
        return $user->isAdmin();
    }
}
