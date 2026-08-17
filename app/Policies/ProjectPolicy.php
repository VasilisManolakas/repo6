<?php

namespace App\Policies;

use App\Models\Tenant;
use App\Models\User;

class ProjectPolicy
{
    public function view(User $user, Tenant $tenant): bool
    {
        return $tenant->owner_id === $user->id;
    }
}
