<?php

namespace App\Policies;

use App\Models\SlaSetting;
use App\Models\User;

class SlaSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isSupervisor();
    }

    public function view(User $user, SlaSetting $slaSetting): bool
    {
        return $user->isAdmin() || $user->isSupervisor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isSupervisor();
    }

    public function update(User $user, SlaSetting $slaSetting): bool
    {
        return $user->isAdmin() || $user->isSupervisor();
    }

    public function delete(User $user, SlaSetting $slaSetting): bool
    {
        return $user->isAdmin() || $user->isSupervisor();
    }
}
