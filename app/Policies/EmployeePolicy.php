<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Employee;

class EmployeePolicy
{
    /**
     * Create a new policy instance.
     */

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->is_admin == 1;
    }

    public function update(User $user, Employee $employee): bool
    {
        return $user->is_admin == 1;
    }

    public function delete(User $user, Employee $employee): bool
    {
        return $user->is_admin == 1;
    }
}
