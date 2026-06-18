<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserListFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_all_users_by_name(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->alumni()->approved()->create(['name' => 'Alice Alumni']);
        User::factory()->student()->create(['name' => 'Bob Student']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['search' => 'Alice']))
            ->assertOk()
            ->assertSee('Alice Alumni')
            ->assertDontSee('Bob Student');
    }

    public function test_admin_can_search_all_users_by_email(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->alumni()->approved()->create(['email' => 'alice@example.com']);
        User::factory()->student()->create(['email' => 'bob@example.com']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['search' => 'alice@example']))
            ->assertOk()
            ->assertSee('alice@example.com')
            ->assertDontSee('bob@example.com');
    }

    public function test_admin_can_search_pending_users(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->pending()->alumni()->create(['name' => 'Pending Alice']);
        User::factory()->pending()->student()->create(['name' => 'Pending Bob']);

        $this->actingAs($admin)
            ->get(route('admin.users.pending', ['search' => 'Alice']))
            ->assertOk()
            ->assertSee('Pending Alice')
            ->assertDontSee('Pending Bob');
    }

    public function test_non_admin_cannot_search_users(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->get(route('admin.users.index', ['search' => 'test']))
            ->assertForbidden();
    }
}
