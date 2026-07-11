<?php

namespace App\Policies;

use App\Models\User;

class AdminPolicy
{
    public function viewAdmin1(User $user) { return $user->role === 'admin1'; }
    public function viewAdmin2(User $user) { return $user->role === 'admin2'; }
    public function viewUser(User $user)   { return $user->role === 'user';   }
}