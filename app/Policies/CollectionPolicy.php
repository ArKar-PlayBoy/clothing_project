<?php

namespace App\Policies;

use App\Models\Collection;
use App\Models\User;

class CollectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function view(User $user, Collection $collection): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function update(User $user, Collection $collection): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function delete(User $user, Collection $collection): bool
    {
        return $user->isAdmin();
    }
}

