@extends('admin.layouts.app')

@section('title', $interview->exists ? 'Edit Interview' : 'Schedule Interview')
@section('pageTitle', $interview->exists ? 'Edit Interview' : 'Schedule Interview')
@section('activePage', 'interviews')

@section('content')
    <div class="max-w-3xl space-y-6">
    <header>
        <a href="{{ route('admin.interviews.index') }}" class="text-sm font-semibold text-indigo-700">← Interview schedule</a>
        <h1 class="mt-3 text-2xl font-bold">{{ $interview->exists ? 'Edit interview slot' : 'Create interview slot' }}</h1>
    </header>
    <form method="POST" action="{{ $interview->exists ? route('admin.interviews.update', $interview) : route('admin.interviews.store') }}" class="space-y-5 rounded-xl border bg-white p-6">
        @csrf
        @if ($interview->exists) @method('PUT') @endif
        <div>
            <label for="application_id" class="mb-1 block text-sm font-semibold">Applicant (optional)</label>
            <select id="application_id" name="application_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                <option value="">Unassigned slot (admin assigns applicants later)</option>
                @foreach ($applications as $application)
                    <option value="{{ $application->id }}" @selected(old('application_id', $interview->application_id ?? '') == $application->id)>{{ $application->full_name }} — {{ $application->email }}</option>
                @endforeach
            </select>
            @error('application_id') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="starts_at" class="mb-1 block text-sm font-semibold">Start time</label>
                <input id="starts_at" type="datetime-local" name="starts_at" required value="{{ old('starts_at', optional($interview->starts_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                @error('starts_at') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="ends_at" class="mb-1 block text-sm font-semibold">End time</label>
                <input id="ends_at" type="datetime-local" name="ends_at" required value="{{ old('ends_at', optional($interview->ends_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                @error('ends_at') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label for="venue" class="mb-1 block text-sm font-semibold">Venue / room</label>
            <input id="venue" name="venue" required maxlength="150" value="{{ old('venue', $interview->venue) }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2" placeholder="Panel Room A (Taft Hall)">
            @error('venue') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="capacity" class="mb-1 block text-sm font-semibold">Booking capacity</label>
            <input id="capacity" name="capacity" type="number" min="1" required value="{{ old('capacity', $interview->capacity ?: 1) }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
            @error('capacity') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="mb-1 block text-sm font-semibold">Status</label>
            <select id="status" name="status" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2">
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $interview->status ?: 'scheduled') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            @error('status') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="notes" class="mb-1 block text-sm font-semibold">Notes (optional)</label>
            <textarea id="notes" name="notes" rows="4" maxlength="5000" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2">{{ old('notes', $interview->notes) }}</textarea>
            @error('notes') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.interviews.index') }}" class="rounded-lg border px-4 py-2 text-sm font-semibold">Cancel</a>
            <button class="rounded-lg bg-indigo-700 px-5 py-2 text-sm font-semibold text-white">Save interview</button>
        </div>
    </form>
    @if ($interview->exists)
        <form method="POST" action="{{ route('admin.interviews.destroy', $interview) }}" onsubmit="return confirm('Delete this interview slot?');" class="mt-4">
            @csrf
            @method('DELETE')
            <button class="rounded-lg border border-rose-300 px-4 py-2 text-sm font-semibold text-rose-700">Delete slot</button>
        </form>
    @endif
    </div>
@endsection
