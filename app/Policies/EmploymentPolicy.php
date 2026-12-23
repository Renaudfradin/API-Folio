<?php

namespace App\Policies;

use App\Models\Employment;
use App\Models\User;

class EmploymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Employment $employment): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Employment $employment): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Employment $employment): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Employment $employment): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Employment $employment): bool
    {
        return $user->isAdmin();
    }
}
