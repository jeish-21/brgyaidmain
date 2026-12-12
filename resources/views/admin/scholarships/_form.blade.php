@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form class="card card-body shadow-sm" method="POST" action="{{ $action }}">
    @csrf
    @if (isset($scholarship))
        @method('PUT')
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">Name</label>
            <input class="form-control" id="name" name="name" value="{{ old('name', $scholarship->name ?? '') }}" required maxlength="255">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="scholarship_type">Scholarship type</label>
            <input class="form-control" id="scholarship_type" name="scholarship_type"
                value="{{ old('scholarship_type', $scholarship->scholarship_type ?? '') }}" required maxlength="255">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="amount">Amount (PHP)</label>
            <input class="form-control" id="amount" name="amount" type="number" min="0" step="0.01"
                value="{{ old('amount', $scholarship->amount ?? '') }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="deadline">Deadline</label>
            <input class="form-control" id="deadline" name="deadline" type="date"
                value="{{ old('deadline', isset($scholarship) ? $scholarship->deadline?->format('Y-m-d') : '') }}">
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" maxlength="5000">{{ old('description', $scholarship->description ?? '') }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label" for="eligibility">Eligibility</label>
            <textarea class="form-control" id="eligibility" name="eligibility" rows="3" maxlength="5000">{{ old('eligibility', $scholarship->eligibility ?? '') }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $scholarship->status ?? 'active') === $status)>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">{{ isset($scholarship) ? 'Save changes' : 'Create scholarship' }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.scholarships.index') }}">Cancel</a>
    </div>
</form>
