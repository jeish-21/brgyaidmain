@extends('admin.layouts.app')

@section('title', 'Edit Application')
@section('pageTitle', 'Edit Application')
@section('activePage', 'applications')

@section('content')
    <div class="mb-4">
        <a class="btn btn-outline-secondary" href="{{ route('admin.applications.show', $application) }}">Back to application</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="card card-body shadow-sm" method="POST" enctype="multipart/form-data"
        action="{{ route('admin.applications.update', $application) }}">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="full_name">Full name</label>
                <input class="form-control" id="full_name" name="full_name" value="{{ old('full_name', $application->full_name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="barangay">Barangay</label>
                <input class="form-control" id="barangay" value="{{ auth()->user()->barangay?->name }}" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="contact_number">Contact number</label>
                <input class="form-control" id="contact_number" name="contact_number" value="{{ old('contact_number', $application->contact_number) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $application->email) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="monthly_income">Monthly household income</label>
                <input class="form-control" id="monthly_income" name="monthly_income" type="number" min="0" step="0.01"
                    value="{{ old('monthly_income', $application->monthly_income) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="scholarship_id">Scholarship</label>
                <select class="form-select" id="scholarship_id" name="scholarship_id" required>
                    @foreach ($scholarships as $scholarship)
                        <option value="{{ $scholarship->id }}" @selected(old('scholarship_id', $application->scholarship_id) == $scholarship->id)>
                            {{ $scholarship->name }} ({{ $scholarship->scholarship_type }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="user_id">Student account (optional)</label>
                <select class="form-select" id="user_id" name="user_id">
                    <option value="">Not linked</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected(old('user_id', $application->user_id) == $student->id)>
                            {{ $student->name }} ({{ $student->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="school">School</label>
                <input class="form-control" id="school" name="school" value="{{ old('school', $application->school) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="course">Course</label>
                <input class="form-control" id="course" name="course" value="{{ old('course', $application->course) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="academic_year">Academic year</label>
                <input class="form-control" id="academic_year" name="academic_year" value="{{ old('academic_year', $application->academic_year) }}"
                    placeholder="2026-2027" pattern="\d{4}-\d{4}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="year_level">Year level (optional)</label>
                <input class="form-control" id="year_level" name="year_level" value="{{ old('year_level', $application->year_level) }}" maxlength="50">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="gwa">GWA</label>
                <input class="form-control" id="gwa" name="gwa" value="{{ old('gwa', $application->gwa) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="gwa_scale">GWA scale</label>
                <select class="form-select" id="gwa_scale" name="gwa_scale" required>
                    @foreach (\App\Models\Application::GWA_SCALES as $scale => $label)
                        <option value="{{ $scale }}" @selected(old('gwa_scale', $application->gwa_scale ?? 'unclassified') === $scale)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $application->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label" for="documents">Add PDF documents</label>
                <input class="form-control" id="documents" name="documents[]" type="file" accept="application/pdf" multiple>
                <div class="form-text">Existing files are retained; each new PDF must be 10 MB or less.</div>
            </div>
        </div>
        <div class="mt-4"><button class="btn btn-primary" type="submit">Save changes</button></div>
    </form>
@endsection
