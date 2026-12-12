@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

@php($assignedBarangayId = auth()->user()->barangay_id)
@php($selectedBarangayId = $assignedBarangayId ?: old('barangay_id', $application->barangay_id ?? ''))

<form class="card card-body shadow-sm" method="POST" enctype="multipart/form-data"
    data-student-application-form
    data-scholarships-url="{{ route('student.scholarships.available') }}"
    action="{{ isset($application) ? route('student.applications.update', $application) : route('student.applications.store') }}">
    @csrf
    @if (isset($application))
        @method('PUT')
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="full_name">Full name</label>
            <input class="form-control" id="full_name" name="full_name"
                value="{{ old('full_name', $application->full_name ?? auth()->user()->name) }}" required maxlength="255">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="barangay_id">Barangay</label>
            <select class="form-select" id="barangay_id" name="barangay_id" required
                @disabled($assignedBarangayId)>
                <option value="">Select your barangay</option>
                @foreach ($barangays as $barangay)
                    <option value="{{ $barangay->id }}" @selected((string) $selectedBarangayId === (string) $barangay->id)>
                        {{ $barangay->name }}
                    </option>
                @endforeach
            </select>
            @if ($assignedBarangayId)
                <input type="hidden" name="barangay_id" value="{{ $assignedBarangayId }}">
                <div class="form-text">Your account is assigned to this barangay. Contact the Super Admin to change it.</div>
            @else
                <div class="form-text">Your account will be assigned to this barangay after your first successful application.</div>
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label" for="contact_number">Contact number</label>
            <input class="form-control" id="contact_number" name="contact_number"
                value="{{ old('contact_number', $application->contact_number ?? auth()->user()->studentProfile?->contact_number) }}"
                required maxlength="50">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email"
                value="{{ old('email', $application->email ?? auth()->user()->email) }}" maxlength="255">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="monthly_income">Monthly household income</label>
            <input class="form-control" id="monthly_income" name="monthly_income" type="number" min="0" step="0.01"
                value="{{ old('monthly_income', $application->monthly_income ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="scholarship_id">Scholarship</label>
            <select class="form-select" id="scholarship_id" name="scholarship_id" required
                data-selected-scholarship="{{ old('scholarship_id', $application->scholarship_id ?? '') }}"
                @disabled(! $selectedBarangayId || $scholarships->isEmpty())>
                <option value="">{{ $selectedBarangayId ? 'Select a scholarship' : 'Select a barangay first' }}</option>
                @foreach ($scholarships as $scholarship)
                    <option value="{{ $scholarship->id }}"
                        @selected(old('scholarship_id', $application->scholarship_id ?? '') == $scholarship->id)>
                        {{ $scholarship->name }} ({{ $scholarship->scholarship_type }})
                    </option>
                @endforeach
            </select>
            <div id="scholarship-availability-message" class="form-text {{ $selectedBarangayId && $scholarships->isEmpty() ? 'text-danger' : '' }}">
                @if (! $selectedBarangayId)
                    Choose a barangay to check its active scholarships.
                @elseif ($scholarships->isEmpty())
                    No active scholarships for this barangay yet. Please ask its Admin to create one and set it to Active.
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="school">School</label>
            <input class="form-control" id="school" name="school"
                value="{{ old('school', $application->school ?? auth()->user()->studentProfile?->school_name) }}" required maxlength="255">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="course">Course</label>
            <input class="form-control" id="course" name="course"
                value="{{ old('course', $application->course ?? '') }}" required maxlength="255">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="academic_year">Academic year</label>
            <input class="form-control" id="academic_year" name="academic_year"
                value="{{ old('academic_year', $application->academic_year ?? $activeAcademicYear) }}"
                placeholder="2026-2027" pattern="\d{4}-\d{4}" required>
            <div class="form-text">Enter the academic year for this scholarship application.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="year_level">Year level (optional)</label>
            <input class="form-control" id="year_level" name="year_level"
                value="{{ old('year_level', $application->year_level ?? '') }}" maxlength="50">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="gwa">GWA</label>
            <input class="form-control" id="gwa" name="gwa"
                value="{{ old('gwa', $application->gwa ?? auth()->user()->studentProfile?->gpa) }}" required maxlength="10">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="gwa_scale">GWA scale</label>
            <select class="form-select" id="gwa_scale" name="gwa_scale" required>
                <option value="">Select the scale used by your school</option>
                @foreach (\App\Models\Application::STUDENT_GWA_SCALES as $scale => $label)
                    <option value="{{ $scale }}" @selected(old('gwa_scale', $application->gwa_scale ?? '') === $scale)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="form-text">Your GWA is reviewed using the scale you select. Older records without a scale need manual review.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="documents">Additional PDF documents</label>
            <input class="form-control" id="documents" name="documents[]" type="file" accept="application/pdf" multiple>
            <div class="form-text">Each file must be 10 MB or less. Existing documents are retained when editing.</div>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">{{ isset($application) ? 'Save changes' : 'Submit application' }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('student.applications.index') }}">Cancel</a>
    </div>
</form>
