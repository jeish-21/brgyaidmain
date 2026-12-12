<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'applications'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
<main class="container py-5" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Application Details</h1>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-secondary" href="{{ route('student.applications.index') }}">Back</a>
                <a class="btn btn-primary" href="{{ route('student.applications.edit', $application) }}">Edit</a>
            </div>
        </div>
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if ($application->status === 'Incomplete Docs' && $application->document_deficiency)
            <div class="alert alert-warning">
                <strong>Document re-upload requested:</strong>
                {{ \App\Models\Application::DOCUMENT_DEFICIENCIES[$application->document_deficiency] ?? 'Please review your uploaded documents.' }}
                <a class="alert-link ms-2" href="{{ route('student.applications.edit', $application) }}">Update application</a>
            </div>
        @endif
        <div class="card shadow-sm">
            <dl class="row card-body mb-0">
                <dt class="col-sm-4">Applicant</dt><dd class="col-sm-8">{{ $application->full_name }}</dd>
                <dt class="col-sm-4">Scholarship</dt><dd class="col-sm-8">{{ $application->scholarship?->name ?? $application->scholarship_type }}</dd>
                <dt class="col-sm-4">School / course</dt><dd class="col-sm-8">{{ $application->school }} / {{ $application->course }}</dd>
                <dt class="col-sm-4">Academic year</dt><dd class="col-sm-8">{{ $application->academic_year ?? 'Not recorded' }}</dd>
                <dt class="col-sm-4">Year level</dt><dd class="col-sm-8">{{ $application->year_level ?? 'Not recorded' }}</dd>
                <dt class="col-sm-4">GWA</dt><dd class="col-sm-8">{{ $application->gwa }}</dd>
                <dt class="col-sm-4">GWA scale</dt><dd class="col-sm-8">{{ \App\Models\Application::GWA_SCALES[$application->gwa_scale] ?? 'Not recorded (manual review)' }}</dd>
                <dt class="col-sm-4">Status</dt><dd class="col-sm-8">{{ $application->status }}</dd>
                <dt class="col-sm-4">Documents</dt>
                <dd class="col-sm-8">
                    @forelse ($application->documents ?? [] as $index => $document)
                        <a class="d-block" href="{{ route('student.applications.documents.download', [$application, $index]) }}">
                            {{ basename($document) }}
                        </a>
                    @empty
                        No documents uploaded.
                    @endforelse
                </dd>
            </dl>
        </div>
    </main>
    </div>
</body>
</html>
