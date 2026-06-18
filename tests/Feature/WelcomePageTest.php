<?php

namespace Tests\Feature;

use App\Models\AlumniProfile;
use App\Models\User;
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

        $this->get(route('welcome'))
            ->assertOk()
            ->assertSee('Connect. Grow. Give back.')
            ->assertSee('Life at HTU')
            ->assertSee('Meet our alumni');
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
