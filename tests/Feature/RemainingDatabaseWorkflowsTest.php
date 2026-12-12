<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Barangay;
use App\Models\Interview;
use App\Models\InterviewBooking;
use App\Models\Scholarship;
use App\Models\StaffAccessRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RemainingDatabaseWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_barangay_choices_include_the_full_city_directory(): void
    {
        $this->assertSame(54, Barangay::where('is_active', true)->count());

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Alang-alang')
            ->assertSee('San Pedro (Hanigad)')
            ->assertSee('Washington (Poblacion)');

        $this->get(route('staff.request.create'))
            ->assertOk()
            ->assertSee('Taft (Poblacion)')
            ->assertSee('Zaragoza');
    }

    public function test_staff_access_requires_a_proof_and_superadmin_approval_before_sign_in(): void
    {
        Storage::fake('local');

        $this->get(route('staff.request.create'))
            ->assertOk()
            ->assertSee('Request staff access');

        $this->post(route('staff.request.store'), [
            'name' => 'New Staff',
            'email' => 'staff@example.com',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ])->assertSessionHasErrors('proof');

        $this->post(route('staff.request.store'), [
            'name' => 'New Staff',
            'email' => 'staff@example.com',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'proof' => UploadedFile::fake()->create('staff-id.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('login'));

        $staff = User::where('email', 'staff@example.com')->firstOrFail();
        $accessRequest = StaffAccessRequest::where('user_id', $staff->id)->firstOrFail();

        $this->assertSame('admin', $staff->role);
        $this->assertNotNull($staff->barangay_id);
        $this->assertFalse($staff->is_active);
        $this->assertSame('pending', $accessRequest->status);

        $this->post(route('login'), [
            'email' => $staff->email,
            'password' => 'secure-password',
            'role' => 'admin',
        ])->assertSessionHasErrors('email');

        $superadmin = $this->userWithRole('superadmin');
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin)
            ->get(route('superadmin.staff-access-requests.proof', $accessRequest))
            ->assertForbidden();

        $this->actingAs($superadmin)
            ->get(route('superadmin.adminverification.verification'))
            ->assertOk()
            ->assertSee($staff->email)
            ->assertSee('View submitted proof');

        $this->get(route('superadmin.staff-access-requests.proof', $accessRequest))->assertOk();
        $this->patch(route('superadmin.users.status.toggle', $staff))
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('users', ['id' => $staff->id, 'is_active' => 0]);

        $this->patch(route('superadmin.staff-access-requests.approve', $accessRequest))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('staff_access_requests', [
            'id' => $accessRequest->id,
            'status' => 'approved',
            'reviewed_by' => $superadmin->id,
        ]);
        $this->assertDatabaseHas('users', ['id' => $staff->id, 'is_active' => 1]);
    }

    public function test_rejected_staff_request_remains_inactive_and_records_reason(): void
    {
        Storage::fake('local');
        $this->post(route('staff.request.store'), [
            'name' => 'Rejected Staff',
            'email' => 'rejected@example.com',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'proof' => UploadedFile::fake()->create('staff-id.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('login'));

        $accessRequest = StaffAccessRequest::firstOrFail();
        $superadmin = $this->userWithRole('superadmin');

        $this->actingAs($superadmin)
            ->patch(route('superadmin.staff-access-requests.reject', $accessRequest), [
                'rejection_reason' => 'The submitted proof could not be verified.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('staff_access_requests', [
            'id' => $accessRequest->id,
            'status' => 'rejected',
            'rejection_reason' => 'The submitted proof could not be verified.',
        ]);
        $this->assertDatabaseHas('users', ['id' => $accessRequest->user_id, 'is_active' => 0]);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $previousProof = $accessRequest->proof_path;
        $this->post(route('staff.request.store'), [
            'name' => 'Rejected Staff',
            'email' => 'rejected@example.com',
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
            'proof' => UploadedFile::fake()->create('updated-staff-id.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('staff_access_requests', [
            'id' => $accessRequest->id,
            'status' => 'pending',
            'reviewed_by' => null,
            'rejection_reason' => null,
        ]);
        $this->assertNotSame($previousProof, $accessRequest->fresh()->proof_path);
    }

    public function test_superadmin_can_create_and_update_barangay_profiles(): void
    {
        $superadmin = $this->userWithRole('superadmin');
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();

        $this->actingAs($superadmin)
            ->get(route('superadmin.settings.sys-set'))
            ->assertOk()
            ->assertSee('Barangay management')
            ->assertSee('San Juan')
            ->assertSee('Sabang');

        $this->post(route('superadmin.barangays.store'), [
            'name' => 'Barangay Example',
            'address' => 'Example City',
            'contact_email' => 'office@example.com',
            'contact_number' => '09171234567',
        ])->assertRedirect(route('superadmin.settings.sys-set'));

        $barangay = Barangay::where('name', 'Barangay Example')->firstOrFail();
        $this->put(route('superadmin.barangays.update', $sanJuan), [
            'name' => 'San Juan',
            'address' => 'San Juan Hall',
            'contact_email' => 'sanjuan@example.com',
            'contact_number' => '09170000000',
        ])->assertRedirect(route('superadmin.settings.sys-set'));

        $this->get(route('superadmin.settings.sys-set'))
            ->assertOk()
            ->assertSee('Barangay Example')
            ->assertSee('San Juan Hall')
            ->assertDontSee('Enforce 2FA')
            ->assertDontSee('Generate System Backup');
        $this->assertDatabaseHas('barangays', [
            'id' => $barangay->id,
            'name' => 'Barangay Example',
            'address' => 'Example City',
        ]);
    }

    public function test_superadmin_dashboard_uses_database_metrics_and_real_activity(): void
    {
        $superadmin = $this->userWithRole('superadmin');
        $this->userWithRole('admin');
        User::factory()->create();

        $this->actingAs($superadmin)
            ->get(route('superadmin.dashboard'))
            ->assertOk()
            ->assertSee('Accounts')
            ->assertSee('3')
            ->assertSee('Pending staff requests')
            ->assertDontSee('Mateo Dela Cruz')
            ->assertDontSee('1,248');
    }

    public function test_student_status_page_shows_only_the_authenticated_students_applications(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $scholarship = $this->createScholarship();
        $application = $this->makeApplicationRecord($student, $scholarship, 'Under Review');
        $this->makeApplicationRecord($otherStudent, $scholarship, 'Approved', 'Private Applicant');

        $this->actingAs($student)
            ->get(route('student.status.index'))
            ->assertOk()
            ->assertSee('Under Review')
            ->assertSee('#'.$application->id)
            ->assertDontSee('Private Applicant');
    }

    public function test_students_can_book_and_reschedule_available_interviews_without_exceeding_capacity(): void
    {
        $scholarship = $this->createScholarship();
        $firstStudent = User::factory()->create();
        $secondStudent = User::factory()->create();
        $firstApplication = $this->makeApplicationRecord($firstStudent, $scholarship, 'Shortlisted');
        $this->makeApplicationRecord($secondStudent, $scholarship, 'Verified');
        $slot = $this->createInterviewSlot(1);
        $nextSlot = $this->createInterviewSlot(1, '2027-03-11 09:00:00');

        $this->actingAs($firstStudent)
            ->get(route('student.applications.editsched'))
            ->assertOk()
            ->assertSee('Available interview times')
            ->assertSee('Confirm your interview')
            ->assertSee('Confirm booking')
            ->assertSee('data-interview-id="'.$slot->id.'"', false);

        $this->post(route('student.interviews.book'), ['interview_id' => $slot->id])
            ->assertRedirect(route('student.applications.editsched'))
            ->assertSessionHas('interviewBookingSuccess', true)
            ->assertSessionHas('interviewBookingAction', 'booked');
        $this->assertDatabaseHas('interview_bookings', [
            'application_id' => $firstApplication->id,
            'interview_id' => $slot->id,
        ]);
        $this->get(route('student.applications.editsched'))
            ->assertOk()
            ->assertSee('Interview Scheduled!')
            ->assertSee('Interview details')
            ->assertSee('An update has been added to your BrgyAid notification bell.')
            ->assertSee('Confirm your reschedule')
            ->assertSee('Current booking')
            ->assertSee('Confirm reschedule');

        $this->actingAs($secondStudent)
            ->post(route('student.interviews.book'), ['interview_id' => $slot->id])
            ->assertSessionHasErrors('interview_id');

        $this->actingAs($firstStudent)
            ->post(route('student.interviews.book'), ['interview_id' => $nextSlot->id])
            ->assertRedirect(route('student.applications.editsched'))
            ->assertSessionHas('interviewBookingAction', 'rescheduled');
        $this->get(route('student.applications.editsched'))
            ->assertOk()
            ->assertSee('Interview Rescheduled!')
            ->assertSee($nextSlot->starts_at->format('l, F j, Y'));

        $this->assertSame(1, InterviewBooking::where('application_id', $firstApplication->id)->count());
        $this->assertDatabaseHas('interview_bookings', [
            'application_id' => $firstApplication->id,
            'interview_id' => $nextSlot->id,
        ]);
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

    private function createScholarship(): Scholarship
    {
        return Scholarship::create([
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'name' => 'Test Scholarship',
            'scholarship_type' => 'Educational Assistance',
            'amount' => 10000,
            'status' => 'active',
        ]);
    }

    private function makeApplicationRecord(User $user, Scholarship $scholarship, string $status, string $name = 'Test Applicant'): Application
    {
        return Application::create([
            'barangay_id' => $user->barangay_id,
            'user_id' => $user->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => $name,
            'barangay' => 'Example Barangay',
            'contact_number' => '09171234567',
            'email' => $user->email,
            'monthly_income' => 20000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example School',
            'course' => 'Example Course',
            'gwa' => '1.75',
            'documents' => [],
            'status' => $status,
        ]);
    }

    private function createInterviewSlot(int $capacity, string $startsAt = '2027-03-10 09:00:00'): Interview
    {
        return Interview::create([
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'starts_at' => $startsAt,
            'ends_at' => date('Y-m-d H:i:s', strtotime($startsAt.' +30 minutes')),
            'venue' => 'Test Interview Room',
            'capacity' => $capacity,
            'status' => 'scheduled',
        ]);
    }
}
