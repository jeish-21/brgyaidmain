@extends('admin.layouts.app')

@section('title', 'Notifications')
@section('pageTitle', 'Settings')
@section('activePage', 'settings')

@section('content')
    @include('admin.settings._navigation', ['active' => 'notifications'])
    @include('admin.settings._feedback')

    <div class="mx-auto max-w-5xl space-y-6">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-lg font-bold text-slate-900">Admin notification bell</h2>
            <p class="mt-1 text-sm text-slate-600">These saved preferences control which items appear in the admin notification bell for this barangay.</p>
            <form method="POST" action="{{ route('admin.settings.section.update', 'notifications') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')
                @foreach ([
                    'notify_pending_applications' => ['Pending applications', 'Show applications awaiting staff review.'],
                    'notify_upcoming_interviews' => ['Upcoming interviews', 'Show future scheduled interviews.'],
                ] as $key => [$label, $help])
                    <label class="flex items-start justify-between gap-6 border-t border-slate-100 pt-5">
                        <span>
                            <span class="block text-sm font-semibold text-slate-900">{{ $label }}</span>
                            <span class="mt-1 block text-sm text-slate-600">{{ $help }}</span>
                        </span>
                        <span class="shrink-0">
                            <input type="hidden" name="{{ $key }}" value="0">
                            <input type="checkbox" name="{{ $key }}" value="1"
                                class="h-5 w-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                @checked(old($key, $settings[$key]))>
                        </span>
                    </label>
                @endforeach
                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Save notification preferences</button>
                </div>
            </form>
        </section>
    </div>
@endsection
