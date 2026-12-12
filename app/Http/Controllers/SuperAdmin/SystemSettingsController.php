<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Barangay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SystemSettingsController extends Controller
{
    public function edit(): View
    {
        return view('superadmin.settings.sys-set', [
            'barangays' => Barangay::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:barangays,name'],
            'address' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:50'],
        ]);

        Barangay::create($validated);
        AuditLog::record('created', 'barangays', 'Barangay '.$validated['name'].' added to the system.');

        return redirect()->route('superadmin.settings.sys-set')
            ->with('success', 'Barangay added.');
    }

    public function update(Request $request, Barangay $barangay): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('barangays', 'name')->ignore($barangay->id)],
            'address' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:50'],
        ]);

        $previousName = $barangay->name;
        $barangay->update($validated);
        AuditLog::record('updated', 'barangays', 'Barangay '.$previousName.' profile updated.');

        return redirect()->route('superadmin.settings.sys-set')
            ->with('success', 'Barangay details saved.');
    }
}
