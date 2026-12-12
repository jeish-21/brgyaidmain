@extends('admin.layouts.app')

@section('title', 'Application Details')
@section('pageTitle', 'Application Details')
@section('activePage', 'applications')

@section('content')
    <div class="mb-4 flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.applications.index') }}">Back to applications</a>
        <a class="btn btn-primary" href="{{ route('admin.applications.edit', $application) }}">Edit</a>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <div class="card shadow-sm">
        <dl class="row card-body mb-0">
            <dt class="col-sm-4">Applicant</dt><dd class="col-sm-8">{{ $application->full_name }}</dd>
            <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $application->email ?? '—' }}</dd>
            <dt class="col-sm-4">Linked student account</dt>
            <dd class="col-sm-8">{{ $application->user?->name ?? 'Not linked' }}</dd>
            <dt class="col-sm-4">Contact</dt><dd class="col-sm-8">{{ $application->contact_number }}</dd>
            <dt class="col-sm-4">Barangay</dt><dd class="col-sm-8">{{ $application->barangay }}</dd>
            <dt class="col-sm-4">Scholarship</dt><dd class="col-sm-8">{{ $application->scholarship?->name ?? $application->scholarship_type }}</dd>
            <dt class="col-sm-4">Monthly income</dt><dd class="col-sm-8">₱{{ number_format((float) $application->monthly_income, 2) }}</dd>
            <dt class="col-sm-4">School / course</dt><dd class="col-sm-8">{{ $application->school }} / {{ $application->course }}</dd>
            <dt class="col-sm-4">Academic year</dt><dd class="col-sm-8">{{ $application->academic_year ?? 'Not recorded (legacy application)' }}</dd>
            <dt class="col-sm-4">Year level</dt><dd class="col-sm-8">{{ $application->year_level ?? 'Not recorded' }}</dd>
            <dt class="col-sm-4">GWA</dt><dd class="col-sm-8">{{ $application->gwa }}</dd>
            <dt class="col-sm-4">GWA scale</dt><dd class="col-sm-8">{{ \App\Models\Application::GWA_SCALES[$application->gwa_scale] ?? 'Not recorded (manual review)' }}</dd>
            <dt class="col-sm-4">Status</dt><dd class="col-sm-8">{{ $application->status }}</dd>
            <dt class="col-sm-4">Valid ID</dt>
            <dd class="col-sm-8">
                @if ($application->valid_id_path)
                    <p class="mb-1">{{ \App\Models\Application::VALID_ID_TYPES[$application->valid_id_type] ?? 'Government-issued ID' }}</p>
                    <p class="mb-1">ID number: {{ $application->valid_id_number }}</p>
                    <p class="mb-1">Expiration: {{ $application->valid_id_expiration_date?->format('M d, Y') ?? 'No expiration date provided' }}</p>
                    <p class="mb-1">Submission: {{ $application->valid_id_submitted_at?->format('M d, Y g:i A') ?? 'Draft only' }}</p>
                    <a href="{{ route('admin.applications.valid-id.download', $application) }}">Download submitted ID</a>
                @else
                    No valid ID uploaded.
                @endif
            </dd>
            <dt class="col-sm-4">Documents</dt>
            <dd class="col-sm-8">
                @forelse ($application->documents ?? [] as $index => $document)
                    <a class="d-block" href="{{ route('admin.applications.documents.download', [$application, $index]) }}">
                        {{ basename($document) }}
                    </a>
                @empty
                    No documents uploaded.
                @endforelse
            </dd>
        </dl>
    </div>

    <section class="card card-body mt-4">
        <h2 class="h6">Configured pre-screening indicators</h2>
        <p class="small text-muted">These indicators assist staff review and do not automatically approve or reject an application. Document requirements remain subject to manual verification.</p>
        <dl class="row mb-0">
            <dt class="col-sm-4">GWA threshold</dt>
            <dd class="col-sm-8">{{ $prescreening['gwa'] }}@if ($prescreening['grade_floor'] !== null) ({{ $prescreening['grade_floor'] }} on {{ \App\Models\Application::GWA_SCALES[$prescreening['grade_floor_scale']] ?? $prescreening['grade_floor_scale'] }})@endif</dd>
            <dt class="col-sm-4">Monthly income</dt>
            <dd class="col-sm-8">{{ $prescreening['income'] }}@if ($prescreening['income_limit'] !== null) (limit ₱{{ number_format((float) $prescreening['income_limit'], 2) }})@endif</dd>
        </dl>
    </section>

    <form class="card card-body mt-4" method="POST" action="{{ route('admin.applications.status.update', $application) }}">
        @csrf
        @method('PATCH')
        <label class="form-label" for="status">Update status</label>
        <div class="d-flex gap-2">
            <select class="form-select" name="status" id="status" required>
                @foreach (\App\Models\Application::STATUSES as $status)
                    <option value="{{ $status }}" @selected($application->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary" type="submit">Update</button>
        </div>
    </form>
@endsection
