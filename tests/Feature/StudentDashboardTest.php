<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Barangay;
use App\Models\Interview;
use App\Models\Scholarship;
use App\Models\User;
use App\Notifications\StudentPortalNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_prompts_student_to_apply_when_they_have_no_applications(): void
    {
        $student = User::factory()->create();
        $this->createScholarship();

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('No application submitted yet')
            ->assertSee(route('student.applications.create'))
            ->assertDontSee('SL-2024-8902')
            ->assertDontSee('Submitted Attachments');
    }

    public function test_submitting_an_application_makes_it_appear_on_the_dashboard(): void
    {
        $student = User::factory()->create();
        $scholarship = $this->createScholarship();

        $this->actingAs($student)
            ->post(route('student.applications.store'), [
                'full_name' => 'Current Student',
                'barangay_id' => $student->barangay_id,
                'barangay' => 'Barangay Taft',
                'contact_number' => '09171234567',
                'email' => $student->email,
                'monthly_income' => 25000,
                'scholarship_id' => $scholarship->id,
                'school' => 'Example University',
                'course' => 'Computer Science',
                'academic_year' => '2026-2027',
                'gwa' => '1.75',
                'gwa_scale' => 'point_lower_better',
            ])
            ->assertRedirect(route('student.applications.index'));

        $application = Application::where('user_id', $student->id)->firstOrFail();

        $this->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee($scholarship->name)
            ->assertSee('Document Review')
            ->assertSee('Application #'.$application->id);
    }

    public function test_unassigned_student_can_choose_a_barangay_and_load_only_its_active_scholarships(): void
    {
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $sabang = Barangay::where('name', 'Sabang')->firstOrFail();
        $student = User::factory()->create(['barangay_id' => null]);
        $sanJuanScholarship = $this->createScholarshipFor($sanJuan, 'San Juan Grant');
        $sabangScholarship = $this->createScholarshipFor($sabang, 'Sabang Grant');

        $this->actingAs($student)
            ->get(route('student.applications.create'))
            ->assertOk()
            ->assertSee('Select your barangay')
            ->assertSee('Alang-alang')
            ->assertSee('Sabang');

        $this->getJson(route('student.scholarships.available', ['barangay_id' => $sanJuan->id]))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'San Juan Grant')
            ->assertJsonMissing(['name' => 'Sabang Grant']);

        $this->post(route('student.applications.store'), [
            'barangay_id' => $sanJuan->id,
            'full_name' => 'New San Juan Applicant',
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 25000,
            'scholarship_id' => $sanJuanScholarship->id,
            'school' => 'Example University',
            'course' => 'Computer Science',
            'academic_year' => '2026-2027',
            'gwa' => '1.75',
            'gwa_scale' => 'point_lower_better',
        ])->assertRedirect(route('student.applications.index'));

        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'barangay_id' => $sanJuan->id,
        ]);
        $this->assertDatabaseHas('applications', [
            'user_id' => $student->id,
            'barangay_id' => $sanJuan->id,
            'barangay' => 'San Juan',
            'scholarship_id' => $sanJuanScholarship->id,
        ]);

        $this->getJson(route('student.scholarships.available', ['barangay_id' => $sabang->id]))
            ->assertForbidden();

        $this->post(route('student.applications.store'), [
            'barangay_id' => $sabang->id,
            'full_name' => 'Wrong Barangay Applicant',
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 25000,
            'scholarship_id' => $sabangScholarship->id,
            'school' => 'Example University',
            'course' => 'Computer Science',
            'academic_year' => '2026-2027',
            'gwa' => '1.75',
            'gwa_scale' => 'point_lower_better',
        ])->assertSessionHasErrors('barangay_id');
    }

    public function test_dashboard_shows_the_students_latest_application_and_real_documents_only(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $scholarship = $this->createScholarship();
        Storage::fake('local');
        Storage::disk('local')->put('application_documents/transcript-random.pdf', 'PDF content');

        $application = Application::create([
            'barangay_id' => $student->barangay_id,
            'user_id' => $student->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => 'Current Student',
            'barangay' => 'Barangay Taft',
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 25000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Computer Science',
            'gwa' => '1.75',
            'documents' => ['application_documents/transcript-random.pdf'],
            'status' => 'Under Review',
        ]);

        Application::create([
            'barangay_id' => $otherStudent->barangay_id,
            'user_id' => $otherStudent->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => 'Private Other Student',
            'barangay' => 'Barangay Taft',
            'contact_number' => '09170000000',
            'email' => $otherStudent->email,
            'monthly_income' => 20000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Other University',
            'course' => 'Mathematics',
            'gwa' => '2.00',
            'documents' => [],
            'status' => 'Approved',
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee($scholarship->name)
            ->assertSee('Under Review')
            ->assertSee('Application #'.$application->id)
            ->assertSee('Interview calendar is not available yet')
            ->assertSee('Verified or Shortlisted')
            ->assertSee('Document 1')
            ->assertSee(route('student.applications.documents.download', [$application, 0]))
            ->assertDontSee('Private Other Student')
            ->assertDontSee('3 of 4 Verified');
    }

    public function test_dashboard_shows_interview_actions_and_real_booking_details(): void
    {
        Notification::fake();
        $student = User::factory()->create();
        $scholarship = $this->createScholarship();
        $application = Application::create([
            'barangay_id' => $student->barangay_id,
            'user_id' => $student->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => 'Current Student',
            'barangay' => 'Barangay Taft',
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 25000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Computer Science',
            'gwa' => '1.75',
            'status' => 'Verified',
        ]);

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Interview scheduling')
            ->assertSee(route('student.applications.editsched'));

        $startsAt = now()->addDays(3)->setTime(10, 30);
        $interview = Interview::create([
            'barangay_id' => $student->barangay_id,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHour(),
            'venue' => 'Barangay Hall Interview Room',
            'capacity' => 2,
            'status' => 'scheduled',
        ]);
        $nextSlotStartsAt = now()->addDays(4)->setTime(14, 0);
        $nextSlot = Interview::create([
            'barangay_id' => $student->barangay_id,
            'starts_at' => $nextSlotStartsAt,
            'ends_at' => $nextSlotStartsAt->copy()->addHour(),
            'venue' => 'Community Center',
            'capacity' => 2,
            'status' => 'scheduled',
        ]);

        $this->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Select date & time')
            ->assertSee('data-calendar-next', false)
            ->assertSee('data-interview-option', false)
            ->assertSee('data-date-key="'.$startsAt->format('Y-m-d').'"', false)
            ->assertSee('Barangay Hall Interview Room')
            ->assertSee('Confirm booking');

        $this->post(route('student.interviews.book'), [
            'interview_id' => $interview->id,
            'return_to' => 'dashboard',
        ])->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('interviewBookingSuccess', true);

        $this->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Interview Scheduled!')
            ->assertSee('An update has been added to your BrgyAid notification bell.')
            ->assertSee('Interview scheduled')
            ->assertSee('Barangay Hall Interview Room')
            ->assertSee('Reschedule interview');
        Notification::assertSentTo($student, StudentPortalNotification::class);

        $this->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Confirm reschedule')
            ->assertSee('Community Center')
            ->assertDontSee('data-interview-id="'.$interview->id.'"', false);
    }

    private function createScholarship(): Scholarship
    {
        return Scholarship::create([
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'name' => 'Current Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
    }

    private function createScholarshipFor(Barangay $barangay, string $name): Scholarship
    {
        return Scholarship::create([
            'barangay_id' => $barangay->id,
            'name' => $name,
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
    }
}
