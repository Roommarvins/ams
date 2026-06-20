<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementCoverImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_cover_image_on_create(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $cover = UploadedFile::fake()->create('cover.jpg', 100, 'image/jpeg');

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'Campus Open Day',
                'body' => 'Join us for the annual open day event.',
                'publish' => '1',
                'cover_image' => $cover,
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->where('title', 'Campus Open Day')->first();

        $this->assertNotNull($announcement);
        $this->assertNotNull($announcement->cover_image_path);
        $this->assertStringStartsWith('announcements/covers/', $announcement->cover_image_path);
        Storage::disk('public')->assertExists($announcement->cover_image_path);
    }

    public function test_cover_image_is_visible_on_announcements_index(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $path = UploadedFile::fake()->create('banner.png', 100, 'image/png')->store('announcements/covers', 'public');

        $announcement = Announcement::factory()->create([
            'created_by' => $admin->id,
            'published_at' => now(),
            'cover_image_path' => $path,
        ]);

        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee($announcement->coverImageUrl(), false);
    }

    public function test_cover_image_is_visible_on_announcement_show_page(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $path = UploadedFile::fake()->create('hero.jpg', 100, 'image/jpeg')->store('announcements/covers', 'public');

        $announcement = Announcement::factory()->create([
            'created_by' => $admin->id,
            'published_at' => now(),
            'cover_image_path' => $path,
        ]);

        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->get(route('announcements.show', $announcement))
            ->assertOk()
            ->assertSee($announcement->coverImageUrl(), false)
            ->assertSee($announcement->title);
    }
}
