<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUserAvatarTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_alumni_with_avatar_and_profile(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Avatar Alumni',
                'email' => 'avatar-alumni@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => 'alumni',
                'status' => 'approved',
                'htu_index_number' => '0300000001',
                'company' => 'Tech Co',
                'job_title' => 'Developer',
                'bio' => 'Experienced engineer.',
                'avatar' => UploadedFile::fake()->create('avatar.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'avatar-alumni@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
        $this->assertDatabaseHas('alumni_profiles', [
            'user_id' => $user->id,
            'company' => 'Tech Co',
            'job_title' => 'Developer',
        ]);
    }
}
