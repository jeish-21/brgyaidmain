<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Barangay;
use App\Models\Scholarship;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_create_read_update_and_delete_their_profile(): void
    {
        $student = User::factory()->create();
        $this->assertSame('student', $student->role);

        $this->actingAs($student)
            ->put(route('student.profile.update'), [
                'contact_number' => '09171234567',
                'address' => '123 Barangay Road',
                'school_name' => 'Example High School',
                'gpa' => '1.75',
            ])
            ->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $student->id,
            'school_name' => 'Example High School',
            'gpa' => '1.75',
        ]);

        $this->get(route('student.profile'))
            ->assertOk()
            ->assertSee('09171234567')
            ->assertSee('Example High School');

        $this->put(route('student.profile.update'), [
            'contact_number' => '09981234567',
            'address' => '456 New Road',
            'school_name' => 'Updated University',
            'gpa' => '1.50',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $student->id,
            'contact_number' => '09981234567',
            'school_name' => 'Updated University',
        ]);

        $profile = StudentProfile::where('user_id', $student->id)->firstOrFail();
        $this->assertSame($student->id, $profile->user_id);

        $this->delete(route('student.profile.destroy'))
            ->assertRedirect(route('student.profile'));
        $this->assertDatabaseMissing('student_profiles', ['user_id' => $student->id]);
    }

    public function test_student_application_crud_is_limited_to_its_owner(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $scholarship = $this->createScholarship();
        Storage::fake('local');
        $this->actingAs($student)
            ->get(route('student.applications.create'))
            ->assertOk()
            ->assertSee('Example Scholarship')
            ->assertSee('value="'.$student->barangay_id.'" selected', false)
            ->assertSee('disabled', false);

        $applicationData = $this->applicationData($scholarship);
        $applicationData['user_id'] = $otherStudent->id;
        $applicationData['documents'] = [
            UploadedFile::fake()->create('transcript.pdf', 100, 'application/pdf'),
        ];

        $this->actingAs($student)
            ->post(route('student.applications.store'), $applicationData)
            ->assertRedirect(route('student.applications.index'));

        $application = Application::where('user_id', $student->id)->firstOrFail();
        $this->assertSame($student->id, $application->user_id);
        $this->assertSame('San Juan', $application->barangay);
        $documentPath = $application->documents[0];
        Storage::disk('local')->assertExists($documentPath);

        $this->get(route('student.applications.show', $application))
            ->assertOk()
            ->assertSee('Example Scholarship');
        $this->get(route('student.applications.edit', $application))->assertOk();

        $this->get(route('student.applications.index'))
            ->assertOk()
            ->assertSee('Applicant One');

        $otherApplication = Application::create([
            ...array_merge($this->applicationData($scholarship), ['full_name' => 'Other Applicant']),
            'user_id' => $otherStudent->id,
            'barangay_id' => $otherStudent->barangay_id,
            'status' => 'Document Review',
        ]);

        $this->get(route('student.applications.show', $otherApplication))->assertNotFound();
        $this->delete(route('student.applications.destroy', $otherApplication))->assertNotFound();
        $this->get(route('student.applications.documents.download', [$application, 0]))->assertOk();
        $this->actingAs($otherStudent)
            ->get(route('student.applications.documents.download', [$application, 0]))
            ->assertNotFound();
        $this->actingAs($student);
        $this->get(route('student.applications.index'))
            ->assertSee('Applicant One')
            ->assertDontSee('Other Applicant');

        $updateData = $this->applicationData($scholarship);
        $updateData['full_name'] = 'Updated Applicant';
        $updateData['status'] = 'Approved';

        $this->put(route('student.applications.update', $application), $updateData)
            ->assertRedirect(route('student.applications.show', $application));

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'full_name' => 'Updated Applicant',
            'status' => 'Document Review',
        ]);

        $this->delete(route('student.applications.destroy', $application))
            ->assertRedirect(route('student.applications.index'));

        $this->assertDatabaseMissing('applications', ['id' => $application->id]);
        Storage::disk('local')->assertMissing($documentPath);
    }

    public function test_uploaded_application_documents_are_removed_when_saving_the_application_fails(): void
    {
        $student = User::factory()->create();
        $scholarship = $this->createScholarship();
        Storage::fake('local');
        Application::creating(function (): void {
            throw new RuntimeException('Simulated application save failure.');
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($student)->post(route('student.applications.store'), [
                ...$this->applicationData($scholarship),
                'documents' => [
                    UploadedFile::fake()->create('transcript.pdf', 100, 'application/pdf'),
                ],
            ]);
            $this->fail('The simulated application save failure should be thrown.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated application save failure.', $exception->getMessage());
        }

        $this->assertDatabaseCount('applications', 0);
        $this->assertSame([], Storage::disk('local')->allFiles('application_documents'));
    }

    public function test_admin_can_create_update_status_and_delete_applications(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'barangay_id' => Barangay::where('name', 'San Juan')->value('id')])->save();
        $student = User::factory()->create();
        $scholarship = $this->createScholarship();

        $this->actingAs($admin)
            ->get(route('admin.applications.create'))
            ->assertOk()
            ->assertSee('Staff Admin')
            ->assertSee('Logout')
            ->assertSee('Example Scholarship')
            ->assertSee('value="San Juan"', false)
            ->assertSee('readonly', false)
            ->assertDontSee('Brgy. Taft');

        $this->actingAs($admin)
            ->post(route('admin.applications.store'), $this->applicationData($scholarship))
            ->assertRedirect(route('admin.applications.index'));

        $application = Application::firstOrFail();

        $this->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('Staff Admin')
            ->assertSee('Logout')
            ->assertSee('Applicant One');

        $this->get(route('admin.applications.show', $application))
            ->assertOk()
            ->assertSee('Staff Admin')
            ->assertSee('Example Scholarship');
        $this->get(route('admin.applications.edit', $application))
            ->assertOk()
            ->assertSee('Staff Admin');

        $this->patch(route('admin.applications.status.update', $application), [
            'status' => 'Verified',
        ])->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'Verified',
        ]);

        $this->put(route('admin.applications.update', $application), [
            ...$this->applicationData($scholarship),
            'status' => 'Approved',
            'user_id' => $student->id,
        ])->assertRedirect(route('admin.applications.show', $application));

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'user_id' => $student->id,
            'status' => 'Approved',
        ]);

        $this->delete(route('admin.applications.destroy', $application))
            ->assertRedirect(route('admin.applications.index'));

        $this->assertDatabaseMissing('applications', ['id' => $application->id]);
    }

    public function test_admin_can_manage_scholarships_and_students_only_see_active_ones(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'barangay_id' => Barangay::where('name', 'San Juan')->value('id')])->save();
        $this->actingAs($admin);

        $this->post(route('admin.scholarships.store'), [
            'name' => 'Example Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'description' => 'Tuition assistance.',
            'amount' => 15000,
            'eligibility' => 'Residents enrolled in college.',
            'deadline' => '2027-01-31',
            'status' => 'active',
        ])->assertRedirect(route('admin.scholarships.index'));

        $scholarship = Scholarship::firstOrFail();

        $this->get(route('admin.scholarships.index'))
            ->assertOk()
            ->assertSee('Staff Admin')
            ->assertSee('Example Scholarship');
        $this->get(route('admin.scholarships.show', $scholarship))
            ->assertOk()
            ->assertSee('Staff Admin')
            ->assertSee('Tuition assistance.');
        $this->get(route('admin.scholarships.edit', $scholarship))
            ->assertOk()
            ->assertSee('Staff Admin');

        $this->put(route('admin.scholarships.update', $scholarship), [
            'name' => 'Updated Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'description' => 'Updated description.',
            'amount' => 20000,
            'eligibility' => 'Updated requirements.',
            'deadline' => '2027-02-28',
            'status' => 'inactive',
        ])->assertRedirect(route('admin.scholarships.show', $scholarship));

        $this->assertDatabaseHas('scholarships', [
            'id' => $scholarship->id,
            'name' => 'Updated Scholarship',
            'status' => 'inactive',
        ]);

        $student = User::factory()->create();
        $this->actingAs($student)
            ->get(route('student.applications.create'))
            ->assertOk()
            ->assertDontSee('Updated Scholarship');

        $this->actingAs($admin)
            ->delete(route('admin.scholarships.destroy', $scholarship))
            ->assertRedirect(route('admin.scholarships.index'));

        $this->assertDatabaseMissing('scholarships', ['id' => $scholarship->id]);
    }

    public function test_legacy_applications_are_linked_only_when_student_email_matches(): void
    {
        $student = User::factory()->create([
            'name' => 'Matched Applicant',
            'email' => 'student@example.com',
        ]);

        $matched = Application::create([
            'full_name' => 'Matched Applicant',
            'barangay' => 'Brgy. Taft',
            'contact_number' => '09171234567',
            'email' => ' Student@Example.com ',
            'monthly_income' => 25000,
            'scholarship_type' => 'Tertiary Assistance',
            'school' => 'Example University',
            'course' => 'BS Information Technology',
            'academic_year' => '2026-2027',
            'year_level' => '1st Year',
            'gwa' => '1.75',
            'status' => 'Document Review',
        ]);
        $unmatched = Application::create([
            'full_name' => 'Unmatched Applicant',
            'barangay' => 'Brgy. Taft',
            'contact_number' => '09170000000',
            'email' => 'missing@example.com',
            'monthly_income' => 25000,
            'scholarship_type' => 'Tertiary Assistance',
            'school' => 'Example University',
            'course' => 'BS Information Technology',
            'gwa' => '1.75',
            'status' => 'Document Review',
        ]);

        $migration = require database_path('migrations/2026_11_19_223000_link_legacy_applications_to_students.php');
        $migration->up();

        $this->assertDatabaseHas('applications', [
            'id' => $matched->id,
            'user_id' => $student->id,
        ]);
        $this->assertDatabaseHas('applications', [
            'id' => $unmatched->id,
            'user_id' => null,
        ]);
    }

    private function createScholarship(): Scholarship
    {
        return Scholarship::create([
            'barangay_id' => Barangay::where('name', 'San Juan')->value('id'),
            'name' => 'Example Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
    }

    private function applicationData(Scholarship $scholarship): array
    {
        return [
            'full_name' => 'Applicant One',
            'barangay_id' => $scholarship->barangay_id,
            'barangay' => 'Brgy. Taft',
            'contact_number' => '09171234567',
            'email' => 'applicant@example.com',
            'monthly_income' => 25000,
            'scholarship_id' => $scholarship->id,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'BS Information Technology',
            'academic_year' => '2026-2027',
            'year_level' => '1st Year',
            'gwa' => '1.75',
            'gwa_scale' => 'point_lower_better',
        ];
    }
}
