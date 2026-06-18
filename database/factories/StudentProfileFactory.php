<?php

namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    protected $model = StudentProfile::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'department' => $this->faker->randomElement(['Information Technology', 'Computer Science', 'Business Administration']),
            'program' => $this->faker->randomElement(['BSc Information Technology', 'BSc Computer Science', 'BSc Business Administration']),
            'level' => $this->faker->randomElement(['100', '200', '300', '400']),
            'phone' => $this->faker->numerify('024#######'),
        ];
    }
}
