<?php

namespace App\Actions\Leave;

use App\Models\Leave;

class CreateLeave 
{
    public function handle(array $data)
    {
        return Leave::create($data);
    }
}
