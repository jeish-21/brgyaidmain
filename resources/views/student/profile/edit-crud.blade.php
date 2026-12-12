<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Student Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>(function () { const savedTheme = localStorage.getItem('brgyaid-theme'); document.documentElement.dataset.theme = (savedTheme === null ? localStorage.getItem('brgyaid-superadmin-theme') : savedTheme) === 'dark' ? 'dark' : 'light'; })();</script>
    @vite(['resources/css/theme.css', 'resources/js/theme.js'])
</head>
<body class="student-app">
    @include('student.partials.sidebar', ['activePage' => 'profile'])
    <div class="student-main-panel">
        @include('student.partials.topbar')
<main class="container py-5" style="max-width: 760px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">My Profile</h1>
                <p class="text-muted mb-0">Update your student contact and education details.</p>
            </div>
            <a class="btn btn-outline-secondary" href="{{ route('student.dashboard') }}">Dashboard</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Account name</label>
                        <input class="form-control" value="{{ auth()->user()->name }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Account email</label>
                        <input class="form-control" value="{{ auth()->user()->email }}" disabled>
                    </div>
                </div>

                <form action="{{ route('student.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="contact_number" class="form-label">Contact number</label>
                        <input id="contact_number" name="contact_number" class="form-control"
                            value="{{ old('contact_number', $profile->contact_number) }}" required maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="3"
                            maxlength="500" required>{{ old('address', $profile->address) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="school_name" class="form-label">School</label>
                        <input id="school_name" name="school_name" class="form-control"
                            value="{{ old('school_name', $profile->school_name) }}" required maxlength="255">
                    </div>
                    <div class="mb-4">
                        <label for="gpa" class="form-label">GPA / GWA</label>
                        <input id="gpa" name="gpa" class="form-control"
                            value="{{ old('gpa', $profile->gpa) }}" maxlength="10">
                    </div>
                    <button class="btn btn-primary" type="submit">Save profile</button>
                </form>

                @if ($profile->exists)
                    <form class="mt-3" action="{{ route('student.profile.destroy') }}" method="POST"
                        onsubmit="return confirm('Delete your saved profile details?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger" type="submit">Delete profile details</button>
                    </form>
                @endif
            </div>
        </div>
    </main>
    </div>
</body>
</html>
