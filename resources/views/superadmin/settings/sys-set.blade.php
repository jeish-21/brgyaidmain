@extends('superadmin.layouts.app')

@section('title', 'Barangay management')
@section('breadcrumb', 'Superadmin / Barangay Management')

@php($activeSidebar = 'settings')

@section('content')
    <div class="page-heading">
        <h1>Barangay management</h1>
        <p class="mb-0 text-secondary">Create barangays and maintain the official contact details shown in each portal.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="content-card p-4 mb-4">
        <h2 class="h6 fw-bold mb-3">Add a barangay</h2>
        <form method="POST" action="{{ route('superadmin.barangays.store') }}" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label for="new-name" class="form-label fw-semibold">Barangay name</label>
                <input id="new-name" name="name" class="form-control" maxlength="255" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-4">
                <label for="new-address" class="form-label fw-semibold">Address</label>
                <input id="new-address" name="address" class="form-control" maxlength="255" value="{{ old('address') }}">
            </div>
            <div class="col-md-4">
                <label for="new-contact-email" class="form-label fw-semibold">Contact email</label>
                <input id="new-contact-email" type="email" name="contact_email" class="form-control" maxlength="255" value="{{ old('contact_email') }}">
            </div>
            <div class="col-md-4">
                <label for="new-contact-number" class="form-label fw-semibold">Contact number</label>
                <input id="new-contact-number" name="contact_number" class="form-control" maxlength="50" value="{{ old('contact_number') }}">
            </div>
            <div class="col-12 d-flex justify-content-end">
                <button class="btn btn-primary px-4" style="background: #4834d4; border-color: #4834d4;">Add barangay</button>
            </div>
        </form>
    </section>

    <div class="d-grid gap-3">
        @forelse ($barangays as $barangay)
            <section class="content-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-1">{{ $barangay->name }}</h2>
                        <p class="small text-secondary mb-0">{{ number_format($barangay->users()->where('role', 'admin')->count()) }} admin account(s) assigned</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('superadmin.barangays.update', $barangay) }}" class="row g-3">
                    @csrf
                    @method('PUT')
                    <div class="col-md-4">
                        <label for="name-{{ $barangay->id }}" class="form-label fw-semibold">Official name</label>
                        <input id="name-{{ $barangay->id }}" name="name" class="form-control" maxlength="255" value="{{ $barangay->name }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="address-{{ $barangay->id }}" class="form-label fw-semibold">Address</label>
                        <input id="address-{{ $barangay->id }}" name="address" class="form-control" maxlength="255" value="{{ $barangay->address }}">
                    </div>
                    <div class="col-md-4">
                        <label for="contact-email-{{ $barangay->id }}" class="form-label fw-semibold">Contact email</label>
                        <input id="contact-email-{{ $barangay->id }}" type="email" name="contact_email" class="form-control" maxlength="255" value="{{ $barangay->contact_email }}">
                    </div>
                    <div class="col-md-4">
                        <label for="contact-number-{{ $barangay->id }}" class="form-label fw-semibold">Contact number</label>
                        <input id="contact-number-{{ $barangay->id }}" name="contact_number" class="form-control" maxlength="50" value="{{ $barangay->contact_number }}">
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-outline-primary">Save details</button>
                    </div>
                </form>
            </section>
        @empty
            <p class="content-card p-4 text-secondary">No barangays have been added.</p>
        @endforelse
    </div>

    <p class="small text-secondary mt-3 mb-0">
        Admins and students must be assigned to a barangay. Admin-created records are saved under that barangay.
        Super Admin can access records across all barangays.
    </p>
@endsection
