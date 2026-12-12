<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Interview;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_notifications_are_built_from_real_pending_applications_and_interviews(): void
    {
        $admin = $this->createAdmin();
        $student = User::factory()->create();
        $scholarship = Scholarship::create([
            'barangay_id' => $admin->barangay_id,
            'name' => 'Current Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
        $application = Application::create([
            'barangay_id' => $admin->barangay_id,
            'user_id' => $student->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => 'Actual Applicant',
            'barangay' => 'Barangay Taft',
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 25000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Computer Science',
            'gwa' => '1.75',
            'status' => 'Pending Review',
        ]);
        $startsAt = now()->addDay();
        Interview::create([
            'barangay_id' => $admin->barangay_id,
            'application_id' => $application->id,
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addHour(),
            'venue' => 'Barangay Hall',
            'capacity' => 1,
            'status' => 'scheduled',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.notifications.index'))
            ->assertOk()
            ->assertJsonPath('count', 2)
            ->assertJsonFragment([
                'title' => 'Application needs review',
                'message' => 'Actual Applicant · Current Scholarship',
                'url' => route('admin.applications.show', $application),
            ])
            ->assertJsonFragment([
                'title' => 'Upcoming interview',
                'message' => 'Actual Applicant · '.$startsAt->format('M d, Y g:i A'),
                'url' => route('admin.interviews.index'),
            ])
            ->assertDontSee('Juana Diaz');

        $this->put(route('admin.settings.update'), [
            'notify_pending_applications' => '0',
            'notify_upcoming_interviews' => '1',
        ])->assertRedirect(route('admin.settings.config'))
            ->assertSessionHas('success', 'Settings saved.');

        $this->assertDatabaseHas('app_settings', [
            'key' => 'notify_pending_applications',
            'barangay_id' => $admin->barangay_id,
            'value' => '0',
            'updated_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('app_settings', [
            'key' => 'notify_upcoming_interviews',
            'barangay_id' => $admin->barangay_id,
            'value' => '1',
            'updated_by' => $admin->id,
        ]);

        $this->getJson(route('admin.notifications.index'))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonMissing(['title' => 'Application needs review']);
    }

    public function test_only_admins_can_open_the_notification_feed(): void
    {
        $student = User::factory()->create();

        $this->actingAs($student)
            ->getJson(route('admin.notifications.index'))
            ->assertForbidden();

        $this->getJson(route('admin.notifications.index'))
            ->assertForbidden();
    }

    public function test_admin_workspaces_share_the_same_shell_and_notification_control(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        foreach ([
            'admin.dashboard',
            'admin.applications.index',
            'admin.applications.create',
            'admin.scholarships.index',
            'admin.scholarships.create',
            'admin.interviews.index',
            'admin.budget.index',
            'admin.audit.index',
            'admin.reports.index',
            'admin.announcements.index',
            'admin.document-verification.certi',
            'admin.settings.config',
        ] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('Staff Admin')
                ->assertSee('data-admin-notifications-root', false)
                ->assertDontSee('View reports');
        }

        $this->get(route('admin.dashboard'))
            ->assertSee('href="'.route('admin.scholarships.index').'"', false)
            ->assertSee('>Scholarships</span>', false);

        $this->get(route('admin.settings.config'))
            ->assertSee('General Configuration')
            ->assertSee('Save general settings');

        $this->get(route('admin.budget.block.block'))
            ->assertOk()
            ->assertSee('Incomplete document applications');

        $this->get(route('admin.dashboard.gene'))
            ->assertRedirect(route('admin.reports.index'));
    }

    public function test_admin_dashboard_uses_database_records_instead_of_sample_applicant_and_budget_data(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Recent Applications')
            ->assertSee('₱0.00')
            ->assertDontSee('Ma. Clarissa Santos')
            ->assertDontSee('Mateo Dela Cruz')
            ->assertDontSee('₱600,000.00')
            ->assertDontSee('AY 2024-2025');
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }
}
