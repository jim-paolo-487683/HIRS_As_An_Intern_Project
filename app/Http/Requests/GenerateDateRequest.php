<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Actions\EmployeeTimeLog\GetEmployeeLatestTimeLog;
use Carbon\Carbon;

class GenerateDateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid'],
            'start_date' => ['required', 'date'],
            'number_of_days' => ['required', 'integer', 'min:1', 'max:365'],
            'first_name' => ['required'],
            'middle_name' => ['required'],
            'last_name' => ['required'],
            
        ];
    }

    public function withValidator($validator)
    {
        // Runs only if based rules passed
        $validator->after(function ($validator) {

            if (! $this->uuid || ! $this->start_date) {
                return;
            }

            $last_log = (new GetEmployeeLatestTimeLog)->handle($this->uuid);

            if (! $last_log || ! $last_log->date) {
                return;
            }

            $last_log_date = Carbon::parse($last_log->date)->toDateString();
            $start_date = Carbon::parse($this->start_date);

            // dd($last_log_date);
            // Checks night shift
            if ($last_log->cross_midnight) {

                if (! $start_date->isSameDay($last_log_date)) {
                    $validator->errors()->add(
                        'start_date',
                        "Last attendance was a night shift. Start date must be $last_log_date."
                    );
                    // dd("Last attendance was a night shift. Start date must be $last_log_date.");
                }
                return;
            } 
            
            // Checks normal shift
            $expected_date = Carbon::parse($last_log_date)->addDay()->toDateString();

            // dd($expected_date);
            if (! $start_date->isSameDay($expected_date)) {
                $validator->errors()->add(
                    'start_date',
                    "Start date must be {$expected_date} (the day after last attendance)."
                );
                // dd("Start date must be {$expected_date} (the day after last attendance).");
            }
        });
    }
}
