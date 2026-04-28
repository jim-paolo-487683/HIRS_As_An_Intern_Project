<?php

namespace App\Actions\User;

use App\Models\User;

class GetUser
{
    public function handle(User $user)
    {
        return $user;
    }
}
