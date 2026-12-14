<form method="GET" action="{{ request()->url() }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(12rem,1fr)_minmax(12rem,1fr)_10rem_minmax(12rem,1fr)_minmax(10rem,auto)]">
        <div>
            <label class="mb-1 block text-xs font-semibold text-slate-600" for="report-academic-year">Academic year</label>
            <select id="report-academic-year" name="academic_year" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All academic years</option>
                @foreach ($academicYears as $year)
                    <option value="{{ $year }}" @selected(($filters['academic_year'] ?? '') === $year)>{{ $year }}</option>
                @endforeach
                <option value="__unassigned__" @selected(($filters['academic_year'] ?? '') === '__unassigned__')>Unassigned / legacy</option>
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold text-slate-600" for="report-beneficiary-type">Beneficiary type</label>
            <select id="report-beneficiary-type" name="beneficiary_type" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All beneficiary types</option>
                @foreach ($beneficiaryTypes as $type)
                    <option value="{{ $type }}" @selected(($filters['beneficiary_type'] ?? '') === $type)>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold text-slate-600" for="report-fiscal-year">Budget fiscal year</label>
            <select id="report-fiscal-year" name="fiscal_year" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All years</option>
                @foreach ($fiscalYears as $year)
                    <option value="{{ $year }}" @selected(($filters['fiscal_year'] ?? '') === $year)>{{ $year }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-semibold text-slate-600" for="report-search">Masterlist search</label>
            <input id="report-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                   placeholder="Name, school, course, or ID"
                   class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div class="flex flex-wrap items-end gap-2">
            <button type="submit" class="rounded-lg bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Apply</button>
            <a href="{{ request()->url() }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Clear</a>
        </div>
    </div>
    <p class="mt-3 text-xs text-slate-500">
        Academic year filters application and renewal records. Budget totals use the separate fiscal-year filter; when academic year or beneficiary type is selected, only disbursements linked to matching applications can be attributed.
    </p>
</form>

