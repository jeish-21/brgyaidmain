<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Barangay;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminApplicationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_applications_with_real_status_type_date_and_search_values(): void
    {
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $sabang = Barangay::where('name', 'Sabang')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $ownStudent = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $otherStudent = User::factory()->create(['barangay_id' => $sabang->id]);
        $ownApplication = $this->createApplicationRecord(
            $ownStudent,
            $sanJuan,
            'Jane Applicant',
            'Tertiary Assistance',
            'Verified',
            now()->startOfMonth()->addDays(2)
        );
        $this->createApplicationRecord(
            $otherStudent,
            $sabang,
            'Sabang Hidden Applicant',
            'Senior High School Aid',
            'Pending Review',
            now()
        );

        $this->actingAs($admin)
            ->get(route('admin.applications.index', [
                'search' => 'Jane',
                'status' => 'Verified',
                'beneficiary_type' => 'Tertiary Assistance',
                'date_period' => 'this_month',
            ]))
            ->assertOk()
            ->assertSee('Applications Management')
            ->assertSee('Jane Applicant')
            ->assertSee('#'.$ownApplication->id)
            ->assertSee('1.75')
            ->assertSee('San Juan')
            ->assertDontSee('Sabang Hidden Applicant');
    }

    public function test_quick_date_filters_use_the_display_timezone_calendar(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-14 10:00:00', 'UTC'));

        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $student = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $todayApplication = $this->createApplicationRecord(
            $student,
            $sanJuan,
            'Today Applicant',
            'Tertiary Assistance',
            'Pending Review',
            \Illuminate\Support\Carbon::parse('2026-12-14 00:30:00', 'Asia/Manila')->setTimezone('UTC')
        );
        $yesterdayApplication = $this->createApplicationRecord(
            $student,
            $sanJuan,
            'Yesterday Applicant',
            'Tertiary Assistance',
            'Pending Review',
            \Illuminate\Support\Carbon::parse('2026-12-13 12:00:00', 'Asia/Manila')->setTimezone('UTC')
        );

        $this->actingAs($admin)
            ->get(route('admin.applications.index', ['date_period' => 'today']))
            ->assertOk()
            ->assertSee($todayApplication->full_name)
            ->assertDontSee($yesterdayApplication->full_name);

        $this->get(route('admin.applications.index', ['date_period' => 'yesterday']))
            ->assertOk()
            ->assertSee($yesterdayApplication->full_name)
            ->assertDontSee($todayApplication->full_name);

        $this->get(route('admin.applications.index', ['date_period' => 'this_week']))
            ->assertOk()
            ->assertSee($todayApplication->full_name)
            ->assertDontSee($yesterdayApplication->full_name);

        $this->get(route('admin.applications.index', ['date_period' => 'this_month']))
            ->assertOk()
            ->assertSee($todayApplication->full_name)
            ->assertSee($yesterdayApplication->full_name);

        $this->get(route('admin.applications.index', ['date_period' => 'this_year']))
            ->assertOk()
            ->assertSee($todayApplication->full_name)
            ->assertSee($yesterdayApplication->full_name);
    }

    public function test_application_csv_export_uses_active_filters_and_neutralizes_spreadsheet_formulas(): void
    {
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $sabang = Barangay::where('name', 'Sabang')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $ownStudent = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $otherStudent = User::factory()->create(['barangay_id' => $sabang->id]);
        $this->createApplicationRecord(
            $ownStudent,
            $sanJuan,
            '=HYPERLINK("https://example.test","CSV Applicant")',
            'Tertiary Assistance',
            'Pending Review',
            now()
        );
        $this->createApplicationRecord(
            $otherStudent,
            $sabang,
            'Other Jurisdiction Applicant',
            'Tertiary Assistance',
            'Pending Review',
            now()
        );

        $response = $this->actingAs($admin)
            ->get(route('admin.applications.export', [
                'search' => 'CSV Applicant',
                'status' => 'Pending Review',
            ]))
            ->assertOk()
            ->assertDownload();

        $csv = $response->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString('Other Jurisdiction Applicant', $csv);
    }

    public function test_superadmin_sees_all_surigao_city_barangays_and_exports_citywide_results(): void
    {
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $sabang = Barangay::where('name', 'Sabang')->firstOrFail();
        $superadmin = User::factory()->create(['barangay_id' => null]);
        $superadmin->forceFill(['role' => 'superadmin'])->save();
        $sanJuanStudent = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $sabangStudent = User::factory()->create(['barangay_id' => $sabang->id]);
        $this->createApplicationRecord(
            $sanJuanStudent,
            $sanJuan,
            'San Juan Applicant',
            'Tertiary Assistance',
            'Verified',
            now()
        );
        $this->createApplicationRecord(
            $sabangStudent,
            $sabang,
            'Sabang Applicant',
            'Tertiary Assistance',
            'Verified',
            now()
        );

        $this->actingAs($superadmin)
            ->get(route('superadmin.applications.index'))
            ->assertOk()
            ->assertSee('Sabang Applicant')
            ->assertSee('San Juan Applicant')
            ->assertDontSee('name="barangay_id"', false);

        $response = $this->get(route('superadmin.applications.export'))
            ->assertOk()
            ->assertDownload();

        $this->assertStringContainsString('Sabang Applicant', $response->streamedContent());
        $this->assertStringContainsString('San Juan Applicant', $response->streamedContent());
    }

    public function test_barangay_admin_remains_scoped_even_if_another_barangay_id_is_sent(): void
    {
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $sabang = Barangay::where('name', 'Sabang')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $ownStudent = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $otherStudent = User::factory()->create(['barangay_id' => $sabang->id]);
        $this->createApplicationRecord($ownStudent, $sanJuan, 'San Juan Record', 'Tertiary Assistance', 'Pending Review', now());
        $this->createApplicationRecord($otherStudent, $sabang, 'Sabang Record', 'Tertiary Assistance', 'Pending Review', now());

        $this->actingAs($admin)
            ->get(route('admin.applications.index', ['barangay_id' => $sabang->id]))
            ->assertOk()
            ->assertSee('San Juan Record')
            ->assertDontSee('Sabang Record');
    }

    public function test_submission_date_filter_matches_only_the_selected_calendar_day(): void
    {
        $sanJuan = Barangay::where('name', 'San Juan')->firstOrFail();
        $admin = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $admin->forceFill(['role' => 'admin'])->save();
        $student = User::factory()->create(['barangay_id' => $sanJuan->id]);
        $this->createApplicationRecord(
            $student,
            $sanJuan,
            'Inside Date Range',
            'Tertiary Assistance',
            'Pending Review',
            \Illuminate\Support\Carbon::parse('2026-12-03 12:00:00')
        );
        $this->createApplicationRecord(
            $student,
            $sanJuan,
            'Outside Date Range',
            'Tertiary Assistance',
            'Pending Review',
            \Illuminate\Support\Carbon::parse('2026-12-01 12:00:00')
        );

        $this->actingAs($admin)
            ->get(route('admin.applications.index', [
                'submitted_date' => '2026-12-03',
            ]))
            ->assertOk()
            ->assertSee('Inside Date Range')
            ->assertDontSee('Outside Date Range');
    }

    private function createApplicationRecord(
        User $student,
        Barangay $barangay,
        string $name,
        string $type,
        string $status,
        \Illuminate\Support\Carbon $submittedAt
    ): Application {
        $scholarship = Scholarship::create([
            'barangay_id' => $barangay->id,
            'name' => $type.' Scholarship',
            'scholarship_type' => $type,
            'amount' => 15000,
            'status' => 'active',
        ]);

        $application = Application::create([
            'user_id' => $student->id,
            'barangay_id' => $barangay->id,
            'scholarship_id' => $scholarship->id,
            'full_name' => $name,
            'barangay' => $barangay->name,
            'contact_number' => '09171234567',
            'email' => $student->email,
            'monthly_income' => 25000,
            'scholarship_type' => $type,
            'school' => 'Example University',
            'course' => 'Information Technology',
            'gwa' => '1.75',
            'status' => $status,
            'created_at' => $submittedAt,
            'updated_at' => $submittedAt,
        ]);

        DB::table('applications')->where('id', $application->id)->update([
            'created_at' => $submittedAt,
            'updated_at' => $submittedAt,
        ]);

        return $application->refresh();
    }
}
