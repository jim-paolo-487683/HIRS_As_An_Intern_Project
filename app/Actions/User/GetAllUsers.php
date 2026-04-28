<?php

namespace App\Actions\User;

use App\Models\User;

class GetAllUsers
{
    public function handle()
    {
        return User::all();
    }
}
