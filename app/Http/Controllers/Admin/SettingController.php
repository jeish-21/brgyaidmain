<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppSetting;
use App\Models\AuditLog;
use App\Models\BudgetTransaction;
use App\Models\User;
use App\Rules\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const NOTIFICATION_DEFAULTS = [
        'notify_pending_applications' => true,
        'notify_upcoming_interviews' => true,
    ];

    public function config(Request $request): View
    {
        $barangayId = (int) $request->user()->barangay_id;
        $activeAcademicYear = AppSetting::getValue(
            'active_academic_year',
            $this->currentAcademicYear(),
            $barangayId
        );
        $academicYears = Application::query()
            ->whereNotNull('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year')
            ->push($this->currentAcademicYear(), $activeAcademicYear)
            ->unique()
            ->sortDesc()
            ->values();

        return view('admin.settings.index', [
            'barangay' => $request->user()->barangay,
            'activeAcademicYear' => $activeAcademicYear,
            'academicYears' => $academicYears,
            'actualAllotments' => (float) BudgetTransaction::where('type', 'allotment')->sum('amount'),
            'reviewGwaFloor' => AppSetting::getValue('review_gwa_floor', '', $barangayId),
            'reviewGwaScale' => AppSetting::getValue('review_gwa_scale', '', $barangayId),
            'reviewIncomeLimit' => AppSetting::getValue('review_monthly_income_limit', '', $barangayId),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'notify_pending_applications' => ['required', 'boolean'],
            'notify_upcoming_interviews' => ['required', 'boolean'],
        ]);
        $values = [];
        foreach (self::NOTIFICATION_DEFAULTS as $key => $default) {
            $values[$key] = (string) ((bool) $validated[$key] ? '1' : '0');
        }
        $this->saveSettings($request, $values, 'notification preferences');

        return redirect()->route('admin.settings.config')->with('success', 'Settings saved.');
    }

    public function saveSection(Request $request, string $section): RedirectResponse
    {
        return match ($section) {
            'general' => $this->saveGeneral($request),
            'cycle' => $this->saveCycle($request),
            'review' => $this->saveReviewRules($request),
            'notifications' => $this->saveNotifications($request),
            default => abort(404),
        };
    }

    public function cycleDefaults(Request $request): View
    {
        $barangayId = (int) $request->user()->barangay_id;
        $settings = $this->readSettings($barangayId, [
            'cycle_code',
            'application_start_date',
            'student_submission_deadline',
            'verification_deadline',
            'planned_funding_total',
            'allocation_tertiary_percent',
            'allocation_shs_percent',
            'allocation_tvet_percent',
            'allocation_reserve_percent',
        ]);
        $activeAcademicYear = AppSetting::getValue(
            'active_academic_year',
            $this->currentAcademicYear(),
            $barangayId
        );
        $plannedFunding = is_numeric($settings['planned_funding_total'])
            ? (float) $settings['planned_funding_total']
            : null;
        $allocationTotal = 0.0;
        $plannedAmounts = [];
        foreach ([
            'allocation_tertiary_percent',
            'allocation_shs_percent',
            'allocation_tvet_percent',
            'allocation_reserve_percent',
        ] as $key) {
            $percent = is_numeric($settings[$key]) ? (float) $settings[$key] : 0.0;
            $allocationTotal += $percent;
            $plannedAmounts[$key] = $plannedFunding === null ? null : $plannedFunding * $percent / 100;
        }

        return view('admin.settings.cycle', compact(
            'settings',
            'activeAcademicYear',
            'plannedFunding',
            'allocationTotal',
            'plannedAmounts'
        ));
    }

    public function reviewRules(Request $request): View
    {
        $settings = $this->readSettings((int) $request->user()->barangay_id, [
            'review_gwa_scale',
            'review_gwa_floor',
            'review_monthly_income_limit',
            'review_weight_academic',
            'review_weight_income',
            'review_weight_community',
        ]);
        $weightsConfigured = collect([
            $settings['review_weight_academic'],
            $settings['review_weight_income'],
            $settings['review_weight_community'],
        ])->every(fn (string $weight): bool => is_numeric($weight))
            && abs(
                (float) $settings['review_weight_academic']
                + (float) $settings['review_weight_income']
                + (float) $settings['review_weight_community']
                - 1
            ) < 0.0001;

        return view('admin.settings.review', compact('settings', 'weightsConfigured'));
    }

    public function notifications(Request $request): View
    {
        $settings = [];
        foreach (self::NOTIFICATION_DEFAULTS as $key => $default) {
            $settings[$key] = filter_var(
                AppSetting::getValue($key, $default ? '1' : '0', $request->user()->barangay_id),
                FILTER_VALIDATE_BOOLEAN
            );
        }
        return view('admin.settings.notif', [
            'settings' => $settings,
        ]);
    }

    public function roles(Request $request): View
    {
        $staff = User::where('barangay_id', $request->user()->barangay_id)
            ->where('role', 'admin')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'is_active', 'last_login_at']);

        return view('admin.settings.role', compact('staff'));
    }

    public function systemLogs(Request $request): View
    {
        $barangayId = (int) $request->user()->barangay_id;
        $recentEvents = AuditLog::query()
            ->latest('id')
            ->paginate(8)
            ->withQueryString();
        $actions = AuditLog::query()
            ->select('action', DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subDay())
            ->groupBy('action')
            ->get();
        $severityCounts = ['success' => 0, 'warning' => 0, 'critical' => 0];
        foreach ($actions as $action) {
            $severityCounts[AuditLog::severityForAction($action->action)] += (int) $action->total;
        }

        return view('admin.settings.system', [
            'recentEvents' => $recentEvents,
            'integrity' => AuditLog::verifyChainForBarangay($barangayId),
            'severityCounts' => $severityCounts,
            'failedSignIns' => AuditLog::where('module', 'auth')
                ->where('action', 'failed_login')
                ->where('created_at', '>=', now()->subDay())
                ->count(),
            'activeStaff' => User::where('barangay_id', $barangayId)
                ->where('role', 'admin')
                ->where('is_active', true)
                ->count(),
        ]);
    }

    private function saveGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'active_academic_year' => ['required', new AcademicYear],
        ]);
        $this->saveSettings($request, $validated, 'general settings');

        return redirect()->route('admin.settings.config')->with('success', 'General settings saved.');
    }

    private function saveCycle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cycle_code' => ['nullable', 'string', 'max:80'],
            'application_start_date' => ['nullable', 'date_format:Y-m-d'],
            'student_submission_deadline' => ['nullable', 'date_format:Y-m-d'],
            'verification_deadline' => ['nullable', 'date_format:Y-m-d'],
            'planned_funding_total' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'allocation_tertiary_percent' => ['nullable', 'numeric', 'between:0,100'],
            'allocation_shs_percent' => ['nullable', 'numeric', 'between:0,100'],
            'allocation_tvet_percent' => ['nullable', 'numeric', 'between:0,100'],
            'allocation_reserve_percent' => ['nullable', 'numeric', 'between:0,100'],
        ]);
        if ($validated['application_start_date']
            && $validated['student_submission_deadline']
            && $validated['application_start_date'] > $validated['student_submission_deadline']) {
            throw ValidationException::withMessages([
                'application_start_date' => 'The application start date must be on or before the student submission deadline.',
            ]);
        }
        if ($validated['student_submission_deadline']
            && $validated['verification_deadline']
            && $validated['verification_deadline'] < $validated['student_submission_deadline']) {
            throw ValidationException::withMessages([
                'verification_deadline' => 'The verification target must be on or after the submission deadline.',
            ]);
        }
        $this->saveSettings($request, $validated, 'cycle and budget planning defaults');

        return redirect()->route('admin.settings.cycle')->with('success', 'Cycle and planning defaults saved.');
    }

    private function saveReviewRules(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'review_gwa_scale' => ['nullable', Rule::in(['percentage', 'point_lower_better'])],
            'review_gwa_floor' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'review_monthly_income_limit' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'review_weight_academic' => ['required', 'numeric', 'between:0,1'],
            'review_weight_income' => ['required', 'numeric', 'between:0,1'],
            'review_weight_community' => ['required', 'numeric', 'between:0,1'],
        ]);
        if (($validated['review_gwa_scale'] ?? null) && ! is_numeric($validated['review_gwa_floor'] ?? null)) {
            throw ValidationException::withMessages([
                'review_gwa_floor' => 'Enter a GWA floor when selecting a grading scale.',
            ]);
        }
        if (($validated['review_gwa_scale'] ?? null) === 'point_lower_better'
            && ((float) $validated['review_gwa_floor'] < 1 || (float) $validated['review_gwa_floor'] > 5)) {
            throw ValidationException::withMessages([
                'review_gwa_floor' => 'For a point scale, enter a floor from 1.00 to 5.00.',
            ]);
        }
        $weightTotal = (float) $validated['review_weight_academic']
            + (float) $validated['review_weight_income']
            + (float) $validated['review_weight_community'];
        if (abs($weightTotal - 1) >= 0.0001) {
            throw ValidationException::withMessages([
                'review_weight_academic' => 'The academic, income, and community weights must add up to exactly 1.00.',
            ]);
        }

        $this->saveSettings($request, $validated, 'review rules');

        return redirect()->route('admin.settings.review')->with('success', 'Review rules saved.');
    }

    private function saveNotifications(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'notify_pending_applications' => ['required', 'boolean'],
            'notify_upcoming_interviews' => ['required', 'boolean'],
        ]);
        $values = [];
        foreach (self::NOTIFICATION_DEFAULTS as $key => $default) {
            $values[$key] = (string) ((bool) $validated[$key] ? '1' : '0');
        }
        $this->saveSettings($request, $values, 'notification preferences');

        return redirect()->route('admin.settings.notif')->with('success', 'Notification preferences saved.');
    }

    private function saveSettings(Request $request, array $values, string $description): void
    {
        DB::transaction(function () use ($request, $values, $description): void {
            foreach ($values as $key => $value) {
                AppSetting::updateOrCreate(
                    ['key' => $key, 'barangay_id' => $request->user()->barangay_id],
                    [
                        'value' => $value === null ? '' : (string) $value,
                        'updated_by' => $request->user()->id,
                    ]
                );
            }
            AuditLog::record('updated', 'settings', 'Admin updated '.$description.'.');
        });
    }

    private function readSettings(int $barangayId, array $keys): array
    {
        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = AppSetting::getValue($key, '', $barangayId);
        }

        return $settings;
    }

    private function currentAcademicYear(): string
    {
        $startYear = today()->month < 6 ? today()->year - 1 : today()->year;

        return $startYear.'-'.($startYear + 1);
    }
}
