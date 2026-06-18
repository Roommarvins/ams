<?php

namespace Tests\Feature\Admin;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_audit_logs(): void
    {
        $admin = User::factory()->admin()->create();

        AuditLog::record('user.approved', $admin);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee('Audit Logs')
            ->assertSee('user.approved');
    }

    public function test_filter_by_action_works(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->alumni()->pending()->create();

        AuditLog::record('user.approved', $user, $admin->id);
        AuditLog::record('event.created', null, $admin->id);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['action' => 'user.approved']))
            ->assertOk()
            ->assertSee('<span class="badge bg-secondary">user.approved</span>', false)
            ->assertDontSee('<span class="badge bg-secondary">event.created</span>', false);
    }

    public function test_search_works(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Unique Admin Name']);
        $other = User::factory()->admin()->create(['name' => 'Other Admin']);

        AuditLog::record('user.approved', null, $admin->id);
        AuditLog::record('event.created', null, $other->id);

        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index', ['search' => 'Unique Admin']))
            ->assertOk()
            ->assertSee('<span class="badge bg-secondary">user.approved</span>', false)
            ->assertDontSee('<span class="badge bg-secondary">event.created</span>', false);
    }

    public function test_non_admin_cannot_view_audit_logs(): void
    {
        $alumni = User::factory()->alumni()->approved()->create();

        $this->actingAs($alumni)
            ->get(route('admin.audit-logs.index'))
            ->assertForbidden();
    }

    public function test_invalid_action_returns_422(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->getJson(route('admin.audit-logs.index', ['action' => 'invalid.action']))
            ->assertUnprocessable();
    }
}
