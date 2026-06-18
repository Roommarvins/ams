<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\UserRegistrationApproved;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_notifications_index(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        Notification::send($alumni, new UserRegistrationApproved);

        $this->actingAs($alumni)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Account approved');
    }

    public function test_mark_notification_as_read(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();
        Notification::send($alumni, new UserRegistrationApproved);

        $notification = $alumni->notifications()->first();

        $this->actingAs($alumni)
            ->patch(route('notifications.read', $notification))
            ->assertRedirect(route('login'));

        $this->assertNotNull($notification->fresh()->read_at);
    }
}
