<?php

namespace Tests\Feature;

use App\Models\AlumniProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileAvatarTest extends TestCase
{
    use RefreshDatabase;

    public function test_alumni_can_upload_profile_avatar(): void
    {
        Storage::fake('public');

        $user = User::factory()->alumni()->approved()->create();
        AlumniProfile::create(['user_id' => $user->id]);

        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200);

        $response = $this
            ->actingAs($user)
            ->put(route('alumni.profile.update'), [
                'avatar' => $file,
            ]);

        $response->assertRedirect(route('alumni.profile.edit'));

        $profile = $user->fresh()->alumniProfile;
        $this->assertNotNull($profile->avatar_path);
        Storage::disk('public')->assertExists($profile->avatar_path);
        $this->assertNotNull($user->fresh()->avatarUrl());
    }

    public function test_student_can_upload_profile_avatar(): void
    {
        Storage::fake('public');

        $user = User::factory()->student()->create();
        $profile = $user->studentProfile;
        $this->assertNotNull($profile);

        $file = UploadedFile::fake()->image('avatar.png', 200, 200);

        $response = $this
            ->actingAs($user)
            ->put(route('student.profile.update'), [
                'avatar' => $file,
            ]);

        $response->assertRedirect(route('student.profile.edit'));

        $profile->refresh();
        $this->assertNotNull($profile->avatar_path);
        Storage::disk('public')->assertExists($profile->avatar_path);
        $this->assertNotNull($user->fresh()->avatarUrl());
    }

    public function test_admin_can_upload_profile_avatar(): void
    {
        Storage::fake('public');

        $user = User::factory()->admin()->create();

        $file = UploadedFile::fake()->image('avatar.webp', 200, 200);

        $response = $this
            ->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $file,
            ]);

        $response->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
        $this->assertNotNull($user->avatarUrl());
    }

    public function test_avatar_upload_rejects_invalid_files(): void
    {
        Storage::fake('public');

        $user = User::factory()->student()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('student.profile.edit'))
            ->put(route('student.profile.update'), [
                'avatar' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ]);

        $response->assertSessionHasErrors('avatar');
        $this->assertNull($user->fresh()->studentProfile?->avatar_path);
    }
}
