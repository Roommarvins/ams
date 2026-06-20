<?php

namespace Tests\Feature;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JobPostImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_alumni_can_upload_flyer_on_create(): void
    {
        Storage::fake('public');

        $alumni = User::factory()->alumni()->approved()->create();
        $flyer = UploadedFile::fake()->create('flyer.jpg', 100, 'image/jpeg');

        $this->actingAs($alumni)
            ->post(route('alumni.jobs.store'), [
                'title' => 'Software Engineer',
                'company' => 'Tech Co',
                'type' => 'job',
                'description' => 'Build great software with our team.',
                'flyer' => $flyer,
            ])
            ->assertRedirect(route('alumni.jobs.index'));

        $job = JobPost::query()->where('title', 'Software Engineer')->first();

        $this->assertNotNull($job);
        $this->assertNotNull($job->flyer_path);
        $this->assertStringStartsWith('job-posts/flyers/', $job->flyer_path);
        Storage::disk('public')->assertExists($job->flyer_path);
    }

    public function test_flyer_is_visible_on_jobs_index(): void
    {
        Storage::fake('public');

        $alumni = User::factory()->alumni()->approved()->create();
        $path = UploadedFile::fake()->create('banner.png', 100, 'image/png')->store('job-posts/flyers', 'public');

        $job = JobPost::create([
            'user_id' => $alumni->id,
            'title' => 'Design Intern',
            'company' => 'Creative Agency',
            'type' => 'internship',
            'description' => 'Support the design team on client projects.',
            'flyer_path' => $path,
            'status' => 'active',
        ]);

        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('jobs.index'))
            ->assertOk()
            ->assertSee($job->flyerUrl(), false)
            ->assertSee('Design Intern');
    }

    public function test_flyer_is_visible_on_job_show_page(): void
    {
        Storage::fake('public');

        $alumni = User::factory()->alumni()->approved()->create();
        $path = UploadedFile::fake()->create('hero.jpg', 100, 'image/jpeg')->store('job-posts/flyers', 'public');

        $job = JobPost::create([
            'user_id' => $alumni->id,
            'title' => 'Volunteer Coordinator',
            'company' => 'Community NGO',
            'type' => 'volunteer',
            'description' => 'Help coordinate community outreach programs.',
            'flyer_path' => $path,
            'status' => 'active',
        ]);

        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee($job->flyerUrl(), false)
            ->assertSee('Volunteer Coordinator');
    }

    public function test_admin_can_upload_flyer_on_create(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $flyer = UploadedFile::fake()->create('flyer.jpg', 100, 'image/jpeg');

        $this->actingAs($admin)
            ->post(route('admin.jobs.store'), [
                'title' => 'Campus IT Support',
                'company' => 'HTU',
                'type' => 'job',
                'description' => 'Provide technical support to students and staff.',
                'flyer' => $flyer,
            ])
            ->assertRedirect(route('admin.jobs.index'));

        $job = JobPost::query()->where('title', 'Campus IT Support')->first();

        $this->assertNotNull($job);
        $this->assertNotNull($job->flyer_path);
        Storage::disk('public')->assertExists($job->flyer_path);
    }
}
