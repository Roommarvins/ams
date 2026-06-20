<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\AnnouncementLike;
use App\Models\MentorshipRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementIconsTest extends TestCase
{
    use RefreshDatabase;

    public function test_announcement_index_shows_lucide_icon_markup(): void
    {
        $admin = User::factory()->admin()->create();
        Announcement::factory()->create(['created_by' => $admin->id, 'published_at' => now()]);

        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('data-lucide="heart"', false)
            ->assertSee('data-lucide="message-circle"', false);
    }

    public function test_announcement_index_shows_inline_like_form(): void
    {
        $admin = User::factory()->admin()->create();
        $announcement = Announcement::factory()->create(['created_by' => $admin->id, 'published_at' => now()]);
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee(route('announcements.like', $announcement), false)
            ->assertSee(route('announcements.comments.store', $announcement), false);
    }

    public function test_announcement_index_shows_known_connection_liker_summary(): void
    {
        $admin = User::factory()->admin()->create();
        $announcement = Announcement::factory()->create(['created_by' => $admin->id, 'published_at' => now()]);

        $student = User::factory()->student()->create(['name' => 'Kwame Student']);
        $alumni = User::factory()->alumni()->approved()->create(['name' => 'Jane Alumni']);

        MentorshipRequest::query()->forceCreate([
            'student_id' => $student->id,
            'alumni_id' => $alumni->id,
            'field_of_interest' => 'Software',
            'message' => 'Mentorship connection',
            'status' => 'accepted',
        ]);

        AnnouncementLike::create([
            'announcement_id' => $announcement->id,
            'user_id' => $alumni->id,
        ]);

        $this->actingAs($student)
            ->get(route('announcements.index'))
            ->assertOk()
            ->assertSee('Jane liked this', false);
    }
}
