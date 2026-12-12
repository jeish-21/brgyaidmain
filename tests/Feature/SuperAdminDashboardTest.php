<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Barangay;
use App\Models\Scholarship;
use App\Models\StaffAccessRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SuperAdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_citywide_operational_and_security_data(): void
    {
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $sabang = Barangay::where('name', 'Sabang')->firstOrFail();
        Barangay::where('name', 'Zaragoza')->update(['is_active' => false]);

        $student = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $unassignedAdmin = User::factory()->create(['barangay_id' => null]);
        $unassignedAdmin->forceFill(['role' => 'admin', 'is_active' => false])->save();
        $superadmin = User::factory()->create(['barangay_id' => null]);
        $superadmin->forceFill(['role' => 'superadmin'])->save();
        $requester = User::factory()->create(['barangay_id' => $sabang->id]);
        $requester->forceFill(['role' => 'admin', 'is_active' => false])->save();

        $scholarship = Scholarship::create([
            'barangay_id' => $sanJuan->id,
            'name' => 'Dashboard Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
        Application::create([
            'user_id' => $student->id,
            'barangay_id' => $sanJuan->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => 'Pending Dashboard Applicant',
            'barangay' => $sanJuan->name,
            'contact_number' => '09171234567',
            'monthly_income' => 20000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Computer Science',
            'gwa' => '1.75',
            'status' => 'Pending Review',
        ]);
        Application::create([
            'barangay_id' => null,
            'scholarship_id' => $scholarship->id,
            'full_name' => 'Unassigned Dashboard Applicant',
            'barangay' => 'Legacy barangay text',
            'contact_number' => '09170000000',
            'monthly_income' => 20000,
            'scholarship_type' => $scholarship->scholarship_type,
            'school' => 'Example University',
            'course' => 'Education',
            'gwa' => '2.00',
            'status' => 'Approved',
        ]);
        StaffAccessRequest::create([
            'user_id' => $requester->id,
            'barangay_id' => $sabang->id,
            'proof_path' => 'staff-access-requests/proof.pdf',
            'status' => 'pending',
        ]);

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'incorrect-password',
            'role' => 'admin',
        ])->assertSessionHasErrors('email');

        $response = $this->actingAs($superadmin)
            ->get(route('superadmin.dashboard'))
            ->assertOk()
            ->assertSee('Application pipeline')
            ->assertSee('Barangay overview')
            ->assertSee('Account health')
            ->assertSee('Audit integrity')
            ->assertSee('Create Admin')
            ->assertSee('Latest 8 recorded events across all dates');

        $response->assertViewHas('totalApplications', 2)
            ->assertViewHas('pendingApplications', 1)
            ->assertViewHas('unassignedApplications', 1)
            ->assertViewHas('totalBarangays', 54)
            ->assertViewHas('activeBarangays', 53)
            ->assertViewHas('inactiveBarangays', 1)
            ->assertViewHas('failedSignIns', 1)
            ->assertViewHas('adminsWithoutBarangay', 1)
            ->assertViewHas('pendingRequests', 1)
            ->assertViewHas('brokenAuditChains', fn ($chains) => $chains->isEmpty())
            ->assertViewHas('applicationStatusBreakdown', fn ($statuses) => $statuses->firstWhere('status', 'Pending Review')['total'] === 1
                && $statuses->firstWhere('status', 'Approved')['total'] === 1)
            ->assertViewHas('barangayOverview', fn ($rows) => $rows->total() === 54
                && $rows->perPage() === 15
                && $rows->getCollection()->firstWhere('id', $sanJuan->id)?->pending_applications_count === 1
                && $rows->getCollection()->firstWhere('id', $sanJuan->id)?->admin_accounts_count === 1);

        $this->assertDatabaseHas('audit_logs', [
            'barangay_id' => $sanJuan->id,
            'action' => 'failed_login',
            'module' => 'auth',
        ]);
    }

    public function test_dashboard_filters_barangays_and_reports_submission_trends_and_request_age(): void
    {
        $this->travelTo(Carbon::parse('2026-12-04 12:00:00'));

        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $zaragoza = Barangay::where('name', 'Zaragoza')->firstOrFail();
        Barangay::whereKey($zaragoza->id)->update(['is_active' => false]);
        $scholarship = Scholarship::create([
            'barangay_id' => $sanJuan->id,
            'name' => 'Dashboard Trend Scholarship',
            'scholarship_type' => 'Tertiary Assistance',
            'amount' => 15000,
            'status' => 'active',
        ]);
        $makeApplication = function (string $createdAt) use ($sanJuan, $scholarship): void {
            $application = Application::create([
                'barangay_id' => $sanJuan->id,
                'scholarship_id' => $scholarship->id,
                'full_name' => 'Trend Applicant '.$createdAt,
                'barangay' => $sanJuan->name,
                'contact_number' => '09171234567',
                'monthly_income' => 20000,
                'scholarship_type' => $scholarship->scholarship_type,
                'school' => 'Example University',
                'course' => 'Computer Science',
                'gwa' => '1.75',
                'status' => 'Pending Review',
            ]);

            DB::table('applications')->where('id', $application->id)->update([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        };
        $makeApplication('2026-11-05 00:00:00');
        $makeApplication('2026-12-04 12:00:00');
        $makeApplication('2026-11-04 23:59:59');
        $makeApplication('2026-10-05 23:59:59');

        $requester = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $requester->forceFill(['role' => 'admin'])->save();
        $staffRequest = StaffAccessRequest::create([
            'user_id' => $requester->id,
            'barangay_id' => $sanJuan->id,
            'proof_path' => 'staff-access-requests/older-proof.pdf',
            'status' => 'pending',
        ]);
        DB::table('staff_access_requests')->where('id', $staffRequest->id)->update([
            'created_at' => '2026-11-22 12:00:00',
            'updated_at' => '2026-11-22 12:00:00',
        ]);

        $superadmin = User::factory()->create(['barangay_id' => null]);
        $superadmin->forceFill(['role' => 'superadmin'])->save();
        $response = $this->actingAs($superadmin)
            ->get(route('superadmin.dashboard', [
                'barangay_search' => 'San Juan',
                'barangay_status' => 'active',
            ]))
            ->assertOk()
            ->assertSee('Application submission trend')
            ->assertSee('This measures submissions, not approvals')
            ->assertSee('Waiting 12 days');

        $response->assertViewHas('barangayOverview', fn ($barangays) => $barangays->total() === 1
            && $barangays->first()->id === $sanJuan->id
            && $barangays->first()->applications_count === 4
            && $barangays->first()->pending_applications_count === 4)
            ->assertViewHas('current30DaySubmissions', 2)
            ->assertViewHas('previous30DaySubmissions', 1)
            ->assertViewHas('submissionChange', 1)
            ->assertViewHas('oldestPendingRequestDays', 12)
            ->assertViewHas('dailySubmissions', fn ($days) => $days->count() === 30
                && $days->first()['date'] === '2026-11-05'
                && $days->first()['total'] === 1
                && $days->last()['date'] === '2026-12-04'
                && $days->last()['total'] === 1);

        $this->get(route('superadmin.dashboard', ['barangay_status' => 'inactive']))
            ->assertOk()
            ->assertViewHas('barangayOverview', fn ($barangays) => $barangays->contains('id', $zaragoza->id)
                && $barangays->every(fn ($barangay) => ! $barangay->is_active));
    }
}
