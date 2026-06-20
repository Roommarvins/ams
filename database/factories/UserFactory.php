<?php

namespace Database\Factories;

use App\Models\AlumniProfile;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role' => 'alumni',
            'status' => 'approved',
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function student(): static
    {
        $index = '03'.$this->faker->numerify('##').'06'.$this->faker->numerify('####');

        return $this->state(fn (array $attributes) => [
            'email' => $index.'@htu.edu.gh',
            'htu_index_number' => $index,
            'role' => 'student',
            'status' => 'approved',
            'email_verified_at' => now(),
        ])->afterCreating(function (User $user) {
            if (! $user->studentProfile) {
                StudentProfile::factory()->create(['user_id' => $user->id]);
            }
        });
    }

    public function alumni(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'alumni',
        ])->afterCreating(function (User $user) {
            if (! $user->alumniProfile) {
                AlumniProfile::factory()->create(['user_id' => $user->id]);
            }
        });
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }
}
