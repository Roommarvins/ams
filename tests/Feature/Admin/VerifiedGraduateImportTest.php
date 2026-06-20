<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\VerifiedGraduate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerifiedGraduateImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_import_bundled_csv(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.verified-graduates.import.bundled-csv'))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertGreaterThan(0, VerifiedGraduate::count());
    }

    public function test_non_admin_cannot_import_bundled_csv(): void
    {
        $alumni = User::factory()->alumni()->create(['status' => 'approved']);

        $this->actingAs($alumni)
            ->post(route('admin.verified-graduates.import.bundled-csv'))
            ->assertForbidden();
    }

    public function test_admin_can_view_verified_graduates_index_with_bulk_actions(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.verified-graduates.index'))
            ->assertOk()
            ->assertSee('Import from HTU website')
            ->assertSee('Import bundled CSV');
    }
}
