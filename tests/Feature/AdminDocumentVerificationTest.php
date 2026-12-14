<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Barangay;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDocumentVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_workspace_shows_real_scoped_applications_and_previews_private_documents_inline(): void
    {
        Storage::fake('local');
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $sabang = Barangay::where('name', 'Sabang')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $ownStudent = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $otherStudent = User::factory()->create(['barangay_id' => $sabang->id]);
        $path = 'application_documents/real-certificate.pdf';
        Storage::disk('local')->put($path, '%PDF-1.4 real test document');
        $application = $this->makeVerificationApplication($sanJuan, $ownStudent, [$path]);
        $this->makeVerificationApplication($sabang, $otherStudent, ['application_documents/other.pdf'], 'Other Applicant');

        $this->actingAs($admin)
            ->get(route('admin.document-verification.certi', ['application_id' => $application->id]))
            ->assertOk()
            ->assertSee('Mateo Applicant')
            ->assertSee('Supporting document 1')
            ->assertSee('real-certificate.pdf')
            ->assertDontSee('Other Applicant');

        $previewResponse = $this->get(route('admin.document-verification.documents.preview', [$application, 0]))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline', $previewResponse->headers->get('Content-Disposition'));

        $otherApplication = Application::withoutGlobalScopes()->where('barangay_id', $sabang->id)->firstOrFail();
        $this->get(route('admin.document-verification.documents.preview', [$otherApplication, 0]))
            ->assertNotFound();
    }

    public function test_admin_can_flag_a_deficiency_and_save_internal_notes(): void
    {
        $barangay = Barangay::where('name', 'San Juan')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $barangay->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $student = User::factory()->create(['barangay_id' => $barangay->id]);
        $application = $this->makeVerificationApplication($barangay, $student, ['application_documents/scan.pdf']);

        $this->actingAs($admin)
            ->post(route('admin.document-verification.review', $application), [
                'action' => 'flag_deficiency',
                'deficiency' => 'unreadable',
                'review_notes' => 'Applicant name is not legible on the uploaded scan.',
            ])
            ->assertRedirect(route('admin.document-verification.certi'))
            ->assertSessionHas('success');

        $application->refresh();
        $this->assertSame('Incomplete Docs', $application->status);
        $this->assertSame('unreadable', $application->document_deficiency);
        $this->assertSame('Applicant name is not legible on the uploaded scan.', $application->document_review_notes);
        $this->assertSame($admin->id, $application->document_reviewed_by);
        $this->assertNotNull($application->document_reviewed_at);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => \App\Notifications\StudentPortalNotification::class,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => 'document_verification',
            'action' => 'flagged',
            'description' => 'Application #'.$application->id.' flagged a document deficiency.',
        ]);
    }

    public function test_student_sees_the_requested_document_correction_without_internal_notes(): void
    {
        $barangay = Barangay::where('name', 'San Juan')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $barangay->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $student = User::factory()->create(['barangay_id' => $barangay->id]);
        $application = $this->makeVerificationApplication($barangay, $student, ['application_documents/scan.pdf']);

        $this->actingAs($admin)
            ->post(route('admin.document-verification.review', $application), [
                'action' => 'request_upload',
                'deficiency' => 'incorrect',
                'review_notes' => 'Internal note: check the office copy.',
            ])
            ->assertRedirect(route('admin.document-verification.certi'));

        $this->actingAs($student)
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Notifications')
            ->assertSee('Document correction needed')
            ->assertSee('Incorrect document type')
            ->assertDontSee('Internal note: check the office copy.');

        $notification = $student->notifications()->firstOrFail();
        $this->post(route('student.notifications.read', $notification->id))
            ->assertRedirect(route('student.applications.show', $application));

        $this->assertNotNull($notification->fresh()->read_at);

        $this->get(route('student.applications.show', $application))
            ->assertOk()
            ->assertSee('Document re-upload requested')
            ->assertSee('Incorrect document type')
            ->assertDontSee('Internal note: check the office copy.');

        $this->assertDatabaseHas('audit_logs', [
            'module' => 'document_verification',
            'action' => 'requested',
            'description' => 'Application #'.$application->id.' requested a replacement upload.',
        ]);
    }

    public function test_admin_cannot_verify_an_application_without_any_submitted_documents(): void
    {
        $barangay = Barangay::where('name', 'San Juan')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $barangay->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $student = User::factory()->create(['barangay_id' => $barangay->id]);
        $application = $this->makeVerificationApplication($barangay, $student);

        $this->actingAs($admin)
            ->from(route('admin.document-verification.certi'))
            ->post(route('admin.document-verification.review', $application), ['action' => 'verify'])
            ->assertRedirect(route('admin.document-verification.certi'))
            ->assertSessionHasErrors('action');

        $this->assertSame('Document Review', $application->fresh()->status);
    }

    public function test_admin_can_verify_an_existing_uploaded_document_and_audit_the_decision(): void
    {
        Storage::fake('local');
        $barangay = Barangay::where('name', 'San Juan')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $barangay->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $student = User::factory()->create(['barangay_id' => $barangay->id]);
        $path = 'application_documents/valid-certificate.pdf';
        Storage::disk('local')->put($path, '%PDF-1.4 real test document');
        $application = $this->makeVerificationApplication($barangay, $student, [$path]);

        $this->actingAs($admin)
            ->post(route('admin.document-verification.review', $application), [
                'action' => 'verify',
                'review_notes' => 'Document matches the submitted application.',
            ])
            ->assertRedirect(route('admin.document-verification.certi'))
            ->assertSessionHas('success');

        $application->refresh();
        $this->assertSame('Verified', $application->status);
        $this->assertSame('Document matches the submitted application.', $application->document_review_notes);
        $this->assertSame($admin->id, $application->document_reviewed_by);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $student->id,
            'type' => \App\Notifications\StudentPortalNotification::class,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => 'document_verification',
            'action' => 'verified',
            'description' => 'Application #'.$application->id.' verified submitted documents.',
        ]);
    }

    private function makeVerificationApplication(
        Barangay $barangay,
        User $student,
        array $documents = [],
        string $name = 'Mateo Applicant'
    ): Application {
        $scholarship = Scholarship::create([
            'barangay_id' => $barangay->id,
            'name' => 'Tertiary Assistance',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);

        return Application::create([
            'user_id' => $student->id,
            'barangay_id' => $barangay->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => $name,
            'barangay' => $barangay->name,
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 25000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Surigao State College',
            'course' => 'Information Technology',
            'gwa' => '1.75',
            'documents' => $documents,
            'status' => 'Document Review',
        ]);
    }
}
