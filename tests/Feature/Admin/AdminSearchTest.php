<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_search(): void
    {
        $this->get(route('admin.search', ['q' => 'test']))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_search_users(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->alumni()->approved()->create(['name' => 'Searchable Jane']);

        $this->actingAs($admin)
            ->get(route('admin.search', ['q' => 'Searchable']))
            ->assertOk()
            ->assertSee('Searchable Jane');
    }
}
