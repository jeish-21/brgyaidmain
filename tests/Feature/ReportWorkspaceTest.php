<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\BudgetTransaction;
use App\Models\ReportExport;
use App\Models\Scholarship;
use App\Models\ScholarshipRenewal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_filters_only_count_matching_confirmed_payments_and_print_real_applications(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin);
        $current = $this->makeApplication($admin, $scholarship, [
            'full_name' => 'Current Year Scholar',
            'academic_year' => '2026-2027',
            'year_level' => '2nd Year',
            'status' => 'Approved',
            'gwa' => '1.50',
            'gwa_scale' => 'point_lower_better',
        ]);
        $legacy = $this->makeApplication($admin, $scholarship, [
            'full_name' => 'Unassigned Legacy Scholar',
            'academic_year' => null,
            'status' => 'Approved',
        ]);
        $this->makeApplication($admin, $scholarship, [
            'full_name' => 'Mixed Scale Scholar',
            'academic_year' => '2026-2027',
            'gwa' => '85',
            'gwa_scale' => 'percentage',
            'status' => 'Approved',
        ]);
        $this->createTransaction($admin, $current, 'recorded', 1200, 'BT-MATCHED');
        $this->createTransaction($admin, null, 'recorded', 999, 'BT-UNLINKED');
        $this->createTransaction($admin, $current, 'committed', 500, 'BT-COMMITTED');

        $this->get(route('admin.reports.index', ['academic_year' => '2026-2027']))
            ->assertOk()
            ->assertSee('Current Year Scholar')
            ->assertDontSee('Unassigned Legacy Scholar')
            ->assertSee('₱1,200.00')
            ->assertDontSee('₱2,199.00')
            ->assertSee('Unclassified or mixed GWA scales; average withheld')
            ->assertSee('2026-2027');

        $this->get(route('admin.reports.masterlist', ['academic_year' => '2026-2027']))
            ->assertOk()
            ->assertSee('Approved Beneficiary Application Masterlist')
            ->assertSee('Current Year Scholar')
            ->assertSee('2nd Year')
            ->assertDontSee('Unassigned Legacy Scholar');
        $this->get(route('admin.reports.active', ['academic_year' => '2026-2027']))
            ->assertOk()
            ->assertSee('Approved beneficiary applications')
            ->assertSee('Current Year Scholar');
        $this->get(route('admin.reports.gwa', ['academic_year' => '2026-2027']))
            ->assertOk()
            ->assertSee('Unclassified or mixed GWA scales; average withheld')
            ->assertSee('Point scale (lower is better)')
            ->assertSee('Percentage (higher is better)');

        $this->get(route('admin.reports.index', ['academic_year' => '__unassigned__']))
            ->assertOk()
            ->assertSee('Unassigned Legacy Scholar')
            ->assertDontSee('Current Year Scholar');
    }

    public function test_csv_exports_are_persisted_with_hash_and_only_downloaded_when_hash_matches(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin);
        $this->makeApplication($admin, $scholarship, [
            'full_name' => 'Exported Scholar',
            'academic_year' => '2026-2027',
            'status' => 'Approved',
        ]);

        $response = $this->post(route('admin.reports.export'), [
            'academic_year' => '2026-2027',
            'sections' => ['beneficiaries'],
        ])->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Exported Scholar', $response->streamedContent());

        $export = ReportExport::firstOrFail();
        Storage::disk('local')->assertExists($export->file_path);
        $this->assertSame(hash_file('sha256', Storage::disk('local')->path($export->file_path)), $export->sha256);
        $this->get(route('admin.reports.exports.download', $export))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        Storage::disk('local')->put($export->file_path, 'tampered');
        $this->withoutExceptionHandling();
        $this->expectException(\RuntimeException::class);
        $this->get(route('admin.reports.exports.download', $export));
    }

    public function test_post_audit_export_is_a_saved_report_with_actual_ledger_totals(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin);
        $application = $this->makeApplication($admin, $scholarship, [
            'full_name' => 'Audit Report Scholar',
            'academic_year' => '2026-2027',
            'status' => 'Approved',
        ]);
        BudgetTransaction::create([
            'barangay_id' => $admin->barangay_id,
            'reference' => 'BT-POST-AUDIT-001',
            'type' => 'allotment',
            'program' => 'Tertiary Assistance',
            'amount' => 5000,
            'fiscal_year' => 2027,
            'transaction_date' => '2027-01-10',
            'description' => 'Post-audit report test allotment.',
            'created_by' => $admin->id,
        ]);
        $this->createTransaction($admin, $application, 'recorded', 1200, 'BT-POST-AUDIT-PAID');
        $response = $this->post(route('admin.reports.post-audit'), [
            'academic_year' => '2026-2027',
            'fiscal_year' => '2027',
        ])->assertOk()->assertHeader('content-type', 'text/html; charset=UTF-8');
        $content = $response->streamedContent();

        $this->assertStringContainsString('Audit Report Scholar', $content);
        $this->assertStringContainsString('₱1,200.00', $content);
        $this->assertStringContainsString('BT-POST-AUDIT-PAID', $content);
        $this->assertStringNotContainsString('96.5%', $content);
        $export = ReportExport::where('format', 'html')->firstOrFail();
        Storage::disk('local')->assertExists($export->file_path);
    }

    public function test_renewal_tracking_requires_a_grades_document_and_audits_valid_status_transitions(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin);
        $application = $this->makeApplication($admin, $scholarship, [
            'full_name' => 'Renewing Scholar',
            'academic_year' => '2025-2026',
            'status' => 'Approved',
        ]);

        $this->post(route('admin.reports.renewals.store', $application), [
            'academic_year' => '2026-2027',
        ])->assertRedirect(route('admin.reports.renew', ['academic_year' => '2026-2027']));
        $renewal = ScholarshipRenewal::firstOrFail();
        $this->get(route('admin.reports.renew', ['academic_year' => '2026-2027']))
            ->assertOk()
            ->assertSee('Renewing Scholar')
            ->assertSee('0.0%');

        $this->patch(route('admin.reports.renewals.update', $renewal), [
            'status' => 'grades_submitted',
            'renewal_gwa' => '1.75',
        ])->assertSessionHasErrors('grades_document');

        $this->patch(route('admin.reports.renewals.update', $renewal), [
            'status' => 'grades_submitted',
            'renewal_gwa' => '1.75',
            'grades_document' => UploadedFile::fake()->create('grades.pdf', 100, 'application/pdf'),
        ])->assertRedirect();
        $renewal->refresh();
        $this->assertSame('grades_submitted', $renewal->status);
        $this->assertNotNull($renewal->grades_submitted_at);
        Storage::disk('local')->assertExists($renewal->grades_document_path);
        $this->get(route('admin.reports.renewals.document', $renewal))->assertOk();
        $this->get(route('admin.reports.renew', ['academic_year' => '2026-2027']))
            ->assertOk()
            ->assertSee('Download submitted grade document');

        $this->patch(route('admin.reports.renewals.update', $renewal), [
            'status' => 'renewed',
            'renewal_gwa' => '1.75',
        ])->assertRedirect();
        $this->assertSame('renewed', $renewal->fresh()->status);
        $this->assertNotNull($renewal->fresh()->decision_at);
        $this->assertDatabaseHas('audit_logs', [
            'module' => 'reports',
            'action' => 'renewal_status_renewed',
        ]);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function createScholarship(User $admin): Scholarship
    {
        return Scholarship::create([
            'barangay_id' => $admin->barangay_id,
            'name' => 'Tertiary Support',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
    }

    private function makeApplication(User $admin, Scholarship $scholarship, array $attributes = []): Application
    {
        return Application::create(array_merge([
            'barangay_id' => $admin->barangay_id,
            'scholarship_id' => $scholarship->id,
            'full_name' => 'Report Scholar',
            'barangay' => $admin->barangay?->name ?? 'Assigned barangay',
            'contact_number' => '09171234567',
            'email' => 'report.scholar@example.test',
            'monthly_income' => 20000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Education',
            'gwa' => '1.50',
            'academic_year' => '2026-2027',
            'status' => 'Approved',
        ], $attributes));
    }

    private function createTransaction(User $admin, ?Application $application, string $status, float $amount, string $reference): BudgetTransaction
    {
        return BudgetTransaction::create([
            'barangay_id' => $admin->barangay_id,
            'reference' => $reference,
            'type' => 'disbursement',
            'program' => 'Tertiary Assistance',
            'amount' => $amount,
            'fiscal_year' => 2027,
            'transaction_date' => '2027-01-10',
            'beneficiary' => $application?->full_name,
            'application_id' => $application?->id,
            'description' => 'Report workspace test payment.',
            'status' => $status,
            'created_by' => $admin->id,
        ]);
    }
}
