<?php

namespace App\Actions\Leave;

use App\Models\Leave;

class GetAllLeaves
{
    public function handle()
    {
        return Leave::all();
    }
}