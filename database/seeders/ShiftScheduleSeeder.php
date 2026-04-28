<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ShiftSchedule;
use App\Models\Shift;

class ShiftScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shift_id = Shift::where('shift_name', 'Regular Shift')->value('uuid');

        $shift_schedule = new ShiftSchedule();

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 1,
        //     'required_am_time_in' => '07:00',
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => '17:00',
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 2,
        //     'required_am_time_in' => '07:00',
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => '17:00',
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 3,
        //     'required_am_time_in' => '07:00',
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => '17:00',
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 4,
        //     'required_am_time_in' => '07:00',
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => '17:00',
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 5,
        //     'required_am_time_in' => '07:00',
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => '17:00',
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 6,
        //     'required_am_time_in' => '07:00',
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => '14:00',
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 0,
        //     'required_am_time_in' => '07:00',
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => '17:00',
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => true,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        // $shift_id = Shift::where('shift_name', 'Night/Graveyard Shift')->value('uuid');

        // // $shift_schedule = new ShiftSchedule();

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 1,
        //     'required_am_time_in' => null,
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => '23:00',
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 2,
        //     'required_am_time_in' => null,
        //     'required_am_time_out' => '07:00',
        //     'required_pm_time_in' => '23:00',
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 3,
        //     'required_am_time_in' => null,
        //     'required_am_time_out' => '07:00',
        //     'required_pm_time_in' => '23:00',
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 4,
        //     'required_am_time_in' => null,
        //     'required_am_time_out' => '07:00',
        //     'required_pm_time_in' => '23:00',
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 5,
        //     'required_am_time_in' => null,
        //     'required_am_time_out' => '07:00',
        //     'required_pm_time_in' => '23:00',
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 6,
        //     'required_am_time_in' => null,
        //     'required_am_time_out' => '07:00',
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => true,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 0,
        //     'required_am_time_in' => null,
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => true,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        // $shift_id = Shift::where('shift_name', 'Morning Part-Time Shift')->value('uuid');

        // // $shift_schedule = new ShiftSchedule();

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 1,
        //     'required_am_time_in' => '08:00',
        //     'required_am_time_out' => '12:00',
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 2,
        //     'required_am_time_in' => '08:00',
        //     'required_am_time_out' => '12:00',
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 3,
        //     'required_am_time_in' => '08:00',
        //     'required_am_time_out' => '12:00',
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 4,
        //     'required_am_time_in' => '08:00',
        //     'required_am_time_out' => '12:00',
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 5,
        //     'required_am_time_in' => '08:00',
        //     'required_am_time_out' => '12:00',
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 6,
        //     'required_am_time_in' => '08:00',
        //     'required_am_time_out' => '12:00',
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => false,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => true
        // ]);

        // $shift_schedule->create([
        //     'shift_uuid' => $shift_id,
        //     'day_of_week' => 0,
        //     'required_am_time_in' => null,
        //     'required_am_time_out' => null,
        //     'required_pm_time_in' => null,
        //     'required_pm_time_out' => null,
        //     'break_minutes' => 0,
        //     'grace_period_minutes' => 15,
        //     'required_hours_per_day' => 8,
        //     'is_rest_day' => true,
        //     'is_flexi' => false,
        //     'flexi_time_from' => null,
        //     'flexi_time_to' => null,
        //     'cross_midnight' => false
        // ]);

        $shift_id = Shift::where('shift_name', 'Hybrid Shift')->value('uuid');

        // $shift_schedule = new ShiftSchedule();

        $shift_schedule->create([
            'shift_uuid' => $shift_id,
            'day_of_week' => 1,
            'required_am_time_in' => '08:00',
            'required_am_time_out' => '12:00',
            'required_pm_time_in' => null,
            'required_pm_time_out' => null,
            'break_minutes' => 0,
            'grace_period_minutes' => 15,
            'required_hours_per_day' => 8,
            'is_rest_day' => false,
            'is_flexi' => false,
            'flexi_time_from' => null,
            'flexi_time_to' => null,
            'cross_midnight' => false
        ]);

        $shift_schedule->create([
            'shift_uuid' => $shift_id,
            'day_of_week' => 2,
            'required_am_time_in' => '08:00',
            'required_am_time_out' => null,
            'required_pm_time_in' => null,
            'required_pm_time_out' => '17:00',
            'break_minutes' => 0,
            'grace_period_minutes' => 15,
            'required_hours_per_day' => 8,
            'is_rest_day' => false,
            'is_flexi' => false,
            'flexi_time_from' => null,
            'flexi_time_to' => null,
            'cross_midnight' => false
        ]);

        $shift_schedule->create([
            'shift_uuid' => $shift_id,
            'day_of_week' => 3,
            'required_am_time_in' => '08:00',
            'required_am_time_out' => '12:00',
            'required_pm_time_in' => '22:00',
            'required_pm_time_out' => null,
            'break_minutes' => 0,
            'grace_period_minutes' => 15,
            'required_hours_per_day' => 8,
            'is_rest_day' => false,
            'is_flexi' => false,
            'flexi_time_from' => null,
            'flexi_time_to' => null,
            'cross_midnight' => true
        ]);

        $shift_schedule->create([
            'shift_uuid' => $shift_id,
            'day_of_week' => 4,
            'required_am_time_in' => null,
            'required_am_time_out' => '07:00',
            'required_pm_time_in' => '22:00',
            'required_pm_time_out' => null,
            'break_minutes' => 0,
            'grace_period_minutes' => 15,
            'required_hours_per_day' => 8,
            'is_rest_day' => false,
            'is_flexi' => false,
            'flexi_time_from' => null,
            'flexi_time_to' => null,
            'cross_midnight' => true
        ]);

        $shift_schedule->create([
            'shift_uuid' => $shift_id,
            'day_of_week' => 5,
            'required_am_time_in' => null,
            'required_am_time_out' => '07:00',
            'required_pm_time_in' => '22:00',
            'required_pm_time_out' => null,
            'break_minutes' => 0,
            'grace_period_minutes' => 15,
            'required_hours_per_day' => 8,
            'is_rest_day' => false,
            'is_flexi' => false,
            'flexi_time_from' => null,
            'flexi_time_to' => null,
            'cross_midnight' => true
        ]);

        $shift_schedule->create([
            'shift_uuid' => $shift_id,
            'day_of_week' => 6,
            'required_am_time_in' => null,
            'required_am_time_out' => '07:00',
            'required_pm_time_in' => '13:00',
            'required_pm_time_out' => '17:00',
            'break_minutes' => 0,
            'grace_period_minutes' => 15,
            'required_hours_per_day' => 8,
            'is_rest_day' => false,
            'is_flexi' => false,
            'flexi_time_from' => null,
            'flexi_time_to' => null,
            'cross_midnight' => false
        ]);

        $shift_schedule->create([
            'shift_uuid' => $shift_id,
            'day_of_week' => 0,
            'required_am_time_in' => null,
            'required_am_time_out' => null,
            'required_pm_time_in' => '13:00',
            'required_pm_time_out' => '17:00',
            'break_minutes' => 0,
            'grace_period_minutes' => 15,
            'required_hours_per_day' => 8,
            'is_rest_day' => false,
            'is_flexi' => false,
            'flexi_time_from' => null,
            'flexi_time_to' => null,
            'cross_midnight' => false
        ]);
    }
}
