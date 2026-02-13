<?php

namespace App\Policies;

use App\Models\ReportFilterTemplate;
use App\Models\User;

class ReportFilterTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ReportFilterTemplate $template): bool
    {
        return $template->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ReportFilterTemplate $template): bool
    {
        return $template->user_id === $user->id;
    }

    public function delete(User $user, ReportFilterTemplate $template): bool
    {
        return $template->user_id === $user->id;
    }
}
