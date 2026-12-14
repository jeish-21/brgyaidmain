<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Barangay;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_history_preserves_actor_name_and_shows_philippine_local_time(): void
    {
        $actor = User::factory()->create(['name' => 'Historical Admin']);
        $actor->forceFill(['role' => 'admin', 'barangay_id' => Barangay::where('name', 'San Juan')->value('id')])->save();
        $viewer = User::factory()->create();
        $viewer->forceFill(['role' => 'admin', 'barangay_id' => $actor->barangay_id])->save();

        $this->travelTo(Carbon::parse('2026-11-21 02:33:14', 'UTC'));
        $this->actingAs($actor);
        AuditLog::record('updated', 'applications', 'Application status changed.');
        $this->actingAs($viewer);
        $actor->delete();
        config(['app.display_timezone' => null]);

        $this->get(route('admin.audit.index'))
            ->assertOk()
            ->assertSee('Historical Admin')
            ->assertSee('Nov 21, 2026 10:33:14')
            ->assertSee('updated')
            ->assertDontSee('System / deleted user');

        $this->get(route('admin.audit.index', ['search' => 'Historical Admin']))
            ->assertOk()
            ->assertSee('updated');

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => null,
            'actor_name' => 'Historical Admin',
            'action' => 'updated',
            'module' => 'applications',
            'description' => 'Application status changed.',
        ]);
    }

    public function test_admin_audit_shows_tenant_authentication_but_omits_user_management_events(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'barangay_id' => Barangay::where('name', 'San Juan')->value('id')])->save();
        $superadmin = User::factory()->create();
        $superadmin->forceFill(['role' => 'superadmin'])->save();

        $this->actingAs($admin);
        AuditLog::record('login', 'auth', 'User signed in.');
        $this->actingAs($superadmin);
        AuditLog::record('created', 'users', 'User account example created.');

        $this->actingAs($admin)
            ->get(route('admin.audit.index'))
            ->assertOk()
            ->assertSee('login')
            ->assertDontSee('User account example created.');

        $this->actingAs($superadmin)
            ->get(route('superadmin.systemaudit.system'))
            ->assertOk()
            ->assertSee('User signed in.')
            ->assertSee('User account example created.');
    }

    public function test_audit_hash_chain_detects_changes_and_rejects_direct_model_mutations(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill([
            'role' => 'admin',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
        ])->save();
        $this->actingAs($admin);

        AuditLog::record('created', 'applications', 'Application created.');
        AuditLog::record('deleted', 'applications', 'Application removed.');

        $integrity = AuditLog::verifyChainForBarangay((int) $admin->barangay_id);
        $this->assertTrue($integrity['integrity_ok']);
        $this->assertSame(2, $integrity['verified']);

        $event = AuditLog::firstOrFail();
        try {
            $event->update(['description' => 'Changed after recording.']);
            $this->fail('Audit event updates should be rejected.');
        } catch (\LogicException $exception) {
            $this->assertSame('Audit events are append-only.', $exception->getMessage());
        }
        try {
            AuditLog::create([
                'actor_name' => 'Untracked actor',
                'action' => 'created',
                'module' => 'applications',
                'description' => 'This event bypassed the append API.',
            ]);
            $this->fail('Audit events should only be created through the append API.');
        } catch (\LogicException $exception) {
            $this->assertSame('Audit events must be appended through AuditLog::record().', $exception->getMessage());
        }

        DB::table('audit_logs')
            ->where('id', $event->id)
            ->update(['description' => 'Changed outside Eloquent.']);

        $integrity = AuditLog::verifyChainForBarangay((int) $admin->barangay_id);
        $this->assertFalse($integrity['integrity_ok']);
        $this->assertSame($event->id, $integrity['first_invalid_id']);
        $this->get(route('admin.audit.index'))
            ->assertOk()
            ->assertSee('SHA-256 chain check failed')
            ->assertSee('Verification first failed at event #'.$event->id);
    }

    public function test_admin_audit_filters_by_severity_and_exports_only_visible_events(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill([
            'role' => 'admin',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
        ])->save();
        $this->actingAs($admin);
        AuditLog::record('deleted', 'applications', 'Removed outdated application.');
        AuditLog::record('updated', 'budget', 'Updated spending cap.');

        $this->get(route('admin.audit.index', ['severity' => 'warning']))
            ->assertOk()
            ->assertSee('deleted')
            ->assertDontSee('updated');

        $response = $this->get(route('admin.audit.export', ['severity' => 'warning']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Removed outdated application.', $response->streamedContent());
        $this->assertStringNotContainsString('Updated spending cap.', $response->streamedContent());
    }

    public function test_admin_audit_hides_release_completion_without_removing_it_from_the_hash_chain(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill([
            'role' => 'admin',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
        ])->save();
        $this->actingAs($admin);

        AuditLog::record('release_completed', 'budget', 'Release confirmation details.');
        $releaseEvent = AuditLog::latest('id')->firstOrFail();
        AuditLog::record('updated', 'budget', 'BudgetTransaction #3 updated.');
        $legacyUpdate = AuditLog::latest('id')->firstOrFail();
        AuditLog::record('updated', 'budget', 'Budget settings updated.');

        $this->get(route('admin.audit.index'))
            ->assertOk()
            ->assertSee('updated')
            ->assertSee('1 matching events')
            ->assertDontSee('Release confirmation details.')
            ->assertDontSee('BudgetTransaction #3 updated.')
            ->assertDontSee('SHA-256 chain verified')
            ->assertDontSee('Total events')
            ->assertDontSee('Active operators')
            ->assertDontSee('Event details')
            ->assertDontSee('BudgetTransaction #');

        $export = $this->get(route('admin.audit.export'))->assertOk();
        $this->assertStringContainsString('Budget settings updated.', $export->streamedContent());
        $this->assertStringNotContainsString('Release confirmation details.', $export->streamedContent());
        $this->assertStringNotContainsString('BudgetTransaction #3 updated.', $export->streamedContent());
        $this->assertDatabaseHas('audit_logs', [
            'id' => $releaseEvent->id,
            'action' => 'release_completed',
            'description' => 'Release confirmation details.',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'id' => $legacyUpdate->id,
            'action' => 'updated',
            'description' => 'BudgetTransaction #3 updated.',
        ]);

        $integrity = AuditLog::verifyChainForBarangay((int) $admin->barangay_id);
        $this->assertTrue($integrity['integrity_ok']);
        $this->assertSame(3, $integrity['total']);
    }

    public function test_hash_migration_backfills_existing_audit_events(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill([
            'role' => 'admin',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
        ])->save();
        $migration = require base_path('database/migrations/2026_12_04_202100_add_hash_chaining_to_audit_logs.php');
        $migration->down();

        DB::table('audit_logs')->insert([
            'actor_id' => $admin->id,
            'actor_name' => 'Legacy Admin',
            'barangay_id' => $admin->barangay_id,
            'action' => 'updated',
            'module' => 'applications',
            'description' => 'Historical audit event.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Legacy client',
            'created_at' => '2026-01-02 10:00:00',
            'updated_at' => '2026-01-02 10:00:00',
        ]);
        $migration->up();

        $integrity = AuditLog::verifyChainForBarangay((int) $admin->barangay_id);
        $this->assertTrue($integrity['integrity_ok']);
        $legacyEvent = DB::table('audit_logs')
            ->where('description', 'Historical audit event.')
            ->first();
        $this->assertSame('barangay:'.$admin->barangay_id, $legacyEvent->chain_key);
        $this->assertNotEmpty($legacyEvent->record_hash);
    }
}
