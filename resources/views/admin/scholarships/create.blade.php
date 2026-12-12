@extends('admin.layouts.app')

@section('title', 'New Scholarship')
@section('pageTitle', 'New Scholarship')
@section('activePage', 'scholarships')

@section('content')
    <div class="max-w-4xl">
        @include('admin.scholarships._form', ['action' => route('admin.scholarships.store')])
    </div>
@endsection
