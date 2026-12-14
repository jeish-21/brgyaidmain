<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approved Beneficiary Masterlist</title>
    <style>
        body { color: #172033; font: 12px Arial, sans-serif; margin: 28px; }
        h1 { font-size: 20px; margin: 0 0 5px; }
        .meta { color: #586174; margin-bottom: 18px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd2dc; padding: 7px; text-align: left; vertical-align: top; }
        th { background: #f0f3f8; font-size: 10px; text-transform: uppercase; }
        .actions { margin-bottom: 16px; }
        @media print { body { margin: 12mm; } .actions { display: none; } }
    </style>
</head>
<body>
    <div class="actions"><button type="button" onclick="window.print()">Print this masterlist</button></div>
    <h1>Approved Beneficiary Application Masterlist</h1>
    <p class="meta">
        Barangay: {{ auth()->user()->barangay?->name ?? 'Assigned barangay' }} ·
        Generated: {{ $generatedAt->format('M d, Y H:i') }} ·
        Academic year: {{ ($filters['academic_year'] ?? null) === '__unassigned__' ? 'Unassigned / legacy' : ($filters['academic_year'] ?? 'All years') }} ·
        Beneficiary type: {{ $filters['beneficiary_type'] ?? 'All types' }}
    </p>
    <table>
        <thead>
            <tr><th>Application ID</th><th>Applicant</th><th>Academic year</th><th>Year level</th><th>School / course</th><th>Beneficiary type</th><th>GWA</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($applications as $application)
                <tr>
                    <td>{{ $application->id }}</td>
                    <td>{{ $application->full_name }}</td>
                    <td>{{ $application->academic_year ?? 'Unassigned' }}</td>
                    <td>{{ $application->year_level ?? 'Not recorded' }}</td>
                    <td>{{ $application->school }}<br>{{ $application->course }}</td>
                    <td>{{ $application->scholarship_type }}</td>
                    <td>{{ $application->gwa ?? 'Not recorded' }}<br>{{ \App\Models\Application::GWA_SCALES[$application->gwa_scale] ?? 'Scale not recorded (manual review)' }}</td>
                    <td>{{ $application->status }}</td>
                </tr>
            @empty
                <tr><td colspan="8">No approved applications match these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
