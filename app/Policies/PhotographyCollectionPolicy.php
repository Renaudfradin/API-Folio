<?php

namespace App\Policies;

use App\Models\PhotographyCollection;
use App\Models\User;

class PhotographyCollectionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, PhotographyCollection $photographyCollection): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, PhotographyCollection $photographyCollection): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, PhotographyCollection $photographyCollection): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, PhotographyCollection $photographyCollection): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, PhotographyCollection $photographyCollection): bool
    {
        return $user->isAdmin();
    }
}
