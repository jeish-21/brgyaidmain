@extends('admin.layouts.app')

@section('title', 'Edit Scholarship')
@section('pageTitle', 'Edit Scholarship')
@section('activePage', 'scholarships')

@section('content')
    <div class="mb-4">
        <a class="btn btn-outline-secondary" href="{{ route('admin.scholarships.show', $scholarship) }}">Back to scholarship</a>
    </div>
    <div class="max-w-4xl">
        @include('admin.scholarships._form', [
            'action' => route('admin.scholarships.update', $scholarship),
            'scholarship' => $scholarship,
        ])
    </div>
@endsection
