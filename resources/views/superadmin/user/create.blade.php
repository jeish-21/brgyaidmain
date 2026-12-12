@extends('superadmin.layouts.app')

@section('title', 'Create Admin')
@section('breadcrumb', 'Superadmin / User Management / Create Admin')

@php($activeSidebar = 'users')

@section('content')
    <div class="page-heading d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h1>Create Admin account</h1>
            <p class="mb-0 text-secondary">Create an active Admin account for a Barangay.</p>
        </div>
        <a href="{{ route('superadmin.user.user') }}" class="btn btn-outline-secondary">Back to user management</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="content-card p-4">
        <form method="POST" action="{{ route('superadmin.users.store') }}" class="row g-3">
            @csrf

            <div class="col-md-6">
                <label for="name" class="form-label">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" class="form-control" autocomplete="name" required>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" class="form-control" autocomplete="email" required>
            </div>

            <div class="col-md-6">
                <label for="barangay_id" class="form-label">Barangay</label>
                <select id="barangay_id" name="barangay_id" class="form-select" required>
                    <option value="">Select a Barangay</option>
                    @foreach ($barangays as $barangay)
                        <option value="{{ $barangay->id }}" @selected(old('barangay_id') == $barangay->id)>{{ $barangay->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label">Initial password</label>
                <input id="password" name="password" type="password" class="form-control" autocomplete="new-password" minlength="8" required>
                <div class="form-text">Use at least 8 characters.</div>
            </div>

            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password" minlength="8" required>
            </div>

            <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                <button type="submit" class="btn btn-primary" style="background: #4834d4; border-color: #4834d4;">Create Admin</button>
                <a href="{{ route('superadmin.user.user') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </section>
@endsection
