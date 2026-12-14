<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\BudgetSafeguardRequest;
use App\Models\BudgetTransaction;
use App\Models\Scholarship;
use App\Models\User;
use App\Notifications\StudentPortalNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBudgetWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_bulk_release_uses_linked_scholarship_amounts_and_blocks_unapproved_duplicate_and_over_budget_releases(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin, 'TAP', 15000);
        $approved = $this->makeApplication($admin, $scholarship, 'Approved Candidate', 'Approved');
        $overspend = $this->makeApplication($admin, $scholarship, 'Overspend Candidate', 'Approved');
        $incomplete = $this->makeApplication($admin, $scholarship, 'Incomplete Candidate', 'Incomplete Docs');
        $this->createTransaction($admin, 'allotment', 'TAP', 25000, 2027, 'FY-27-ALLOT');

        $this->get(route('admin.budget.milestone.create', [
            'program' => 'TAP',
            'fiscal_year' => 2027,
        ]))
            ->assertOk()
            ->assertSee('Approved Candidate')
            ->assertSee('Overspend Candidate')
            ->assertDontSee('Incomplete Candidate');

        $releaseData = [
            'program' => 'TAP',
            'fiscal_year' => 2027,
            'release_date' => today()->toDateString(),
            'application_ids' => [$approved->id],
            'authorization_confirmed' => '1',
        ];
        $this->post(route('admin.budget.milestone.release'), $releaseData)
            ->assertRedirect(route('admin.budget.index', ['fiscal_year' => 2027, 'program' => 'TAP']));

        $this->assertDatabaseHas('budget_transactions', [
            'application_id' => $approved->id,
            'type' => 'disbursement',
            'program' => 'TAP',
            'amount' => '15000.00',
            'fiscal_year' => 2027,
            'created_by' => $admin->id,
            'status' => 'committed',
        ]);
        $this->assertDatabaseMissing('budget_transactions', ['application_id' => $incomplete->id]);

        $this->post(route('admin.budget.milestone.release'), $releaseData)
            ->assertSessionHasErrors('application_ids');
        $this->post(route('admin.budget.milestone.release'), array_merge($releaseData, [
            'application_ids' => [$overspend->id],
        ]))->assertSessionHasErrors('application_ids');
        $this->assertSame(2, BudgetTransaction::count());
    }

    public function test_budget_workspace_filters_and_exports_real_ledger_data(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $this->createTransaction($admin, 'allotment', 'TAP', 10000, 2025, 'BT-WS-2025-ALLOC');
        $this->createTransaction($admin, 'disbursement', 'TAP', 2000, 2025, 'BT-WS-2025-PAID');
        $committed = $this->createTransaction($admin, 'disbursement', 'TAP', 1500, 2025, 'BT-WS-2025-COMMITTED');
        $committed->update(['status' => 'committed']);
        $this->createTransaction($admin, 'allotment', 'Skills', 7000, 2026, 'BT-WS-2026-OTHER');

        $this->get(route('admin.budget.index', ['fiscal_year' => 2025, 'program' => 'TAP']))
            ->assertOk()
            ->assertSee('₱10,000.00')
            ->assertSee('₱2,000.00')
            ->assertSee('BT-WS-2025-ALLOC')
            ->assertDontSee('BT-WS-2026-OTHER');

        $this->get(route('admin.budget.index', [
            'fiscal_year' => 2025,
            'program' => 'TAP',
            'status' => 'committed',
        ]))
            ->assertOk()
            ->assertSee('BT-WS-2025-COMMITTED')
            ->assertDontSee('BT-WS-2025-PAID')
            ->assertSee('View committed releases');

        $this->get(route('admin.budget.export', [
            'format' => 'csv',
            'fiscal_year' => 2025,
            'program' => 'TAP',
            'columns' => ['reference', 'amount'],
        ]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertStreamedContent("Reference,Amount\nBT-WS-2025-ALLOC,10000.00\nBT-WS-2025-PAID,2000.00\nBT-WS-2025-COMMITTED,1500.00\n");

        $this->get(route('admin.budget.export', [
            'format' => 'excel',
            'fiscal_year' => 2025,
            'program' => 'TAP',
            'columns' => ['reference'],
        ]))
            ->assertOk()
            ->assertSee('BT-WS-2025-ALLOC')
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');

        $this->get(route('admin.budget.post-audit-report', [
            'fiscal_year' => 2025,
            'program' => 'TAP',
            'include_program_metrics' => '1',
        ]))
            ->assertOk()
            ->assertSee('Post-audit budget report')
            ->assertSee('BT-WS-2025-ALLOC')
            ->assertDontSee('BT-WS-2026-OTHER');
    }

    public function test_allotment_support_document_and_reaudit_flag_create_a_persistent_audit_alert(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $this->get(route('admin.budget.allotment.create'))
            ->assertOk()
            ->assertSee('Record allotment update');
        $this->get(route('admin.budget.disbursement.create'))
            ->assertOk()
            ->assertSee('Commit one-off release');
        $this->post(route('admin.budget.allotment.store'), [
            'program' => 'TAP',
            'amount' => 20000,
            'fiscal_year' => 2027,
            'transaction_date' => today()->toDateString(),
            'description' => 'Allocation backed by the supplied order.',
            'supporting_document' => UploadedFile::fake()->create('allotment.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('admin.budget.index'));

        $transaction = BudgetTransaction::firstOrFail();
        $this->assertNotNull($transaction->supporting_document_path);
        Storage::disk('local')->assertExists($transaction->supporting_document_path);
        $this->get(route('admin.budget.show', $transaction))
            ->assertOk()
            ->assertSee('Download attached document');
        $this->get(route('admin.budget.document', $transaction))->assertOk();

        $this->post(route('admin.budget.re-audit', $transaction), [
            'audit_flag_note' => 'Confirm the source order before final review.',
        ])->assertRedirect(route('admin.budget.show', $transaction));

        $this->assertDatabaseHas('budget_transactions', [
            'id' => $transaction->id,
            'audit_flag_note' => 'Confirm the source order before final review.',
        ]);
        $this->getJson(route('admin.notifications.index'))
            ->assertOk()
            ->assertJsonPath('count', 2)
            ->assertJsonFragment(['title' => 'Transaction flagged for re-audit'])
            ->assertJsonFragment(['title' => 'Budget allotment recorded']);

        $this->postJson(route('admin.notifications.read-all'))
            ->assertOk();
        $this->assertDatabaseHas('admin_notification_reads', [
            'user_id' => $admin->id,
        ]);
        $this->getJson(route('admin.notifications.index'))
            ->assertOk()
            ->assertJsonPath('count', 0);
    }

    public function test_failed_disbursement_transaction_removes_uploaded_document(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin, 'TAP', 15000);
        $application = $this->makeApplication($admin, $scholarship, 'Unfunded Candidate', 'Approved');

        $this->post(route('admin.budget.milestone.store'), [
            'program' => 'TAP',
            'amount' => 15000,
            'fiscal_year' => 2027,
            'transaction_date' => today()->toDateString(),
            'beneficiary' => $application->full_name,
            'application_id' => $application->id,
            'description' => 'Release without an available allotment.',
            'supporting_document' => UploadedFile::fake()->create('release.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('amount');

        $this->assertSame([], Storage::disk('local')->allFiles('budget-documents'));
        $this->assertDatabaseMissing('budget_transactions', [
            'type' => 'disbursement',
            'application_id' => $application->id,
        ]);
    }

    public function test_budget_update_rolls_back_if_its_audit_record_fails(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $allotment = $this->createTransaction($admin, 'allotment', 'TAP', 10000, 2027, 'FY-27-AUDIT-ROLLBACK');
        DB::unprepared("CREATE TRIGGER fail_transaction_updated_audit BEFORE INSERT ON audit_logs WHEN NEW.action = 'transaction_updated' BEGIN SELECT RAISE(ABORT, 'Audit unavailable'); END");

        $this->put(route('admin.budget.update', $allotment), [
            'program' => 'TAP',
            'amount' => 12000,
            'fiscal_year' => 2027,
            'transaction_date' => $allotment->transaction_date->toDateString(),
            'description' => 'Updated allotment description.',
        ])->assertServerError();

        $this->assertSame('10000.00', $allotment->fresh()->amount);
    }

    public function test_future_release_cannot_be_completed_early_and_completion_is_audited(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $this->createTransaction($admin, 'allotment', 'TAP', 20000, 2027, 'FY-27-ALLOT');
        $release = $this->createTransaction($admin, 'disbursement', 'TAP', 5000, 2027, 'FY-27-RELEASE');
        $this->post(route('admin.budget.complete', $release), [
            'payment_confirmed' => '1',
        ])->assertSessionHasErrors('status');
        $this->assertSame('recorded', $release->fresh()->status);

        $release->update([
            'status' => 'committed',
            'transaction_date' => today()->addDays(2)->toDateString(),
        ]);

        $this->post(route('admin.budget.complete', $release), [
            'payment_confirmed' => '1',
        ])->assertSessionHasErrors('status');
        $this->assertSame('committed', $release->fresh()->status);

        $release->update(['transaction_date' => today()->toDateString()]);
        $this->get(route('admin.budget.show', $release))
            ->assertOk()
            ->assertSee('Confirm disbursement')
            ->assertSee('Make the payment outside BrgyAid first.')
            ->assertSee('Confirm payment and mark as disbursed');
        $this->post(route('admin.budget.complete', $release), [
            'payment_confirmed' => '1',
        ])->assertRedirect(route('admin.budget.show', $release));

        $this->assertSame('recorded', $release->fresh()->status);
        $this->assertDatabaseHas('audit_logs', [
            'module' => 'budget',
            'action' => 'release_completed',
        ]);
        $this->get(route('admin.budget.voucher', $release))
            ->assertOk()
            ->assertSee('Disbursement voucher')
            ->assertSee('This document records a BrgyAid budget transaction.');
    }

    public function test_budget_warning_uses_real_ledger_data_and_enforces_saved_program_cap(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin, 'Tertiary Assistance', 2000);
        $approved = $this->makeApplication($admin, $scholarship, 'Cap Candidate', 'Approved');
        $this->createTransaction($admin, 'allotment', 'Tertiary Assistance', 10000, 2027, 'FY-27-CAP-ALLOT');
        $this->createTransaction($admin, 'disbursement', 'Tertiary Assistance', 8500, 2027, 'FY-27-CAP-USED');

        $this->get(route('admin.budget.limit.limit', [
            'fiscal_year' => 2027,
            'program' => 'Tertiary Assistance',
        ]))
            ->assertOk()
            ->assertSee('85.0% obligated')
            ->assertSee('₱8,500.00')
            ->assertSee('Utilization evidence');

        $this->post(route('admin.budget.cap.store'), [
            'program' => 'Tertiary Assistance',
            'fiscal_year' => 2027,
            'cap_amount' => 9000,
            'reason' => 'Keep a reserve for remaining approved applicants.',
        ])->assertRedirect(route('admin.budget.limit.limit', [
            'program' => 'Tertiary Assistance',
            'fiscal_year' => 2027,
        ]));

        $this->assertDatabaseHas('budget_program_caps', [
            'barangay_id' => $admin->barangay_id,
            'program' => 'Tertiary Assistance',
            'fiscal_year' => 2027,
            'cap_amount' => '9000.00',
        ]);
        $this->get(route('admin.budget.index', [
            'fiscal_year' => 2027,
            'program' => 'Tertiary Assistance',
        ]))->assertOk()->assertSee('₱500.00')->assertSee('Available to commit');
        $this->post(route('admin.budget.milestone.release'), [
            'program' => 'Tertiary Assistance',
            'fiscal_year' => 2027,
            'release_date' => today()->toDateString(),
            'application_ids' => [$approved->id],
            'authorization_confirmed' => '1',
        ])->assertSessionHasErrors('application_ids');
        $this->assertSame(2, BudgetTransaction::count());
    }

    public function test_compliance_follow_up_uses_in_app_notifications_and_exception_requests(): void
    {
        Storage::fake('local');
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin, 'TAP', 15000);
        $application = $this->makeApplication($admin, $scholarship, 'Incomplete Candidate', 'Incomplete Docs');
        $application->update([
            'document_deficiency' => 'missing',
            'document_review_notes' => 'Residency evidence was not attached.',
        ]);
        $student = User::factory()->create(['barangay_id' => $admin->barangay_id]);
        $application->update(['user_id' => $student->id]);
        Notification::fake();

        $this->get(route('admin.budget.block.block'))
            ->assertOk()
            ->assertSee('Incomplete Candidate')
            ->assertSee('Residency evidence was not attached.')
            ->assertSee('Add in-app reminder');

        $this->post(route('admin.budget.compliance.reminder', $application))
            ->assertSessionHas('success', 'In-app compliance reminder added to the applicant’s notification inbox.');
        Notification::assertSentTo($student, StudentPortalNotification::class);
        $this->post(route('admin.budget.compliance.document', $application), [
            'document' => UploadedFile::fake()->create('residency.pdf', 100, 'application/pdf'),
            'notes' => 'Received at the barangay office.',
        ])->assertRedirect(route('admin.budget.block.block'));

        $application->refresh();
        $this->assertSame('Incomplete Docs', $application->status);
        $this->assertCount(1, $application->documents);
        Storage::disk('local')->assertExists($application->documents[0]);
        $this->assertStringContainsString('Received at the barangay office.', $application->document_review_notes);

        $this->post(route('admin.budget.safeguards.store'), [
            'request_type' => 'compliance_exception',
            'fiscal_year' => 2027,
            'program' => 'TAP',
            'application_id' => $application->id,
            'reason' => 'Request a documented admin review of the unresolved deficiency.',
        ])->assertRedirect(route('admin.budget.block.block', [
            'fiscal_year' => 2027,
            'program' => 'TAP',
        ]));

        $this->assertDatabaseHas('budget_safeguard_requests', [
            'application_id' => $application->id,
            'request_type' => 'compliance_exception',
            'status' => 'open',
        ]);
        $this->assertSame('Incomplete Docs', $application->fresh()->status);
    }

    public function test_scheduled_release_controls_require_payment_confirmation_and_respect_schedule_lock(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $scholarship = $this->createScholarship($admin, 'Tertiary Assistance', 15000);
        $application = $this->makeApplication($admin, $scholarship, 'Scheduled Candidate', 'Approved');
        $skillsScholarship = $this->createScholarship($admin, 'TVET Skills Grant', 10000);
        $skillsScholarship->update(['scholarship_type' => 'TVET Skills']);
        $skillsApplication = $this->makeApplication($admin, $skillsScholarship, 'Skills Candidate', 'Approved');
        $this->createTransaction($admin, 'allotment', 'Tertiary Assistance', 20000, 2027, 'FY-27-SCHED-ALLOT');
        $this->createTransaction($admin, 'allotment', 'TVET Skills Grant', 15000, 2027, 'FY-27-SKILLS-ALLOT');
        $release = $this->createTransaction($admin, 'disbursement', 'Tertiary Assistance', 15000, 2027, 'FY-27-SCHED-RELEASE');
        $release->update([
            'application_id' => $application->id,
            'beneficiary' => $application->full_name,
            'status' => 'committed',
            'transaction_date' => today()->addDays(3)->toDateString(),
        ]);
        $skillsRelease = $this->createTransaction($admin, 'disbursement', 'TVET Skills Grant', 10000, 2027, 'FY-27-SKILLS-RELEASE');
        $skillsRelease->update([
            'application_id' => $skillsApplication->id,
            'beneficiary' => $skillsApplication->full_name,
            'status' => 'committed',
            'transaction_date' => today()->addDays(4)->toDateString(),
        ]);

        $this->get(route('admin.budget.batch3.index', ['fiscal_year' => 2027]))
            ->assertOk()
            ->assertSee('Scheduled Candidate')
            ->assertDontSee('Skills Candidate')
            ->assertSee('Lock scheduled date')
            ->assertSee('Schedule for today');
        $this->get(route('admin.budget.skills.index', ['fiscal_year' => 2027]))
            ->assertOk()
            ->assertSee('Skills Candidate')
            ->assertDontSee('Scheduled Candidate');

        $this->post(route('admin.budget.schedule', $release), [
            'action' => 'bring_forward',
        ])->assertRedirect();
        $this->assertSame('committed', $release->fresh()->status);
        $this->assertSame(today()->toDateString(), $release->fresh()->transaction_date->toDateString());

        $this->post(route('admin.budget.schedule', $release), [
            'action' => 'lock',
        ])->assertRedirect();
        $this->assertNotNull($release->fresh()->schedule_locked_at);
        $this->post(route('admin.budget.schedule', $release), [
            'action' => 'postpone',
            'scheduled_date' => today()->addDays(5)->toDateString(),
        ])->assertSessionHasErrors('action');
        $this->delete(route('admin.budget.destroy', $release))->assertSessionHasErrors('transaction');
        $this->assertSame('committed', $release->fresh()->status);

        $this->post(route('admin.budget.complete', $release), [
            'payment_confirmed' => '1',
        ])->assertRedirect(route('admin.budget.show', $release));
        $this->assertSame('recorded', $release->fresh()->status);
    }

    public function test_reallocation_request_is_tracked_without_changing_the_ledger_and_can_be_closed_with_a_note(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);
        $this->createTransaction($admin, 'allotment', 'TAP', 10000, 2027, 'FY-27-TAP');
        $this->createTransaction($admin, 'allotment', 'Skills', 5000, 2027, 'FY-27-SKILLS');

        $this->post(route('admin.budget.safeguards.store'), [
            'request_type' => 'reallocation',
            'fiscal_year' => 2027,
            'program' => 'TAP',
            'related_program' => 'Skills',
            'amount' => 2000,
            'reason' => 'Request review of unused allocation.',
        ])->assertRedirect(route('admin.budget.limit.limit', [
            'fiscal_year' => 2027,
            'program' => 'TAP',
        ]));

        $request = BudgetSafeguardRequest::firstOrFail();
        $this->assertSame('open', $request->status);
        $this->assertSame(2, BudgetTransaction::count());

        $this->post(route('admin.budget.safeguards.resolve', $request), [
            'resolution_note' => 'Reviewed; external approval remains pending.',
        ])->assertRedirect();
        $this->assertSame('closed', $request->fresh()->status);
        $this->assertSame(2, BudgetTransaction::count());
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function createScholarship(User $admin, string $name, float $amount): Scholarship
    {
        return Scholarship::create([
            'barangay_id' => $admin->barangay_id,
            'name' => $name,
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => $amount,
            'status' => 'active',
        ]);
    }

    private function makeApplication(User $admin, Scholarship $scholarship, string $name, string $status): Application
    {
        return Application::create([
            'barangay_id' => $admin->barangay_id,
            'scholarship_id' => $scholarship->id,
            'full_name' => $name,
            'barangay' => $admin->barangay?->name ?? 'Assigned barangay',
            'contact_number' => '09171234567',
            'email' => strtolower(str_replace(' ', '.', $name)).'@example.test',
            'monthly_income' => 20000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Education',
            'gwa' => '1.50',
            'status' => $status,
        ]);
    }

    private function createTransaction(User $admin, string $type, string $program, float $amount, int $year, string $reference): BudgetTransaction
    {
        return BudgetTransaction::create([
            'barangay_id' => $admin->barangay_id,
            'reference' => $reference,
            'type' => $type,
            'program' => $program,
            'amount' => $amount,
            'fiscal_year' => $year,
            'transaction_date' => $year.'-01-10',
            'description' => 'Test ledger entry.',
            'created_by' => $admin->id,
        ]);
    }
}
