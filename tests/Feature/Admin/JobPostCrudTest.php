<?php

namespace Tests\Feature\Admin;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobPostCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_create_job_form(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.jobs.create'))
            ->assertOk()
            ->assertSee('Post Job');
    }

    public function test_admin_can_create_job_post(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.jobs.store'), [
                'title' => 'Campus IT Support',
                'company' => 'HTU',
                'type' => 'job',
                'description' => 'Provide technical support to students and staff.',
            ])
            ->assertRedirect(route('admin.jobs.index'));

        $this->assertDatabaseHas('job_posts', [
            'user_id' => $admin->id,
            'title' => 'Campus IT Support',
            'company' => 'HTU',
            'type' => 'job',
            'status' => 'active',
        ]);
    }

    public function test_student_cannot_access_admin_job_create(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('admin.jobs.create'))
            ->assertForbidden();
    }

    public function test_admin_can_update_job_post(): void
    {
        $admin = User::factory()->admin()->create();
        $job = JobPost::create([
            'user_id' => $admin->id,
            'title' => 'Old Title',
            'company' => 'Old Co',
            'type' => 'job',
            'description' => 'Old description.',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.jobs.update', $job), [
                'title' => 'Updated Title',
                'company' => 'New Co',
                'type' => 'internship',
                'description' => 'Updated description.',
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.jobs.index'));

        $this->assertDatabaseHas('job_posts', [
            'id' => $job->id,
            'title' => 'Updated Title',
            'company' => 'New Co',
            'type' => 'internship',
        ]);
    }
}
