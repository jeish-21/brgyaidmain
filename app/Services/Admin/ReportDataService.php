<?php

namespace App\Services\Admin;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\BudgetTransaction;
use App\Models\ReportExport;
use App\Models\ScholarshipRenewal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportDataService
{
    private const UNASSIGNED_YEAR = '__unassigned__';

    public function dashboardData(array $filters): array
    {
        $applications = $this->applicationsQuery($filters);
        $approvedQuery = (clone $applications)->where('status', 'Approved');
        $approvedCount = (clone $approvedQuery)->count();
        $gwaRecords = (clone $approvedQuery)
            ->whereNotNull('gwa')
            ->where('gwa', '<>', '')
            ->get(['id', 'full_name', 'academic_year', 'school', 'course', 'scholarship_type', 'gwa', 'gwa_scale']);
        $gwaMetrics = $this->summarizeGwa($gwaRecords);
        $renewalQuery = $this->renewalsQuery($filters);
        $eligibleRenewals = (clone $renewalQuery)->count();
        $gradesSubmitted = (clone $renewalQuery)->whereNotNull('grades_submitted_at')->count();
        $renewedCount = (clone $renewalQuery)->where('status', 'renewed')->count();
        $renewalRate = $eligibleRenewals > 0 ? ($renewedCount / $eligibleRenewals) * 100 : null;
        $previousRenewalRate = $this->previousRenewalRate($filters);
        $disbursementQuery = $this->disbursementsQuery($filters);
        $totalDisbursed = (float) (clone $disbursementQuery)->sum('amount');
        $disbursementFiltersAreScoped = filled($filters['academic_year'] ?? null)
            || filled($filters['beneficiary_type'] ?? null);
        $budgetQuery = BudgetTransaction::query()
            ->when($filters['fiscal_year'] ?? null, fn (Builder $query, string $year) => $query->where('fiscal_year', $year))
            ->when(
                $disbursementFiltersAreScoped,
                function (Builder $query) use ($filters): void {
                    $year = $filters['academic_year'] ?? null;
                    $type = $filters['beneficiary_type'] ?? null;
                    $query->where(function (Builder $entries) use ($year, $type): void {
                        $entries->where('type', 'allotment')
                            ->orWhere(function (Builder $disbursements) use ($year, $type): void {
                                $disbursements->where('type', 'disbursement')
                                    ->whereHas('application', function (Builder $applicationQuery) use ($year, $type): void {
                                        if ($year === self::UNASSIGNED_YEAR) {
                                            $applicationQuery->whereNull('academic_year');
                                        } elseif ($year) {
                                            $applicationQuery->where('academic_year', $year);
                                        }
                                        if ($type) {
                                            $applicationQuery->where('scholarship_type', $type);
                                        }
                                    });
                            });
                    });
                }
            );
        $budgetTransactions = $budgetQuery->get(['program', 'type', 'amount', 'status', 'fiscal_year']);
        $budgetByProgram = $budgetTransactions->groupBy('program')->map(function (Collection $rows, string $program) use ($disbursementFiltersAreScoped): array {
            $allotment = (float) $rows->where('type', 'allotment')->sum('amount');
            $paid = (float) $rows->where('type', 'disbursement')->where('status', 'recorded')->sum('amount');
            $committed = (float) $rows->where('type', 'disbursement')->where('status', 'committed')->sum('amount');

            return [
                'program' => $program,
                'allotment' => $allotment,
                'paid' => $paid,
                'committed' => $committed,
                'utilization' => ! $disbursementFiltersAreScoped && $allotment > 0
                    ? (($paid + $committed) / $allotment) * 100
                    : null,
            ];
        })->sortBy('program')->values();
        $totalAllotted = (float) $budgetTransactions->where('type', 'allotment')->sum('amount');
        $totalCommitted = (float) $budgetTransactions
            ->where('type', 'disbursement')
            ->where('status', 'committed')
            ->sum('amount');
        $totalApplications = (clone $applications)->count();
        $outcomes = (clone $applications)->get(['status'])->countBy('status')->sortKeys();
        $beneficiaryCounts = (clone $applications)
            ->select('scholarship_type', DB::raw('COUNT(*) as total'))
            ->whereNotNull('scholarship_type')
            ->groupBy('scholarship_type')
            ->orderByDesc('total')
            ->get();
        $schoolCounts = (clone $applications)
            ->select('school', DB::raw('COUNT(*) as total'))
            ->whereNotNull('school')
            ->groupBy('school')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
        $approvedApplications = $this->approvedApplicationsQuery($filters, true)
            ->orderBy('full_name')
            ->paginate(12)
            ->withQueryString();
        foreach ($approvedApplications as $application) {
            $application->next_academic_year = $this->nextAcademicYear($application->academic_year);
        }

        return [
            'filters' => $filters,
            'academicYears' => $this->academicYearOptions(),
            'beneficiaryTypes' => $this->beneficiaryTypeOptions(),
            'fiscalYears' => $this->fiscalYearOptions(),
            'totalApplications' => $totalApplications,
            'approvedCount' => $approvedCount,
            'totalDisbursed' => $totalDisbursed,
            'totalDisbursements' => (clone $disbursementQuery)->count(),
            'totalAllotted' => $totalAllotted,
            'totalCommitted' => $totalCommitted,
            'averageGwa' => $gwaMetrics['average'],
            'gwaScale' => $gwaMetrics['scale'],
            'gwaDistribution' => $gwaMetrics['distribution'],
            'gwaByProgram' => $this->gwaByProgram($gwaRecords),
            'missingGwaCount' => (clone $approvedQuery)
                ->where(function (Builder $query): void {
                    $query->whereNull('gwa')->orWhere('gwa', '');
                })
                ->count(),
            'eligibleRenewals' => $eligibleRenewals,
            'totalRenewalRecords' => (clone $renewalQuery)->count(),
            'gradesSubmitted' => $gradesSubmitted,
            'renewedCount' => $renewedCount,
            'renewalRate' => $renewalRate,
            'previousRenewalRate' => $previousRenewalRate,
            'renewalGrowth' => $renewalRate !== null && $previousRenewalRate !== null
                ? $renewalRate - $previousRenewalRate
                : null,
            'outcomes' => $outcomes,
            'beneficiaryCounts' => $beneficiaryCounts,
            'schoolCounts' => $schoolCounts,
            'applicationTrend' => $this->applicationTrend($applications),
            'budgetByProgram' => $budgetByProgram,
            'disbursementFiltersAreScoped' => $disbursementFiltersAreScoped,
            'approvedApplications' => $approvedApplications,
            'gwaApplications' => (clone $approvedQuery)
                ->whereNotNull('gwa')
                ->where('gwa', '<>', '')
                ->with('scholarship')
                ->orderBy('full_name')
                ->paginate(20)
                ->withQueryString(),
            'transactions' => (clone $disbursementQuery)
                ->with('application')
                ->orderByDesc('transaction_date')
                ->paginate(20)
                ->withQueryString(),
            'renewals' => (clone $renewalQuery)
                ->with('application')
                ->orderByDesc('updated_at')
                ->paginate(20)
                ->withQueryString(),
            'recentTransactions' => (clone $disbursementQuery)
                ->with('application')
                ->orderByDesc('transaction_date')
                ->limit(6)
                ->get(),
            'exports' => ReportExport::with('generator')->latest()->limit(8)->get(),
            'auditIntegrity' => AuditLog::verifyChainForBarangay((int) auth()->user()->barangay_id),
            'displayTimezone' => config('app.display_timezone') ?: 'Asia/Manila',
        ];
    }

    public function validatedFilters(Request $request): array
    {
        $academicYears = $this->academicYearOptions()->push(self::UNASSIGNED_YEAR)->all();

        return $request->validate([
            'academic_year' => ['nullable', 'string', Rule::in($academicYears)],
            'beneficiary_type' => ['nullable', 'string', Rule::in($this->beneficiaryTypeOptions()->all())],
            'fiscal_year' => ['nullable', 'string', Rule::in($this->fiscalYearOptions()->all())],
            'search' => ['nullable', 'string', 'max:120'],
        ]);
    }

    public function applicationsQuery(array $filters): Builder
    {
        return $this->applyApplicationFilters(Application::query(), $filters);
    }

    public function approvedApplicationsQuery(array $filters, bool $includeSearch = false): Builder
    {
        $query = $this->applyApplicationFilters(Application::query(), $filters, $includeSearch);

        return $query->where('status', 'Approved');
    }

    private function applyApplicationFilters(Builder $query, array $filters, bool $includeSearch = false): Builder
    {
        $year = $filters['academic_year'] ?? null;
        if ($year === self::UNASSIGNED_YEAR) {
            $query->whereNull('academic_year');
        } elseif ($year) {
            $query->where('academic_year', $year);
        }

        if ($filters['beneficiary_type'] ?? null) {
            $query->where('scholarship_type', $filters['beneficiary_type']);
        }

        if ($includeSearch && ($filters['search'] ?? null)) {
            $search = $filters['search'];
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('full_name', 'like', '%'.$search.'%')
                    ->orWhere('school', 'like', '%'.$search.'%')
                    ->orWhere('course', 'like', '%'.$search.'%');
                if (ctype_digit($search)) {
                    $builder->orWhereKey((int) $search);
                }
            });
        }

        return $query;
    }

    public function disbursementsQuery(array $filters): Builder
    {
        $query = BudgetTransaction::query()
            ->where('type', 'disbursement')
            ->where('status', 'recorded')
            ->when($filters['fiscal_year'] ?? null, fn (Builder $builder, string $year) => $builder->where('fiscal_year', $year));
        $year = $filters['academic_year'] ?? null;
        $type = $filters['beneficiary_type'] ?? null;

        if ($year || $type) {
            $query->whereHas('application', function (Builder $applicationQuery) use ($year, $type): void {
                if ($year === self::UNASSIGNED_YEAR) {
                    $applicationQuery->whereNull('academic_year');
                } elseif ($year) {
                    $applicationQuery->where('academic_year', $year);
                }
                if ($type) {
                    $applicationQuery->where('scholarship_type', $type);
                }
            });
        }

        return $query;
    }

    public function renewalsQuery(array $filters): Builder
    {
        $query = ScholarshipRenewal::query();
        $year = $filters['academic_year'] ?? null;
        if ($year === self::UNASSIGNED_YEAR) {
            $query->whereRaw('1 = 0');
        } elseif ($year) {
            $query->where('academic_year', $year);
        }
        if ($filters['beneficiary_type'] ?? null) {
            $query->where('beneficiary_type', $filters['beneficiary_type']);
        }

        return $query;
    }

    private function summarizeGwa(Collection $records): array
    {
        $numericRecords = $records->filter(
            fn (Application $application): bool => is_numeric($application->gwa)
                && is_finite((float) $application->gwa)
        );
        $values = $numericRecords->map(fn (Application $application): float => (float) $application->gwa)->values();
        if ($values->isEmpty()) {
            return ['average' => null, 'scale' => 'No numeric GWA records', 'distribution' => collect()];
        }
        if ($numericRecords->count() !== $records->count()) {
            return [
                'average' => null,
                'scale' => 'Non-numeric GWA values present; average withheld',
                'distribution' => collect(),
            ];
        }

        $scales = $numericRecords->pluck('gwa_scale')->unique()->values();
        if ($scales->count() !== 1 || ! in_array($scales->first(), ['percentage', 'point_lower_better'], true)) {
            return [
                'average' => null,
                'scale' => 'Unclassified or mixed GWA scales; average withheld',
                'distribution' => collect(),
            ];
        }

        $scale = $scales->first();
        $minimum = (float) $values->min();
        $maximum = (float) $values->max();
        $scaleIsValid = $scale === 'percentage'
            ? $minimum >= 0 && $maximum <= 100
            : $minimum >= 1 && $maximum <= 5;
        if (! $scaleIsValid) {
            return [
                'average' => null,
                'scale' => 'GWA values fall outside the recorded scale; average withheld',
                'distribution' => collect(),
            ];
        }

        return [
            'average' => $values->avg(),
            'scale' => $scale === 'point_lower_better'
                ? 'Recorded point scale (lower is better)'
                : 'Recorded percentage scale (higher is better)',
            'distribution' => $this->gwaDistribution($values, $minimum, $maximum),
        ];
    }

    private function gwaDistribution(Collection $values, float $minimum, float $maximum): Collection
    {
        if ($minimum === $maximum) {
            return collect([[
                'label' => number_format($minimum, 2),
                'count' => $values->count(),
            ]]);
        }

        $binCount = min(5, $values->count());
        $width = ($maximum - $minimum) / $binCount;
        $bins = [];
        for ($index = 0; $index < $binCount; $index++) {
            $lower = $minimum + ($width * $index);
            $upper = $index === $binCount - 1 ? $maximum : $minimum + ($width * ($index + 1));
            $bins[] = [
                'label' => number_format($lower, 2).'–'.number_format($upper, 2),
                'count' => 0,
                'lower' => $lower,
                'upper' => $upper,
                'last' => $index === $binCount - 1,
            ];
        }
        foreach ($values as $value) {
            $index = min($binCount - 1, (int) floor(($value - $minimum) / $width));
            $bins[$index]['count']++;
        }

        return collect($bins)->map(fn (array $bin): array => [
            'label' => $bin['label'],
            'count' => $bin['count'],
        ]);
    }

    private function gwaByProgram(Collection $records): Collection
    {
        return $records->groupBy('scholarship_type')->map(function (Collection $group, string $program): array {
            $metrics = $this->summarizeGwa($group);

            return [
                'program' => $program,
                'average' => $metrics['average'],
                'scale' => $metrics['scale'],
                'count' => $group->count(),
            ];
        })->sortBy('program')->values();
    }

    private function applicationTrend(Builder $query): Collection
    {
        $start = now()->startOfMonth()->subMonths(5);
        $end = now()->endOfMonth();
        $months = [];
        for ($offset = 0; $offset < 6; $offset++) {
            $month = $start->copy()->addMonths($offset);
            $months[$month->format('Y-m')] = [
                'label' => $month->format('M Y'),
                'submitted' => 0,
                'approved' => 0,
            ];
        }

        foreach ((clone $query)
            ->whereBetween('created_at', [$start, $end])
            ->select(['created_at', 'status'])
            ->cursor() as $application) {
            $key = $application->created_at->format('Y-m');
            $months[$key]['submitted']++;
            if ($application->status === 'Approved') {
                $months[$key]['approved']++;
            }
        }

        return collect($months)->values();
    }

    private function previousRenewalRate(array $filters): ?float
    {
        $year = $filters['academic_year'] ?? null;
        if (! $year || $year === self::UNASSIGNED_YEAR) {
            return null;
        }
        $previousYear = $this->previousAcademicYear($year);
        $previous = ScholarshipRenewal::where('academic_year', $previousYear)
            ->when($filters['beneficiary_type'] ?? null, fn (Builder $query, string $type) => $query->where('beneficiary_type', $type));
        $eligible = (clone $previous)->count();

        return $eligible > 0 ? ((clone $previous)->where('status', 'renewed')->count() / $eligible) * 100 : null;
    }

    private function academicYearOptions(): Collection
    {
        return Application::whereNotNull('academic_year')
            ->distinct()
            ->pluck('academic_year')
            ->merge(ScholarshipRenewal::distinct()->pluck('academic_year'))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();
    }

    private function beneficiaryTypeOptions(): Collection
    {
        return Application::whereNotNull('scholarship_type')
            ->distinct()
            ->pluck('scholarship_type')
            ->merge(ScholarshipRenewal::whereNotNull('beneficiary_type')->distinct()->pluck('beneficiary_type'))
            ->filter()
            ->unique()
            ->sort()
            ->values();
    }

    private function fiscalYearOptions(): Collection
    {
        return BudgetTransaction::distinct()
            ->orderByDesc('fiscal_year')
            ->pluck('fiscal_year')
            ->map(fn ($year): string => (string) $year)
            ->values();
    }

    public function academicYearStart(string $academicYear): int
    {
        return (int) explode('-', $academicYear)[0];
    }

    private function nextAcademicYear(?string $academicYear): ?string
    {
        if (! $academicYear || preg_match('/^(\d{4})-(\d{4})$/', $academicYear, $matches) !== 1) {
            return null;
        }

        return ((int) $matches[1] + 1).'-'.((int) $matches[2] + 1);
    }

    private function previousAcademicYear(string $academicYear): string
    {
        [$start, $end] = array_map('intval', explode('-', $academicYear));

        return ($start - 1).'-'.($end - 1);
    }
}
