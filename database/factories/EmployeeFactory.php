<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Shift;
use App\Services\EmployeeIdGeneratorService;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    private static $increment = 0;

    public function definition(): array
    {

        self::$increment++;

        // Get the id of the most recent employee to achieve sequence 
        $base_id = app(EmployeeIdGeneratorService::class)
            ->generateEmployeeId(Shift::withoutGlobalScopes()->where('uuid', '60093ed8-a024-4a06-88a7-6f271c8562b0')->first()->uuid);

        // Get the shift id
        $shift_id = Shift::withoutGlobalScopes()
            ->where('uuid', '60093ed8-a024-4a06-88a7-6f271c8562b0')->first()->uuid; // Creates a shift automatically if not provided
        
        //Break the ID into parts
        $parts = explode('-', $base_id);

        $org_code = $parts[0];
        $year = $parts[1];
        $number = (int) $parts[2];

        // Add the increment offset
        $new_number = $number + (self::$increment - 1);

        // Set final id
        $final_id = sprintf('%s-%s-%05d', $org_code, $year, $new_number);

        return [
            // 'employee_id' => 'EMP-' . fake()->unique()->numberBetween(1000, 9999),
            'employee_id' => $final_id,
            
            // Relationships
            'shift_id' => $shift_id,

            // Personal Information
            'first_name' => fake()->firstName(),
            'nick_name' => fake()->optional()->firstName(),
            'middle_name' => fake()->optional()->lastName(),
            'last_name' => fake()->lastName(),
            'suffix' => fake()->optional()->suffix(),
            'date_of_birth' => fake()->date('Y-m-d', '-18 years'), // At least 18 years old
            'address' => fake()->address(),
            'email' => fake()->unique()->safeEmail(),
            'contact_number' => fake()->phoneNumber(),
            'civil_status' => fake()->randomElement(['Single', 'Married', 'Widowed', 'Separated']),
            'blood_type' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'height' => fake()->numberBetween(150, 200), // in cm
            'weight' => fake()->numberBetween(50, 100),  // in kg
            'gender' => fake()->randomElement(['Male', 'Female', 'Non-binary']),
            'religion' => fake()->optional()->randomElement(['Catholic', 'Christian', 'Muslim', 'Other']),

            // Employment Information
            'hire_date' => fake()->date(),
            'status' => fake()->randomElement(['active', 'resigned', 'terminated', 'on_leave', 'awol', 'suspended']),

            // Emergency Information
            'emergency_name' => fake()->name(),
            'emergency_relation' => fake()->randomElement(['Parent', 'Spouse', 'Sibling', 'Friend']),
            'emergency_contact' => fake()->phoneNumber(),
            'emergency_address' => fake()->address(),

            // Background Information
            'spouse_name' => fake()->optional()->name(),
            'spouse_contact' => fake()->optional()->phoneNumber(),
            'spouse_address' => fake()->optional()->address(),
            'father_name' => fake()->name('male'),
            'father_contact' => fake()->optional()->phoneNumber(),
            'father_address' => fake()->optional()->address(),
            'mother_name' => fake()->name('female'),
            'mother_contact' => fake()->optional()->phoneNumber(),
            'mother_address' => fake()->optional()->address(),
        ];
    }
}
