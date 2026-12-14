<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post-Audit Report</title>
    <style>
        body { color: #172033; font: 12px Arial, sans-serif; margin: 28px; }
        h1 { font-size: 22px; margin: 0 0 5px; }
        h2 { border-bottom: 1px solid #cbd2dc; font-size: 15px; margin: 24px 0 8px; padding-bottom: 6px; }
        .muted { color: #586174; }
        .summary { border-collapse: collapse; margin: 14px 0; width: 100%; }
        .summary td { background: #f0f3f8; border: 1px solid #cbd2dc; padding: 9px; width: 25%; }
        .summary strong { display: block; font-size: 16px; margin-top: 4px; }
        table.data { border-collapse: collapse; width: 100%; }
        .data th, .data td { border: 1px solid #cbd2dc; padding: 6px; text-align: left; vertical-align: top; }
        .data th { background: #f0f3f8; font-size: 9px; text-transform: uppercase; }
        .integrity { border: 1px solid {{ $auditIntegrity['integrity_ok'] ? '#86efac' : '#fca5a5' }}; background: {{ $auditIntegrity['integrity_ok'] ? '#f0fdf4' : '#fef2f2' }}; padding: 10px; }
        button { margin-bottom: 14px; }
        @media print { body { margin: 12mm; } button { display: none; } }
    </style>
</head>
<body>
    <button type="button" onclick="window.print()">Print this post-audit report</button>
    <h1>Scholarship Program Post-Audit Report</h1>
    <p class="muted">
        Barangay: {{ auth()->user()->barangay?->name ?? 'Assigned barangay' }} ·
        Generated: {{ $generatedAt->format('M d, Y H:i') }} ·
        Academic year: {{ ($filters['academic_year'] ?? null) === '__unassigned__' ? 'Unassigned / legacy' : ($filters['academic_year'] ?? 'All years') }} ·
        Fiscal year: {{ $filters['fiscal_year'] ?? 'All recorded years' }}
    </p>

    <table class="summary">
        <tr>
            <td>Applications<strong>{{ number_format($totalApplications) }}</strong></td>
            <td>Approved<strong>{{ number_format($approvedCount) }}</strong></td>
            <td>Confirmed disbursed<strong>₱{{ number_format($totalDisbursed, 2) }}</strong></td>
            <td>Recorded allotment<strong>₱{{ number_format($totalAllotted, 2) }}</strong></td>
        </tr>
    </table>
    @if ($disbursementFiltersAreScoped)
        <p class="muted">Academic-year or beneficiary filters exclude unlinked payments from the disbursed total. Allotments remain program-wide, so this filtered disbursement figure is not a utilization comparison.</p>
    @endif

    <div class="integrity">
        Barangay-scoped audit chain: <strong>{{ $auditIntegrity['integrity_ok'] ? 'Verified' : 'Verification failed' }}</strong>
        ({{ number_format($auditIntegrity['verified']) }} of {{ number_format($auditIntegrity['total']) }} events verified).
        A valid chain detects later modification but cannot prevent a privileged database operator from rewriting both records and hashes.
    </div>
    <p class="muted">Report counts and totals are generated from saved application, budget, renewal, and audit records. Only recorded disbursements count as paid; committed releases are obligations, not confirmed payments.</p>

    <h2>Approved beneficiary applications (up to 100 listed)</h2>
    @if ($approvedCount > $printApplications->count())
        <p class="muted">The report contains {{ number_format($approvedCount) }} approved applications; this printable listing is limited to the first 100.</p>
    @endif
    <table class="data">
        <thead><tr><th>ID</th><th>Applicant</th><th>Academic year</th><th>School / course</th><th>Type</th><th>GWA</th></tr></thead>
        <tbody>
        @forelse ($printApplications as $application)
            <tr><td>{{ $application->id }}</td><td>{{ $application->full_name }}</td><td>{{ $application->academic_year ?? 'Unassigned' }}</td><td>{{ $application->school }}<br>{{ $application->course }}</td><td>{{ $application->scholarship_type }}</td><td>{{ $application->gwa ?? 'Not recorded' }}</td></tr>
        @empty
            <tr><td colspan="6">No approved applications match the selected filters.</td></tr>
        @endforelse
        </tbody>
    </table>

    <h2>Confirmed disbursements (up to 100 listed)</h2>
    @if ($printTransactionCount > $printTransactions->count())
        <p class="muted">There are additional payments in this scope. Generate the CSV export for complete ledger details.</p>
    @endif
    <table class="data">
        <thead><tr><th>Reference</th><th>Date</th><th>Fiscal year</th><th>Program</th><th>Beneficiary</th><th>Amount</th></tr></thead>
        <tbody>
        @forelse ($printTransactions as $transaction)
            <tr><td>{{ $transaction->reference }}</td><td>{{ $transaction->transaction_date?->format('Y-m-d') ?? 'Not recorded' }}</td><td>{{ $transaction->fiscal_year }}</td><td>{{ $transaction->program }}</td><td>{{ $transaction->beneficiary ?? $transaction->application?->full_name ?? $transaction->description }}</td><td>₱{{ number_format((float) $transaction->amount, 2) }}</td></tr>
        @empty
            <tr><td colspan="6">No confirmed disbursements match the selected filters.</td></tr>
        @endforelse
        </tbody>
    </table>

    <h2>Renewal tracking (up to 100 listed)</h2>
    @if ($printRenewalCount > $printRenewals->count())
        <p class="muted">There are additional renewal records in this scope.</p>
    @endif
    <table class="data">
        <thead><tr><th>Applicant</th><th>Academic year</th><th>Type</th><th>Status</th><th>Renewal GWA</th><th>Decision date</th></tr></thead>
        <tbody>
        @forelse ($printRenewals as $renewal)
            <tr><td>{{ $renewal->applicant_name }}</td><td>{{ $renewal->academic_year }}</td><td>{{ $renewal->beneficiary_type }}</td><td>{{ \App\Models\ScholarshipRenewal::STATUSES[$renewal->status] ?? $renewal->status }}</td><td>{{ $renewal->renewal_gwa ?? 'Not recorded' }}</td><td>{{ $renewal->decision_at?->format('Y-m-d') ?? 'Not decided' }}</td></tr>
        @empty
            <tr><td colspan="6">No renewal tracking has been explicitly entered for this scope.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
