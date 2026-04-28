<?php

namespace App\Actions\Shift;

use App\Models\Shift;

class GetAllShifts
{
    public function handle()
    {
        return Shift::all();
    }
}
