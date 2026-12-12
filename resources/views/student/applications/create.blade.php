<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js', 'resources/js/application-form.js'])
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'applications'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
<main class="container py-5" style="max-width: 900px;">
        <div class="mb-4">
            <h1 class="h3 mb-1">New Scholarship Application</h1>
            <p class="text-muted">Submit an application for an active scholarship.</p>
        </div>
@if (session('error'))
    <div role="alert" class="alert alert-warning">{{ session('error') }}</div>
@endif
        @if (! $submissionWindow['open'])
            <div role="alert" class="alert alert-warning">{{ $submissionWindow['message'] }}</div>
        @elseif ($submissionWindow['start'] || $submissionWindow['deadline'])
            <div role="status" class="alert alert-info">
                @if ($submissionWindow['start']) Applications open {{ $submissionWindow['start'] }}. @endif
                @if ($submissionWindow['deadline']) Submit by {{ $submissionWindow['deadline'] }}. @endif
            </div>
        @endif
        @include('student.applications._form')
    </main>
    </div>
</body>
</html>
