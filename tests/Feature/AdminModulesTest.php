<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Barangay;
use App\Models\BudgetTransaction;
use App\Models\Interview;
use App\Models\InterviewBooking;
use App\Models\InterviewEvaluation;
use App\Models\Scholarship;
use App\Models\User;
use App\Notifications\StudentPortalNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_budget_entries_are_persisted_and_disbursements_cannot_exceed_allotments(): void
    {
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);

        $this->post(route('admin.budget.allotment.store'), $this->budgetData([
            'amount' => 1000,
            'description' => 'Approved fiscal-year allotment.',
        ]))->assertRedirect(route('admin.budget.index'));

        $this->post(route('admin.budget.milestone.store'), $this->budgetData([
            'amount' => 1000.01,
            'description' => 'Over-budget disbursement.',
        ]))->assertSessionHasErrors('amount');

        $this->post(route('admin.budget.milestone.store'), $this->budgetData([
            'amount' => 250,
            'description' => 'Scholar payment.',
            'transaction_date' => today()->toDateString(),
        ]))->assertRedirect(route('admin.budget.index'));

        $this->assertDatabaseCount('budget_transactions', 2);
        $this->assertDatabaseHas('budget_transactions', [
            'type' => 'disbursement',
            'amount' => '250.00',
            'program' => 'TAP',
            'status' => 'committed',
        ]);
        $release = BudgetTransaction::where('type', 'disbursement')->firstOrFail();
        $this->post(route('admin.budget.complete', $release), [
            'payment_confirmed' => '1',
        ])->assertRedirect(route('admin.budget.show', $release));
        $this->assertDatabaseHas('audit_logs', [
            'module' => 'budget',
            'action' => 'created',
        ]);

        $this->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('₱250.00')
            ->assertSee('₱1,000.00');
        $this->get(route('admin.reports.total'))->assertOk()->assertSee('₱250.00');
        $this->get(route('admin.budget.index'))->assertOk()->assertSee('BT-');
        $transaction = BudgetTransaction::firstOrFail();
        $this->get(route('admin.budget.edit', $transaction))->assertOk()->assertSee('Edit allotment');
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total applicants')
            ->assertSee('Document verification queue')
            ->assertSee('San Juan')
            ->assertSee('Open reports')
            ->assertSee('Qualified candidates');
    }

    public function test_admin_reads_and_route_binding_are_limited_to_the_assigned_barangay(): void
    {
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $sabang = Barangay::where('name', 'Sabang')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $student = User::factory()->create(['barangay_id' => $sabang->id]);

        $ownScholarship = Scholarship::create([
            'barangay_id' => $sanJuan->id,
            'name' => 'San Juan Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
        $otherScholarship = Scholarship::create([
            'barangay_id' => $sabang->id,
            'name' => 'Sabang Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
        $otherBudget = BudgetTransaction::create([
            'barangay_id' => $sabang->id,
            'reference' => 'BT-SABANG-001',
            'type' => 'allotment',
            'program' => 'Sabang Program',
            'amount' => 5000,
            'fiscal_year' => 2027,
            'transaction_date' => '2027-01-10',
            'description' => 'Sabang-only budget.',
        ]);
        $otherAnnouncement = Announcement::create([
            'barangay_id' => $sabang->id,
            'title' => 'Sabang-only announcement',
            'category' => 'general',
            'body' => 'Private barangay update.',
            'is_published' => false,
        ]);
        $otherApplication = Application::create([
            'barangay_id' => $sabang->id,
            'user_id' => $student->id,
            'scholarship_id' => $otherScholarship->id,
            'full_name' => 'Sabang Applicant',
            'barangay' => 'Sabang',
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 20000,
            'scholarship_type' => 'Tertiary Assistance',
            'school' => 'Example University',
            'course' => 'Education',
            'gwa' => '1.75',
            'status' => 'Pending Review',
        ]);
        $otherInterview = Interview::create([
            'barangay_id' => $sabang->id,
            'application_id' => $otherApplication->id,
            'starts_at' => '2027-03-10 09:00:00',
            'ends_at' => '2027-03-10 09:30:00',
            'venue' => 'Sabang Interview Room',
            'capacity' => 1,
            'status' => 'scheduled',
        ]);
        Application::create([
            'barangay_id' => $sanJuan->id,
            'scholarship_id' => $ownScholarship->id,
            'full_name' => 'San Juan Qualified Applicant',
            'barangay' => 'San Juan',
            'contact_number' => '09170000000',
            'email' => 'qualified@example.com',
            'monthly_income' => 18000,
            'scholarship_type' => 'Tertiary Assistance',
            'school' => 'San Juan University',
            'course' => 'Education',
            'gwa' => '1.50',
            'status' => 'Verified',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.scholarships.index'))
            ->assertOk()
            ->assertSee('San Juan Scholarship')
            ->assertDontSee('Sabang Scholarship');
        $this->get(route('admin.budget.index'))->assertOk()->assertDontSee('Sabang Program');
        $this->get(route('admin.announcements.index'))->assertOk()->assertDontSee('Sabang-only announcement');
        $this->get(route('admin.applications.index'))->assertOk()->assertDontSee('Sabang Applicant');
        $this->get(route('admin.interviews.index', ['date' => '2027-03-10']))
            ->assertOk()
            ->assertDontSee('Sabang Applicant')
            ->assertDontSee('Sabang Interview Room');
        $this->get(route('admin.interviews.edit', $otherInterview))->assertNotFound();
        $this->get(route('admin.scholarships.show', $otherScholarship))->assertNotFound();
        $this->get(route('admin.budget.edit', $otherBudget))->assertNotFound();
        $this->get(route('admin.announcements.edit', $otherAnnouncement))->assertNotFound();
        $this->get(route('admin.applications.show', $otherApplication))->assertNotFound();

        $this->assertDatabaseHas('scholarships', [
            'id' => $ownScholarship->id,
            'barangay_id' => $sanJuan->id,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('San Juan')
            ->assertSee('Document verification queue')
            ->assertSee('San Juan Qualified Applicant')
            ->assertDontSee('Sabang Applicant');
    }

    public function test_students_only_see_published_announcements(): void
    {
        $admin = $this->userWithRole('admin');
        $student = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Draft update',
            'category' => 'general',
            'body' => 'Not visible yet.',
        ])->assertRedirect(route('admin.announcements.index'));
        $this->get(route('admin.announcements.index'))->assertOk()->assertSee('Draft update');
        $this->get(route('admin.announcements.create'))->assertOk()->assertSee('Create announcement');

        $this->actingAs($student)
            ->get(route('student.announcements'))
            ->assertOk()
            ->assertDontSee('Draft update');

        $announcement = Announcement::firstOrFail();
        $this->actingAs($admin)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Published update',
            'category' => 'deadline',
            'body' => 'Submission closes Friday.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.announcements.index'));

        $this->actingAs($student)
            ->get(route('student.announcements'))
            ->assertSee('Published update')
            ->assertSee('Submission closes Friday.')
            ->assertDontSee('Draft update');
    }

    public function test_admin_can_schedule_and_manage_interviews_with_valid_time_ranges(): void
    {
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        $interviewData = [
            'starts_at' => '2027-03-10T09:00',
            'ends_at' => '2027-03-10T08:30',
            'venue' => 'Panel Room A',
            'status' => 'scheduled',
        ];

        $this->post(route('admin.interviews.store'), $interviewData)
            ->assertSessionHasErrors('ends_at');
        $this->get(route('admin.interviews.create'))
            ->assertOk()
            ->assertSee('Create interview slot')
            ->assertSee('Booking capacity')
            ->assertSee('name="capacity"', false)
            ->assertSee('name="notes"', false);

        $interviewData['ends_at'] = '2027-03-10T09:30';
        $this->post(route('admin.interviews.store'), $interviewData)
            ->assertRedirect(route('admin.interviews.index'));

        $interview = Interview::firstOrFail();
        $this->assertSame(1, $interview->capacity);
        $this->get(route('admin.interviews.index', ['date' => '2027-03-10']))->assertOk()->assertSee('Panel Room A');
        $this->post(route('admin.interviews.store'), [
            ...$interviewData,
            'starts_at' => '2027-03-10T09:15',
            'ends_at' => '2027-03-10T10:00',
        ])->assertSessionHasErrors('venue');
        $this->put(route('admin.interviews.update', $interview), [
            ...$interviewData,
            'venue' => 'Panel Room B',
            'status' => 'completed',
        ])->assertRedirect(route('admin.interviews.index'));

        $this->assertDatabaseHas('interviews', [
            'id' => $interview->id,
            'venue' => 'Panel Room B',
            'status' => 'completed',
        ]);
    }

    public function test_admin_can_assign_an_interview_and_notify_the_applicant(): void
    {
        Notification::fake();
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        $application = $this->interviewApplication('Admin Scheduled Applicant');
        $startsAt = now()->addDays(2)->setTime(9, 0);

        $this->post(route('admin.interviews.store'), [
            'application_id' => $application->id,
            'starts_at' => $startsAt->format('Y-m-d\TH:i'),
            'ends_at' => $startsAt->copy()->addMinutes(30)->format('Y-m-d\TH:i'),
            'venue' => 'Panel Room A',
            'status' => 'scheduled',
        ])->assertRedirect(route('admin.interviews.index'));

        $interview = Interview::where('application_id', $application->id)->firstOrFail();
        $this->assertDatabaseHas('interviews', [
            'id' => $interview->id,
            'application_id' => $application->id,
        ]);
        Notification::assertSentTo($application->user, StudentPortalNotification::class);
    }

    public function test_interview_queue_shows_real_shared_slot_bookings_and_saves_evaluation_and_no_show(): void
    {
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        $application = $this->interviewApplication('Queued Applicant');
        $otherApplication = $this->interviewApplication('Other Applicant');
        $startsAt = now()->addDays(2)->setTime(9, 0);
        $interview = $this->interviewSlot($startsAt, ['capacity' => 2]);
        InterviewBooking::create([
            'interview_id' => $interview->id,
            'application_id' => $application->id,
        ]);
        InterviewBooking::create([
            'interview_id' => $interview->id,
            'application_id' => $otherApplication->id,
        ]);
        $this->get(route('admin.interviews.index', [
            'date' => $startsAt->toDateString(),
            'search' => 'Queued Applicant',
            'status' => 'scheduled',
            'room' => 'Panel Room A',
        ]))
            ->assertOk()
            ->assertSee('Queued Applicant')
            ->assertDontSee('Other Applicant')
            ->assertSee('Panel Room A')
            ->assertSee('Interview evaluation')
            ->assertSee('Reschedule applicant');
        $this->get(route('admin.interviews.index', [
            'date' => $startsAt->toDateString(),
            'search' => (string) $interview->id,
        ]))
            ->assertOk()
            ->assertSee('Queued Applicant')
            ->assertSee('Other Applicant');

        $this->post(route('admin.interviews.evaluation', [$interview, $application]), [
            'action' => 'evaluate',
            'date' => $startsAt->toDateString(),
            'score' => '94.8',
            'outcome' => 'recommended',
            'notes' => 'Strong interview responses.',
        ])->assertRedirect();
        $this->assertDatabaseHas('interview_evaluations', [
            'interview_id' => $interview->id,
            'application_id' => $application->id,
            'score' => '94.80',
            'outcome' => 'recommended',
            'attendance_status' => 'attended',
            'notes' => 'Strong interview responses.',
            'evaluated_by' => $admin->id,
        ]);

        Notification::fake();
        $this->post(route('admin.interviews.evaluation', [$interview, $application]), [
            'action' => 'no_show',
            'date' => $startsAt->toDateString(),
        ])->assertRedirect();
        $this->assertDatabaseHas('interview_evaluations', [
            'interview_id' => $interview->id,
            'application_id' => $application->id,
            'score' => null,
            'outcome' => null,
            'attendance_status' => 'no_show',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => 'interviews',
            'action' => 'no_show',
        ]);
        Notification::assertSentTo($application->user, StudentPortalNotification::class);
        $evaluation = InterviewEvaluation::where('interview_id', $interview->id)
            ->where('application_id', $application->id)
            ->firstOrFail();
        $this->get(route('admin.interviews.index', [
            'date' => $startsAt->toDateString(),
            'interview_id' => $interview->id,
            'application_id' => $application->id,
        ]))
            ->assertOk()
            ->assertSee('Applicant marked as no-show')
            ->assertSee('A follow-up notice was added to the student’s BrgyAid notification inbox.')
            ->assertSee('Done');
    }

    public function test_no_show_notice_does_not_depend_on_an_email_address(): void
    {
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        $application = $this->interviewApplication('Applicant Without Email');
        $application->update(['email' => null]);
        $startsAt = now()->addDays(2)->setTime(11, 0);
        $interview = $this->interviewSlot($startsAt);
        InterviewBooking::create([
            'interview_id' => $interview->id,
            'application_id' => $application->id,
        ]);
        Notification::fake();

        $this->post(route('admin.interviews.evaluation', [$interview, $application]), [
            'action' => 'no_show',
            'date' => $startsAt->toDateString(),
        ])->assertRedirect();

        Notification::assertSentTo($application->user, StudentPortalNotification::class);
        $this->assertDatabaseHas('interview_evaluations', [
            'interview_id' => $interview->id,
            'application_id' => $application->id,
            'attendance_status' => 'no_show',
        ]);
        $this->get(route('admin.interviews.index', [
            'date' => $startsAt->toDateString(),
            'interview_id' => $interview->id,
            'application_id' => $application->id,
        ]))
            ->assertOk()
            ->assertSee('A follow-up notice was added to the student’s BrgyAid notification inbox.');
    }

    public function test_admin_can_reschedule_a_booking_into_an_available_slot_without_exceeding_capacity(): void
    {
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        $firstApplicant = $this->interviewApplication('First Applicant');
        $secondApplicant = $this->interviewApplication('Second Applicant');
        $startsAt = now()->addDays(3)->setTime(10, 0);
        $currentSlot = $this->interviewSlot($startsAt, ['venue' => 'Room A']);
        $secondCurrentSlot = $this->interviewSlot($startsAt->copy()->addHour(), ['venue' => 'Room B']);
        $targetSlot = $this->interviewSlot($startsAt->copy()->addDay(), [
            'venue' => 'Room C',
            'capacity' => 1,
        ]);
        $firstBooking = InterviewBooking::create([
            'interview_id' => $currentSlot->id,
            'application_id' => $firstApplicant->id,
        ]);
        InterviewBooking::create([
            'interview_id' => $secondCurrentSlot->id,
            'application_id' => $secondApplicant->id,
        ]);
        Notification::fake();
        $this->post(route('admin.interviews.reschedule', [$currentSlot, $firstApplicant]), [
            'new_interview_id' => $targetSlot->id,
        ])->assertRedirect(route('admin.interviews.index', [
            'date' => $targetSlot->starts_at->toDateString(),
            'interview_id' => $targetSlot->id,
            'application_id' => $firstApplicant->id,
        ]));
        $firstBooking->refresh();
        $this->assertSame($targetSlot->id, $firstBooking->interview_id);
        $this->assertNotNull($firstBooking->rescheduled_at);
        Notification::assertSentTo($firstApplicant->user, StudentPortalNotification::class);
        $this->get(route('admin.interviews.index', [
            'date' => $targetSlot->starts_at->toDateString(),
            'interview_id' => $targetSlot->id,
            'application_id' => $firstApplicant->id,
        ]))
            ->assertOk()
            ->assertSee('Interview successfully rescheduled!')
            ->assertSee('A schedule update was added to the student’s BrgyAid notification inbox.')
            ->assertSee('View schedule');

        $this->post(route('admin.interviews.reschedule', [$secondCurrentSlot, $secondApplicant]), [
            'new_interview_id' => $targetSlot->id,
        ])->assertSessionHasErrors('new_interview_id');
        $this->assertDatabaseHas('interview_bookings', [
            'interview_id' => $secondCurrentSlot->id,
            'application_id' => $secondApplicant->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => 'interviews',
            'action' => 'rescheduled',
        ]);
    }

    public function test_superadmin_can_change_roles_and_deactivate_accounts_safely(): void
    {
        $superadmin = $this->userWithRole('superadmin');
        $student = User::factory()->create();
        $this->actingAs($superadmin);
        $this->get(route('superadmin.user.user'))
            ->assertOk()
            ->assertSee('Account management')
            ->assertSee('System Audit Logs');

        $this->patch(route('superadmin.users.role.update', $student), ['role' => 'admin'])
            ->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $student->id, 'role' => 'admin']);

        $this->patch(route('superadmin.users.status.toggle', $student))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $student->id, 'is_active' => 0]);

        $student->refresh();
        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_superadmin_must_assign_a_barangay_before_granting_admin_role(): void
    {
        $superadmin = $this->userWithRole('superadmin');
        $unassigned = User::factory()->create(['barangay_id' => null]);
        $this->actingAs($superadmin);

        $this->patch(route('superadmin.users.role.update', $unassigned), ['role' => 'admin'])
            ->assertSessionHasErrors('barangay_id');

        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $this->patch(route('superadmin.users.role.update', $unassigned), [
            'role' => 'admin',
            'barangay_id' => $sanJuan->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $unassigned->id,
            'role' => 'admin',
            'barangay_id' => $sanJuan->id,
        ]);
    }

    public function test_superadmin_can_create_an_active_admin_account_with_a_barangay(): void
    {
        $superadmin = $this->userWithRole('superadmin');
        $barangay = Barangay::where('name', 'San Juan')->firstOrFail();

        $this->actingAs($superadmin)
            ->get(route('superadmin.user.user'))
            ->assertOk()
            ->assertSee(route('superadmin.users.create'));

        $this->get(route('superadmin.users.create'))
            ->assertOk()
            ->assertSee('Create Admin account');

        $this->post(route('superadmin.users.store'), [
            'name' => 'New Admin',
            'email' => 'new-admin@example.com',
            'barangay_id' => $barangay->id,
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
            'role' => 'superadmin',
        ])->assertRedirect(route('superadmin.user.user'))
            ->assertSessionHas('success', 'Admin account created.');

        $admin = User::where('email', 'new-admin@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertSame($barangay->id, $admin->barangay_id);
        $this->assertTrue(Hash::check('strong-password', $admin->password));
        $this->assertDatabaseHas('audit_logs', [
            'module' => 'users',
            'action' => 'created',
            'description' => 'User account New Admin (#'.$admin->id.') created.',
        ]);
    }

    public function test_admin_account_creation_rejects_duplicate_emails_and_invalid_data(): void
    {
        $superadmin = $this->userWithRole('superadmin');
        $existing = User::factory()->create();
        $barangay = Barangay::where('name', 'San Juan')->firstOrFail();

        $this->actingAs($superadmin)
            ->post(route('superadmin.users.store'), [
                'name' => 'Duplicate Admin',
                'email' => $existing->email,
                'barangay_id' => $barangay->id,
                'password' => 'strong-password',
                'password_confirmation' => 'strong-password',
            ])->assertSessionHasErrors('email');

        $this->post(route('superadmin.users.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'barangay_id' => 999999,
            'password' => 'short',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'barangay_id', 'password']);

        $this->assertDatabaseMissing('users', ['email' => 'not-an-email']);
    }

    public function test_only_superadmins_can_create_admin_accounts(): void
    {
        $this->post(route('superadmin.users.store'), [
            'name' => 'Guest Admin',
            'email' => 'guest-admin@example.com',
        ])->assertRedirect(route('login'));
        $this->assertDatabaseMissing('users', ['email' => 'guest-admin@example.com']);

        $student = User::factory()->create();
        $this->actingAs($student)
            ->post(route('superadmin.users.store'), [
                'name' => 'Student Admin',
                'email' => 'student-admin@example.com',
            ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'student-admin@example.com']);

        $admin = $this->userWithRole('admin');
        $this->actingAs($admin)
            ->post(route('superadmin.users.store'), [
                'name' => 'Admin-created Admin',
                'email' => 'admin-created-admin@example.com',
            ])->assertForbidden();
        $this->assertDatabaseMissing('users', ['email' => 'admin-created-admin@example.com']);
    }

    public function test_the_last_active_superadmin_cannot_be_demoted_deactivated_or_deleted(): void
    {
        $superadmin = $this->userWithRole('superadmin');
        $this->actingAs($superadmin);

        $this->patch(route('superadmin.users.role.update', $superadmin), ['role' => 'admin'])
            ->assertSessionHasErrors('role');
        $this->patch(route('superadmin.users.status.toggle', $superadmin))
            ->assertSessionHasErrors('status');
        $this->delete(route('superadmin.users.destroy', $superadmin))
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', [
            'id' => $superadmin->id,
            'role' => 'superadmin',
            'is_active' => 1,
        ]);
    }

    public function test_audit_history_page_displays_persisted_events(): void
    {
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        AuditLog::record('updated', 'budget', 'Budget record updated.');

        $this->actingAs($admin)
            ->get(route('admin.audit.index'))
            ->assertOk()
            ->assertSee('updated')
            ->assertSee('Budget');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'updated',
            'module' => 'budget',
            'description' => 'Budget record updated.',
        ]);
    }

    public function test_superadmin_search_finds_system_sections_accounts_and_audit_activity(): void
    {
        $superadmin = $this->userWithRole('superadmin');
        $account = User::factory()->create([
            'name' => 'Rivas Admin',
            'email' => 'rivas@example.com',
        ]);
        AuditLog::record('updated', 'budget', 'Budget allotment updated.');

        $this->actingAs($superadmin)
            ->get(route('superadmin.search', ['q' => 'audit']))
            ->assertOk()
            ->assertSee('System Audit Logs')
            ->assertSee('User Management');

        $this->get(route('superadmin.search', ['q' => 'rivas@example.com']))
            ->assertOk()
            ->assertSee($account->name);

        $this->get(route('superadmin.search', ['q' => 'budget']))
            ->assertOk()
            ->assertSee('Budget allotment updated.');

        $this->get(route('superadmin.systemaudit.system'))
            ->assertOk()
            ->assertSee('System Audit Logs')
            ->assertSee('Budget allotment updated.');
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill([
            'role' => $role,
            'barangay_id' => $role === 'superadmin' ? null : $user->barangay_id,
        ])->save();

        return $user;
    }

    private function budgetData(array $overrides = []): array
    {
        return array_merge([
            'program' => 'TAP',
            'amount' => 1000,
            'fiscal_year' => 2027,
            'transaction_date' => '2027-01-10',
            'description' => 'Budget transaction.',
        ], $overrides);
    }

    private function interviewApplication(string $name): Application
    {
        $admin = auth()->user();

        return Application::create([
            'barangay_id' => $admin->barangay_id,
            'user_id' => User::factory()->create(['barangay_id' => $admin->barangay_id])->id,
            'full_name' => $name,
            'barangay' => 'San Juan',
            'contact_number' => '09171234567',
            'email' => strtolower(str_replace(' ', '.', $name)).'@example.com',
            'monthly_income' => 18000,
            'scholarship_type' => 'Tertiary Assistance',
            'school' => 'Example University',
            'course' => 'Education',
            'gwa' => '1.50',
            'status' => 'Verified',
        ]);
    }

    private function interviewSlot($startsAt, array $overrides = []): Interview
    {
        $admin = auth()->user();

        return Interview::create(array_merge([
            'barangay_id' => $admin->barangay_id,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addMinutes(30),
            'venue' => 'Panel Room A',
            'capacity' => 5,
            'status' => 'scheduled',
            'created_by' => $admin->id,
        ], $overrides));
    }
}
