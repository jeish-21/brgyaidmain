<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Barangay;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationValidIdTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_save_a_valid_id_draft_and_submit_it_without_changing_application_status(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $application = $this->createApplicationFor($student);

        $this->actingAs($student)
            ->get(route('student.applications.upload-id'))
            ->assertRedirect(route('student.applications.valid-id.edit', $application));

        $this->actingAs($student)
            ->get(route('student.applications.index'))
            ->assertOk()
            ->assertSee('Upload valid ID')
            ->assertSee(route('student.applications.valid-id.edit', $application), false);

        $this->post(route('student.applications.valid-id.update', $application), [
            'intent' => 'draft',
            'valid_id_type' => 'passport',
            'valid_id_number' => 'P1234567',
            'valid_id_expiration_date' => now()->addYears(2)->toDateString(),
            'valid_id_file' => UploadedFile::fake()->create('passport.pdf', 500, 'application/pdf'),
        ])->assertRedirect(route('student.applications.valid-id.edit', $application))
            ->assertSessionHas('success', 'Your valid ID information has been saved as a draft.');

        $application->refresh();
        $this->assertSame('P1234567', $application->valid_id_number);
        $this->assertNotNull($application->valid_id_saved_at);
        $this->assertNull($application->valid_id_submitted_at);
        $this->assertSame('Document Review', $application->status);
        Storage::disk('local')->assertExists($application->valid_id_path);

        $this->get(route('student.applications.valid-id.edit', $application))
            ->assertOk()
            ->assertSee('P1234567')
            ->assertSee('Draft saved')
            ->assertDontSee('ID Submitted Successfully');

        $otherStudent = User::factory()->create();
        $this->actingAs($otherStudent)
            ->get(route('student.applications.valid-id.download', $application))
            ->assertNotFound();

        $this->actingAs($student);
        $this->post(route('student.applications.valid-id.update', $application), [
            'intent' => 'submit',
            'valid_id_type' => 'passport',
            'valid_id_number' => 'P1234567',
            'valid_id_expiration_date' => now()->addYears(2)->toDateString(),
        ])->assertRedirect(route('student.applications.valid-id.edit', $application))
            ->assertSessionHas('success', 'Your valid ID has been submitted for verification.')
            ->assertSessionHas('validIdSubmitted', true);

        $application->refresh();
        $this->assertNotNull($application->valid_id_submitted_at);
        $this->assertSame('Document Review', $application->status);
        $this->assertSame('P1234567', $application->valid_id_number);
        $this->get(route('student.applications.valid-id.edit', $application))
            ->assertOk()
            ->assertSee('ID Submitted Successfully')
            ->assertSee('Active beneficiary')
            ->assertDontSee('Active scholar')
            ->assertSee('View Application Status')
            ->assertSee('submitted for verification');
        $this->get(route('student.applications.status'))
            ->assertOk()
            ->assertSee('Submitted')
            ->assertSee($application->valid_id_submitted_at->format('M d, Y'));
    }

    public function test_valid_id_submission_requires_its_details_and_is_private_to_the_application_owner(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();
        $application = $this->createApplicationFor($student);

        $this->actingAs($student)
            ->post(route('student.applications.valid-id.update', $application), [
                'intent' => 'submit',
            ])
            ->assertSessionHasErrors(['valid_id_type', 'valid_id_number']);

        $this->post(route('student.applications.valid-id.update', $application), [
            'intent' => 'submit',
            'valid_id_type' => 'passport',
            'valid_id_number' => 'P1234567',
        ])->assertSessionHasErrors('valid_id_file');

        $this->post(route('student.applications.valid-id.update', $application), [
            'intent' => 'draft',
        ])->assertRedirect(route('student.applications.valid-id.edit', $application))
            ->assertSessionHas('success', 'Your valid ID information has been saved as a draft.');
        $this->assertNotNull($application->fresh()->valid_id_saved_at);

        $this->actingAs($otherStudent)
            ->get(route('student.applications.valid-id.edit', $application))
            ->assertNotFound();

        $this->actingAs($student)
            ->post(route('student.applications.valid-id.update', $application), [
                'intent' => 'submit',
                'valid_id_type' => 'passport',
                'valid_id_number' => 'P1234567',
                'valid_id_file' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('valid_id_file');
    }

    public function test_admin_can_review_and_download_a_submitted_valid_id(): void
    {
        Storage::fake('local');
        $student = User::factory()->create();
        $application = $this->createApplicationFor($student);

        $this->actingAs($student)
            ->post(route('student.applications.valid-id.update', $application), [
                'intent' => 'submit',
                'valid_id_type' => 'student_id',
                'valid_id_number' => 'STU-101',
                'valid_id_file' => UploadedFile::fake()->image('student-id.png'),
            ])->assertRedirect();

        $application->refresh();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.applications.show', $application))
            ->assertOk()
            ->assertSee('School ID')
            ->assertSee('STU-101')
            ->assertSee('Download submitted ID');

        $this->get(route('admin.applications.valid-id.download', $application))->assertOk();
    }

    private function createApplicationFor(User $student): Application
    {
        $barangay = Barangay::findOrFail($student->barangay_id);
        $scholarship = Scholarship::create([
            'barangay_id' => $barangay->id,
            'name' => 'Test Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);

        return Application::create([
            'user_id' => $student->id,
            'barangay_id' => $barangay->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => $student->name,
            'barangay' => $barangay->name,
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 25000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Information Technology',
            'gwa' => '1.75',
            'status' => 'Document Review',
        ]);
    }
}
