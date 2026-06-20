<?php

namespace Tests\Feature;

use App\Models\AlumniProfile;
use App\Models\User;
use App\Models\VerifiedGraduate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_returns_200(): void
    {
        User::factory()->alumni()->create([
            'name' => 'Jane Alumni',
            'email' => 'alumni@htu.edu.gh',
            'status' => 'approved',
        ]);

        VerifiedGraduate::create([
            'student_id' => '0325060099',
            'full_name' => 'DOE, JANE',
            'programme' => 'BSc IT',
            'qualification_level' => 'BTech',
            'graduation_year' => 2025,
            'graduating_class' => '2025',
        ]);

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Connect. Grow. Give back.')
            ->assertSee('Life at HTU')
            ->assertSee('Meet our alumni')
            ->assertSee('Verified graduates')
            ->assertSee('data-count-to="1"', false)
            ->assertSee('landing-countup.js', false);
    }

    public function test_welcome_page_graduate_count_uses_verified_graduates_table(): void
    {
        User::factory()->alumni()->count(3)->create(['status' => 'approved']);

        foreach (range(1, 5) as $index) {
            VerifiedGraduate::create([
                'student_id' => sprintf('0325060%03d', $index),
                'full_name' => "GRADUATE {$index}",
                'programme' => 'BSc IT',
                'qualification_level' => 'BTech',
                'graduation_year' => 2025,
                'graduating_class' => '2025',
            ]);
        }

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('data-count-to="5"', false);
    }

    public function test_welcome_page_graduate_count_falls_back_to_approved_alumni_when_roster_empty(): void
    {
        User::factory()->alumni()->count(3)->create(['status' => 'approved']);

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('data-count-to="3"', false);
    }

    public function test_welcome_page_spotlight_falls_back_without_seeded_users(): void
    {
        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Meet our alumni')
            ->assertSee('Francis Gagnaglo')
            ->assertSee('Kwadwo Sheldon')
            ->assertSee('Content Creator & Educator · Gagnaglo Digital')
            ->assertSee('Digital Media Entrepreneur · Sheldon Media')
            ->assertSee('Class of 2024')
            ->assertSee('Class of 2023')
            ->assertSee('francis-gagnaglo.jpg')
            ->assertSee('kwadwo-sheldon.jpg')
            ->assertDontSee('Emmanuel Kwame Segbe')
            ->assertDontSee('Vanessa Peace Assasey')
            ->assertDontSee('Jane Alumni');
    }

    public function test_welcome_page_spotlight_shows_featured_alumni(): void
    {
        $francis = User::factory()->alumni()->create([
            'name' => 'Francis Gagnaglo',
            'email' => 'francis.gagnaglo@htu.edu.gh',
            'status' => 'approved',
        ]);

        AlumniProfile::create([
            'user_id' => $francis->id,
            'department' => 'Information Technology',
            'programme' => 'BTech Information Technology',
            'graduation_year' => '2024',
            'company' => 'Gagnaglo Digital',
            'job_title' => 'Content Creator & Educator',
            'bio' => 'HTU alumnus building digital communities and sharing tech education across Ghana.',
        ]);

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Francis Gagnaglo')
            ->assertSee('francis-gagnaglo.jpg')
            ->assertSee('Kwadwo Sheldon');
    }
}
