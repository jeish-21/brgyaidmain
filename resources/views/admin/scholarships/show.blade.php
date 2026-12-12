@extends('admin.layouts.app')

@section('title', 'Scholarship Details')
@section('pageTitle', 'Scholarship Details')
@section('activePage', 'scholarships')

@section('content')
    <div class="mb-4 flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.scholarships.index') }}">Back to scholarships</a>
        <a class="btn btn-primary" href="{{ route('admin.scholarships.edit', $scholarship) }}">Edit</a>
    </div>
    <div class="card shadow-sm">
        <dl class="row card-body mb-0">
            <dt class="col-sm-4">Name</dt><dd class="col-sm-8">{{ $scholarship->name }}</dd>
            <dt class="col-sm-4">Type</dt><dd class="col-sm-8">{{ $scholarship->scholarship_type }}</dd>
            <dt class="col-sm-4">Amount</dt><dd class="col-sm-8">₱{{ number_format((float) $scholarship->amount, 2) }}</dd>
            <dt class="col-sm-4">Deadline</dt><dd class="col-sm-8">{{ $scholarship->deadline?->format('M d, Y') ?? '—' }}</dd>
            <dt class="col-sm-4">Status</dt><dd class="col-sm-8">{{ ucfirst($scholarship->status) }}</dd>
            <dt class="col-sm-4">Description</dt><dd class="col-sm-8">{{ $scholarship->description ?? '—' }}</dd>
            <dt class="col-sm-4">Eligibility</dt><dd class="col-sm-8">{{ $scholarship->eligibility ?? '—' }}</dd>
        </dl>
    </div>
@endsection
