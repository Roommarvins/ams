<?php

namespace Database\Seeders;

use App\Models\AlumniProfile;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\JobPost;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@htu.edu.gh'],
            [
                'name' => 'HTU Admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->forceFill(['role' => 'admin', 'status' => 'approved', 'email_verified_at' => now()])->save();

        $alumniOne = User::firstOrCreate(
            ['email' => 'alumni@htu.edu.gh'],
            [
                'name' => 'Jane Alumni',
                'password' => Hash::make('password'),
            ]
        );
        $alumniOne->forceFill(['role' => 'alumni', 'status' => 'approved', 'email_verified_at' => now()])->save();

        AlumniProfile::updateOrCreate(
            ['user_id' => $alumniOne->id],
            [
                'department' => 'Computer Science',
                'programme' => 'BSc Computer Science',
                'graduation_year' => '2018',
                'phone' => '0244000001',
                'location' => 'Accra',
                'company' => 'Tech Solutions Ltd',
                'job_title' => 'Software Engineer',
                'bio' => 'HTU graduate passionate about technology.',
            ]
        );

        $alumniTwo = User::firstOrCreate(
            ['email' => 'kwame@htu.edu.gh'],
            [
                'name' => 'Kwame Mensah',
                'password' => Hash::make('password'),
            ]
        );
        $alumniTwo->forceFill(['role' => 'alumni', 'status' => 'approved', 'email_verified_at' => now()])->save();

        AlumniProfile::updateOrCreate(
            ['user_id' => $alumniTwo->id],
            [
                'department' => 'Business Administration',
                'programme' => 'BSc Business Administration',
                'graduation_year' => '2020',
                'phone' => '0244000002',
                'location' => 'Kumasi',
                'company' => 'Mensah Ventures',
                'job_title' => 'Business Analyst',
                'bio' => 'Business graduate building ventures across Ashanti Region.',
            ]
        );

        $alumniThree = User::firstOrCreate(
            ['email' => 'amara@htu.edu.gh'],
            [
                'name' => 'Amara Osei',
                'password' => Hash::make('password'),
            ]
        );
        $alumniThree->forceFill(['role' => 'alumni', 'status' => 'approved', 'email_verified_at' => now()])->save();

        AlumniProfile::updateOrCreate(
            ['user_id' => $alumniThree->id],
            [
                'department' => 'Computer Science',
                'programme' => 'BSc Computer Science',
                'graduation_year' => '2018',
                'phone' => '0244000004',
                'location' => 'Accra',
                'company' => 'Digital Forge Ghana',
                'job_title' => 'Product Manager',
                'bio' => 'CS graduate from the Class of 2018.',
            ]
        );

        $alumniFour = User::firstOrCreate(
            ['email' => 'kofi@htu.edu.gh'],
            [
                'name' => 'Kofi Asante',
                'password' => Hash::make('password'),
            ]
        );
        $alumniFour->forceFill(['role' => 'alumni', 'status' => 'approved', 'email_verified_at' => now()])->save();

        AlumniProfile::updateOrCreate(
            ['user_id' => $alumniFour->id],
            [
                'department' => 'Computer Science',
                'programme' => 'BSc Computer Science',
                'graduation_year' => '2018',
                'phone' => '0244000005',
                'location' => 'Tema',
                'company' => 'Coastal Systems',
                'job_title' => 'DevOps Engineer',
                'bio' => 'Infrastructure engineer supporting cloud adoption in Ghana.',
            ]
        );

        $student = User::firstOrCreate(
            ['email' => '0325060001@htu.edu.gh'],
            [
                'name' => 'John Student',
                'password' => Hash::make('password'),
            ]
        );
        $student->forceFill([
            'role' => 'student',
            'status' => 'approved',
            'email_verified_at' => now(),
            'htu_index_number' => '0325060001',
        ])->save();

        StudentProfile::updateOrCreate(
            ['user_id' => $student->id],
            [
                'department' => 'Information Technology',
                'program' => 'BSc Information Technology',
                'level' => '300',
                'phone' => '0244000003',
            ]
        );

        $pending = User::firstOrCreate(
            ['email' => 'pending@htu.edu.gh'],
            [
                'name' => 'Pending Alumni',
                'password' => Hash::make('password'),
            ]
        );
        $pending->forceFill(['role' => 'alumni', 'status' => 'pending'])->save();

        Announcement::firstOrCreate(
            ['title' => 'Welcome to HTU Alumni Management System'],
            [
                'body' => 'This platform connects HTU alumni, students, and administrators.',
                'created_by' => $admin->id,
                'published_at' => now(),
            ]
        );

        Event::firstOrCreate(
            ['title' => 'Annual Alumni Homecoming'],
            [
                'description' => 'Join fellow alumni for networking and celebration.',
                'venue' => 'HTU Main Campus',
                'event_date' => now()->addMonths(2),
                'capacity' => 500,
                'created_by' => $admin->id,
            ]
        );

        JobPost::firstOrCreate(
            [
                'user_id' => $admin->id,
                'title' => 'Graduate Software Developer',
            ],
            [
                'company' => 'HTU Partner Corp',
                'type' => 'job',
                'location' => 'Accra',
                'description' => 'Entry-level software development role for HTU graduates.',
                'deadline' => now()->addMonth(),
                'status' => 'active',
            ]
        );

        $this->call(FeaturedAlumniSeeder::class);
        $this->call(DemoContentSeeder::class);
    }
}
