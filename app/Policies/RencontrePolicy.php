<?php

namespace App\Policies;

use App\Models\Rencontre;
use App\Models\User;

class RencontrePolicy
{
    public function delete(User $user, Rencontre $rencontre): bool
    {
        return $user->id === $rencontre->user_id;
    }
}