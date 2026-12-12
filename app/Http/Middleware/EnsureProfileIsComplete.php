<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileIsComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Check if student profile exists and has required contact/personal info filled out
        if ($user && $user->role === 'student') {
            $profile = $user->studentProfile;
            if (!$profile || empty($profile->contact_number) || empty($profile->address)) {
                return redirect()->route('student.profile.edit')
                    ->with('warning', 'Please complete your profile details before submitting an application.');
            }
        }

        return $next($request);
    }
}