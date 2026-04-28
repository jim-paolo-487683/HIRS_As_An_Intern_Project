<?php

namespace App\Http\Controllers;

use App\Models\ShiftSchedule;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftScheduleController extends Controller
{

    public function index($shift_uuid)
    {
        // Fetch all schedules for the given shift UUID, ordered by day_of_week
        $schedules = ShiftSchedule::where('shift_uuid', $shift_uuid)
            ->orderBy('day_of_week')
            ->get();

        // Optional: structure the response by day names for easier frontend usage
        $dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $structuredSchedules = $schedules->mapWithKeys(function ($schedule) use ($dayNames) {
            return [$dayNames[$schedule->day_of_week] => $schedule];
        });

        return response()->json([
            'shift_uuid' => $shift_uuid,
            'schedules' => $structuredSchedules,
        ]);
    }



    public function store(Request $request)
    {

        $validated = $request->validate([
            'shift_uuid' => 'required|exists:shifts,uuid',
            'schedules' => 'required|array|min:1',
        ]);

        foreach ($validated['schedules'] as $schedule) {

            $isRestDay = (bool) ($schedule['is_rest_day'] ?? false);
            $isFlexi = (bool) ($schedule['is_flexi'] ?? false);

            ShiftSchedule::create([
                'shift_uuid' => $validated['shift_uuid'],
                'day_of_week' => $schedule['day_of_week'],

                // Time fields
                'required_am_time_in' => $isRestDay ? null : ($schedule['required_am_time_in'] ?: null),
                'required_am_time_out' => $isRestDay ? null : ($schedule['required_am_time_out'] ?: null),
                'required_pm_time_in' => $isRestDay ? null : ($schedule['required_pm_time_in'] ?: null),
                'required_pm_time_out' => $isRestDay ? null : ($schedule['required_pm_time_out'] ?: null),

                'break_minutes' => ($schedule['break_minutes'] !== '' ? (int) $schedule['break_minutes'] : 0),
                'grace_period_minutes' => ($schedule['grace_period_minutes'] !== '' ? (int) $schedule['grace_period_minutes'] : 0),
                'required_hours_per_day' => ($schedule['required_hours_per_day'] !== '' ? (int) $schedule['required_hours_per_day'] : 8),


                // Flags
                'is_rest_day' => $isRestDay,
                'is_flexi' => $isRestDay ? false : $isFlexi,
                'cross_midnight' => $isRestDay ? false : ($schedule['cross_midnight'] ?? false),

                // Flexi fields
                'flexi_time_from' => (! $isRestDay && $isFlexi)
                    ? ($schedule['flexi_time_from'] ?: null)
                    : null,

                'flexi_time_to' => (! $isRestDay && $isFlexi)
                    ? ($schedule['flexi_time_to'] ?: null)
                    : null,
            ]);
        }

    }

    public function update(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'schedules' => 'required|array|min:1',
            // add additional validation rules if needed
        ]);

        // Delete old schedules
        $shift->schedules()->delete();

        // Re-create schedules
        foreach ($validated['schedules'] as $schedule) {
            $isRestDay = (bool) ($schedule['is_rest_day'] ?? false);
            $isFlexi = (bool) ($schedule['is_flexi'] ?? false);

            ShiftSchedule::create([
                'shift_uuid' => $shift->id,
                'day_of_week' => $schedule['day_of_week'],

                // Time fields
                'am_time_in' => $isRestDay ? null : ($schedule['am_time_in'] ?: null),
                'am_time_out' => $isRestDay ? null : ($schedule['am_time_out'] ?: null),
                'pm_time_in' => $isRestDay ? null : ($schedule['pm_time_in'] ?: null),
                'pm_time_out' => $isRestDay ? null : ($schedule['pm_time_out'] ?: null),

                // Numeric fields
                'break_minutes' => $isRestDay
                    ? null
                    : ($schedule['break_minutes'] !== '' ? (int) $schedule['break_minutes'] : 0),
                'grace_period_minutes' => $isRestDay
                    ? null
                    : ($schedule['grace_period_minutes'] !== '' ? (int) $schedule['grace_period_minutes'] : 0),
                'required_hours_per_day' => $isRestDay
                    ? null
                    : ($schedule['required_hours_per_day'] !== '' ? (int) $schedule['required_hours_per_day'] : 8),

                // Flags
                'is_rest_day' => $isRestDay,
                'is_flexi' => $isRestDay ? false : $isFlexi,
                'cross_midnight' => $isRestDay ? false : ($schedule['cross_midnight'] ?? false),

                // Flexi fields
                'flexi_time_from' => (! $isRestDay && $isFlexi)
                    ? ($schedule['flexi_time_from'] ?: null)
                    : null,
                'flexi_time_to' => (! $isRestDay && $isFlexi)
                    ? ($schedule['flexi_time_to'] ?: null)
                    : null,
            ]);
        }

        return response()->json(['message' => 'Schedules updated successfully']);
    }
}
