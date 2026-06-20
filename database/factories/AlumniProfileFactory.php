<?php

namespace Database\Factories;

use App\Models\AlumniProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AlumniProfile>
 */
class AlumniProfileFactory extends Factory
{
    protected $model = AlumniProfile::class;

    public function definition(): array
    {
        return [
            'department' => fake()->randomElement(['Computer Science', 'Information Technology', 'Business Administration']),
            'programme' => fake()->randomElement(['BSc Computer Science', 'BSc Information Technology', 'BSc Business Administration']),
            'graduation_year' => (string) fake()->numberBetween(2010, 2024),
            'phone' => fake()->numerify('024#######'),
            'location' => fake()->city(),
            'company' => fake()->company(),
            'job_title' => fake()->jobTitle(),
            'industry' => fake()->randomElement(['Technology', 'Finance', 'Healthcare', 'Education']),
            'bio' => fake()->sentence(12),
        ];
    }
}
