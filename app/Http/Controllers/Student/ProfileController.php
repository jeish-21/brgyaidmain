<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\StudentProfile;

class ProfileController extends Controller
{
    /**
     * Ipakita ang form para i-edit ang profile ng estudyante.
     */
    public function edit(): View
    {
        $profile = auth()->user()->studentProfile ?? new StudentProfile();

        return view('student.profile.edit-crud', compact('profile'));
    }

    /**
     * I-update ang profile sa database.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:500'],
            'school_name' => ['required', 'string', 'max:255'],
            'gpa' => ['nullable', 'string', 'max:10'],
        ]);

        $user = auth()->user();

        $user->studentProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return redirect()->route('student.dashboard')
            ->with('success', 'Profile updated successfully! You can now apply for scholarships.');
    }

    public function destroy(): RedirectResponse
    {
        auth()->user()->studentProfile()->delete();

        return redirect()->route('student.profile')
            ->with('success', 'Profile details deleted successfully.');
    }
}