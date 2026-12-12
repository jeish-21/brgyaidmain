<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Barangay;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    /**
     * Ipakita ang Registration Form view.
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register', [
            'barangays' => Barangay::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * I-proseso ang pagrehistro ng bagong user (student).
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'barangay_id' => ['required', 'integer', Rule::exists('barangays', 'id')->where('is_active', true)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'barangay_id' => $validated['barangay_id'],
        ]);
        $user->forceFill([
            'is_active' => false,
            'registration_status' => User::REGISTRATION_PENDING,
        ])->save();

        return redirect()->route('login')
            ->with('success', 'Registration submitted. Your account is pending Super Admin approval. You can sign in after it is activated.');
    }
}
