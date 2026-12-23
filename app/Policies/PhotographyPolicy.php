<?php

namespace App\Policies;

use App\Models\Photography;
use App\Models\User;

class PhotographyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Photography $photography): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Photography $photography): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Photography $photography): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Photography $photography): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Photography $photography): bool
    {
        return $user->isAdmin();
    }

    public function reorder(User $user): bool
    {
        return $user->isAdmin();
    }
}
