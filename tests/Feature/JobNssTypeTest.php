<?php

namespace Tests\Feature;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobNssTypeTest extends TestCase
{
    use RefreshDatabase;

    public function test_jobs_index_can_filter_by_nss_type(): void
    {
        $student = User::factory()->student()->create();
        $alumni = User::factory()->alumni()->approved()->create();

        JobPost::create([
            'user_id' => $alumni->id,
            'title' => 'NSS Placement',
            'company' => 'Public Sector',
            'type' => 'nss',
            'description' => 'National Service opportunity.',
            'status' => 'active',
        ]);

        $this->actingAs($student)
            ->get(route('jobs.index', ['type' => 'nss']))
            ->assertOk()
            ->assertSee('NSS Placement')
            ->assertSee('NSS');
    }

    public function test_alumni_can_create_nss_opportunity(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->post(route('alumni.jobs.store'), [
                'title' => 'NSS IT Support',
                'company' => 'Regional Office',
                'type' => 'nss',
                'description' => 'Serve your nation while building IT skills.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('job_posts', [
            'user_id' => $alumni->id,
            'type' => 'nss',
            'title' => 'NSS IT Support',
        ]);
    }
}
