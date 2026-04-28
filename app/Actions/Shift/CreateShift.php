<?php

namespace App\Actions\Shift;

use App\Models\Shift;

class CreateShift
{
    public function handle(array $data)
    {
        return Shift::create($data);
    }
}
