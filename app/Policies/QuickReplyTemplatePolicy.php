<?php

namespace App\Policies;

use App\Models\QuickReplyTemplate;
use App\Models\User;

class QuickReplyTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isSupervisor() || $user->isTechnician();
    }

    public function view(User $user, QuickReplyTemplate $template): bool
    {
        return $user->isAdmin() || $user->isSupervisor() || $user->isTechnician();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isSupervisor() || $user->isTechnician();
    }

    public function update(User $user, QuickReplyTemplate $template): bool
    {
        return $user->isAdmin() || $user->isSupervisor() || $user->isTechnician();
    }

    public function delete(User $user, QuickReplyTemplate $template): bool
    {
        return $user->isAdmin() || $user->isSupervisor() || $user->isTechnician();
    }
}
