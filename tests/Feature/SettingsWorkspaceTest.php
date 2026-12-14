<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Barangay;
use App\Models\BudgetTransaction;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_settings_pages_show_live_values_and_unavailable_capabilities_honestly(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        foreach ([
            'admin.settings.config',
            'admin.settings.cycle',
            'admin.settings.review',
            'admin.settings.notif',
            'admin.settings.role',
            'admin.settings.system',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $this->get(route('admin.settings.cycle'))
            ->assertSee('Application cycle and dates')
            ->assertSee('Beneficiary applications open')
            ->assertSee('Beneficiary application deadline')
            ->assertDontSee('Planning-only funding splits')
            ->assertDontSee('Safeguards not available as settings')
            ->assertDontSee('Student applications open')
            ->assertDontSee('Student submission deadline');
        $this->get(route('admin.settings.config'))
            ->assertSee('Active application year')
            ->assertDontSee('Active academic year');

        $this->get(route('admin.settings.notif'))
            ->assertSee('Admin notification bell')
            ->assertDontSee('Email configuration')
            ->assertDontSee('SMS provider');
        $this->get(route('admin.settings.role'))
            ->assertSee('Student')
            ->assertSee('Barangay Admin')
            ->assertSee('Super Admin')
            ->assertSee('no new roles are being introduced');
        $this->get(route('admin.settings.system'))
            ->assertSee('Audit integrity')
            ->assertSee('No retention period is asserted');
    }

    public function test_general_settings_are_saved_only_for_the_current_barangay(): void
    {
        $admin = $this->createAdmin();
        $otherBarangay = Barangay::where('id', '<>', $admin->barangay_id)->firstOrFail();
        $otherAdmin = $this->createAdmin($otherBarangay);
        $this->actingAs($admin)
            ->put(route('admin.settings.section.update', 'general'), [
                'active_academic_year' => '2027-2028',
            ])
            ->assertRedirect(route('admin.settings.config'))
            ->assertSessionHas('success', 'General settings saved.');

        $this->assertDatabaseHas('app_settings', [
            'key' => 'active_academic_year',
            'value' => '2027-2028',
            'barangay_id' => $admin->barangay_id,
            'updated_by' => $admin->id,
        ]);
        $this->assertDatabaseMissing('app_settings', [
            'key' => 'active_academic_year',
            'barangay_id' => $otherAdmin->barangay_id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'barangay_id' => $admin->barangay_id,
            'module' => 'settings',
            'action' => 'updated',
        ]);

        $student = User::factory()->create(['barangay_id' => $admin->barangay_id]);
        $this->actingAs($student)
            ->get(route('student.applications.create'))
            ->assertOk()
            ->assertSee('value="2027-2028"', false)
            ->assertSee('GWA scale');
        $this->actingAs($admin)
            ->get(route('admin.applications.create'))
            ->assertOk()
            ->assertSee('value="2027-2028"', false);
    }

    public function test_cycle_dates_gate_beneficiary_application_submission_without_changing_the_ledger(): void
    {
        $admin = $this->createAdmin();
        $student = User::factory()->create(['barangay_id' => $admin->barangay_id]);
        $scholarship = Scholarship::create([
            'barangay_id' => $admin->barangay_id,
            'name' => 'Test Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
        $this->actingAs($admin)
            ->put(route('admin.settings.section.update', 'cycle'), [
                'cycle_code' => 'AY-2026-2027',
                'application_start_date' => today()->subDays(5)->toDateString(),
                'student_submission_deadline' => today()->subDay()->toDateString(),
                'verification_deadline' => today()->addDays(5)->toDateString(),
            ])
            ->assertRedirect(route('admin.settings.cycle'));

        $this->assertSame(0, BudgetTransaction::where('barangay_id', $admin->barangay_id)->count());

        $payload = $this->applicationPayload($admin->barangay_id, $scholarship->id);
        $this->actingAs($student)
            ->from(route('student.applications.create'))
            ->post(route('student.applications.store'), $payload)
            ->assertRedirect(route('student.applications.create'))
            ->assertSessionHasErrors('application_period');

        $this->assertSame(0, Application::where('user_id', $student->id)->count());
    }

    public function test_review_thresholds_require_valid_weights_and_are_scale_aware_advisory_indicators(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin)
            ->from(route('admin.settings.review'))
            ->put(route('admin.settings.section.update', 'review'), [
                'review_gwa_scale' => 'percentage',
                'review_gwa_floor' => '85',
                'review_monthly_income_limit' => '25000',
                'review_weight_academic' => '0.60',
                'review_weight_income' => '0.30',
                'review_weight_community' => '0.10',
            ])
            ->assertRedirect(route('admin.settings.review'))
            ->assertSessionHas('success', 'Review rules saved.');

        $scholarship = Scholarship::create([
            'barangay_id' => $admin->barangay_id,
            'name' => 'Test Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
        $application = Application::create([
            'barangay_id' => $admin->barangay_id,
            'scholarship_id' => $scholarship->id,
            'full_name' => 'Manual Review Applicant',
            'barangay' => $admin->barangay->name,
            'contact_number' => '09171234567',
            'monthly_income' => 25000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Computer Science',
            'gwa' => '1.75',
            'status' => 'Document Review',
        ]);

        $this->get(route('admin.applications.show', $application))
            ->assertOk()
            ->assertSee('Manual review: GWA scale not recorded')
            ->assertSee('do not automatically approve or reject');

        $application->update([
            'gwa' => '84',
            'gwa_scale' => 'percentage',
        ]);
        $this->get(route('admin.applications.show', $application))
            ->assertOk()
            ->assertSee('Below configured floor');
    }

    public function test_failed_login_attempt_for_a_known_account_is_recorded_in_its_barangay_chain(): void
    {
        $admin = $this->createAdmin();

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'not-the-password',
            'role' => 'admin',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseHas('audit_logs', [
            'barangay_id' => $admin->barangay_id,
            'module' => 'auth',
            'action' => 'failed_login',
            'description' => 'Authentication attempt was rejected.',
        ]);
        $this->assertSame(
            1,
            AuditLog::where('barangay_id', $admin->barangay_id)->where('action', 'failed_login')->count()
        );
    }

    private function createAdmin(?Barangay $barangay = null): User
    {
        $barangay ??= Barangay::where('name', 'San Juan')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $barangay->id]);
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function applicationPayload(int $barangayId, int $scholarshipId): array
    {
        return [
            'barangay_id' => $barangayId,
            'full_name' => 'Window Test Applicant',
            'contact_number' => '09171234567',
            'monthly_income' => 25000,
            'scholarship_id' => $scholarshipId,
            'school' => 'Example University',
            'course' => 'Computer Science',
            'academic_year' => '2026-2027',
            'gwa' => '85',
            'gwa_scale' => 'percentage',
        ];
    }
}
