<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_create_user_form(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Create User');
    }

    public function test_admin_can_create_student_user(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'New Student',
                'email' => '0325069999@htu.edu.gh',
                'password' => 'password',
                'password_confirmation' => 'password',
                'role' => 'student',
                'status' => 'approved',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => '0325069999@htu.edu.gh',
            'role' => 'student',
            'status' => 'approved',
            'htu_index_number' => '0325069999',
        ]);
    }

    public function test_admin_can_update_user(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->student()->create(['name' => 'Old Name']);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $student), [
                'name' => 'Updated Name',
                'email' => $student->email,
                'role' => 'student',
                'status' => 'approved',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_admin_can_delete_user(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->student()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $student))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $student->id]);
    }

    public function test_admin_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertForbidden();
    }

    public function test_non_admin_cannot_create_user(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->get(route('admin.users.create'))
            ->assertForbidden();
    }
}
