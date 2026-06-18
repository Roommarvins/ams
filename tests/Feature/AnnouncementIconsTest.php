<?php

namespace Tests\Feature;

use App\Models\Announcement;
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
}
