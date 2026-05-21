<?php

namespace App\Policies;

use App\Models\User;

class AcademicYearPolicy
{
    public function viewAny(User $user): bool { return $user->hasPermission('view'); }
    public function view(User $user): bool    { return $user->hasPermission('view'); }
    public function create(User $user): bool  { return $user->hasPermission('create'); }
    public function update(User $user): bool  { return $user->hasPermission('edit'); }
    public function delete(User $user): bool  { return $user->hasPermission('delete'); }
}
