@extends('admin.layouts.app')

@section('title', 'New Application')
@section('pageTitle', 'New Application')
@section('activePage', 'applications')

@section('content')
@if (session('success'))
            <div class="mb-4 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 p-4 text-sm text-rose-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.applications.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200/80 space-y-8">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                
                <!-- Section 1: Personal Information -->
                <div class="space-y-5">
                    <h2 class="text-base font-bold text-sky-600 border-b border-slate-100 pb-3">1. Personal Information</h2>
                    
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" placeholder="e.g. Juan dela Cruz" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jurisdiction Barangay <span class="text-rose-500">*</span></label>
                        <input type="text" value="{{ auth()->user()->barangay?->name }}" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-700" readonly>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Contact Number <span class="text-rose-500">*</span></label>
                        <input type="text" name="contact_number" value="{{ old('contact_number') }}" placeholder="e.g. 0917XXXXXXX" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="e.g. juan.delacruz@gmail.com" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Monthly Household Income (PHP) <span class="text-rose-500">*</span></label>
                        <input type="number" name="monthly_income" value="{{ old('monthly_income') }}" min="0" step="0.01" placeholder="e.g. 25000" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all" required>
                    </div>
                </div>

                <!-- Section 2: Scholarship & Educational Details -->
                <div class="space-y-5">
                    <h2 class="text-base font-bold text-sky-600 border-b border-slate-100 pb-3">2. Scholarship & Educational Details</h2>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Scholarship Type <span class="text-rose-500">*</span></label>
                        <select name="scholarship_id" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all" required>
                            <option value="">Select a scholarship</option>
                            @foreach ($scholarships as $scholarship)
                                <option value="{{ $scholarship->id }}" @selected(old('scholarship_id') == $scholarship->id)>
                                    {{ $scholarship->name }} ({{ $scholarship->scholarship_type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Student account (optional)</label>
                        <select name="user_id" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                            <option value="">Do not link to an account</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" @selected(old('user_id') == $student->id)>
                                    {{ $student->name }} ({{ $student->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">School / University <span class="text-rose-500">*</span></label>
                        <input type="text" name="school" value="{{ old('school') }}" placeholder="e.g. Rizal Technological University" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Course / Program of Study <span class="text-rose-500">*</span></label>
                        <input type="text" name="course" value="{{ old('course') }}" placeholder="e.g. BS Information Technology" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Academic Year <span class="text-rose-500">*</span></label>
                        <input type="text" name="academic_year" value="{{ old('academic_year', $activeAcademicYear) }}" placeholder="2026-2027" pattern="\d{4}-\d{4}" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Year Level (optional)</label>
                        <input type="text" name="year_level" value="{{ old('year_level') }}" placeholder="e.g. 2nd Year" maxlength="50" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">General Weighted Average (GWA) <span class="text-rose-500">*</span></label>
                        <input type="text" name="gwa" value="{{ old('gwa') }}" placeholder="e.g. 1.75" class="w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500/20 focus:border-sky-500 transition-all" required>
                        <select name="gwa_scale" class="mt-2 w-full bg-slate-50/50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-800" required>
                            <option value="">Select GWA scale</option>
                            @foreach (\App\Models\Application::GWA_SCALES as $scale => $label)
                                <option value="{{ $scale }}" @selected(old('gwa_scale') === $scale)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Required Documents Attachment</label>
                        <div class="relative border-2 border-dashed border-slate-200 hover:border-sky-400 rounded-2xl p-6 bg-slate-50/50 text-center transition-all group">
                            <input type="file" name="documents[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <div class="flex flex-col items-center justify-center space-y-1.5">
                                <i class="fa-solid fa-cloud-arrow-up text-slate-400 text-xl group-hover:text-sky-500 transition-colors"></i>
                                <span class="text-xs font-bold text-slate-700">Drag and drop PDF files here</span>
                                <span class="text-[10px] text-slate-400">Clearance, Indigency, and Transcript of Records (Max 10MB)</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Form Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.applications.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-xs font-bold text-white shadow-sm transition-all">
                    Submit Application
                </button>
            </div>
        </form>
@endsection
