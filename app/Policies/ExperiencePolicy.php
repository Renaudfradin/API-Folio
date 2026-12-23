<?php

namespace App\Policies;

use App\Models\Experience;
use App\Models\User;

class ExperiencePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Experience $experience): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Experience $experience): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Experience $experience): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Experience $experience): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Experience $experience): bool
    {
        return $user->isAdmin();
    }

    public function reorder(User $user): bool
    {
        return $user->isAdmin();
    }
}
