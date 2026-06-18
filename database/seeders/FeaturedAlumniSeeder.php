<?php

namespace Database\Seeders;

use App\Models\AlumniProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FeaturedAlumniSeeder extends Seeder
{
    public function run(): void
    {
        $featured = [
            [
                'email' => 'francis.gagnaglo@htu.edu.gh',
                'name' => 'Francis Gagnaglo',
                'htu_index_number' => null,
                'profile' => [
                    'department' => 'Information Technology',
                    'programme' => 'BTech Information Technology',
                    'graduation_year' => '2024',
                    'phone' => '0244110001',
                    'location' => 'Accra',
                    'company' => 'Gagnaglo Digital',
                    'job_title' => 'Content Creator & Educator',
                    'bio' => 'HTU alumnus building digital communities and sharing tech education across Ghana.',
                ],
            ],
            [
                'email' => 'kwadwo.sheldon@htu.edu.gh',
                'name' => 'Kwadwo Sheldon',
                'htu_index_number' => null,
                'profile' => [
                    'department' => 'Information Technology',
                    'programme' => 'BTech Information Technology',
                    'graduation_year' => '2023',
                    'phone' => '0244110002',
                    'location' => 'Kumasi',
                    'company' => 'Sheldon Media',
                    'job_title' => 'Digital Media Entrepreneur',
                    'bio' => 'Alumnus known for creative media, storytelling, and engaging the next generation online.',
                ],
            ],
        ];

        foreach ($featured as $entry) {
            $user = User::firstOrCreate(
                ['email' => $entry['email']],
                [
                    'name' => $entry['name'],
                    'password' => Hash::make('password'),
                ]
            );

            if ($entry['htu_index_number']) {
                User::query()
                    ->where('htu_index_number', $entry['htu_index_number'])
                    ->whereKeyNot($user->id)
                    ->update(['htu_index_number' => null]);
            }

            $user->forceFill([
                'name' => $entry['name'],
                'role' => 'alumni',
                'status' => 'approved',
                'email_verified_at' => now(),
                'htu_index_number' => $entry['htu_index_number'],
            ])->save();

            AlumniProfile::updateOrCreate(
                ['user_id' => $user->id],
                $entry['profile']
            );
        }
    }
}
