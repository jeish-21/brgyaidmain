<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentNotificationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        return view('student.notifications.index', [
            'notifications' => $user->notifications()->latest()->paginate(20),
            'hasUnread' => $user->unreadNotifications()->exists(),
        ]);
    }

    public function read(string $notification): RedirectResponse
    {
        $userNotification = auth()->user()->notifications()
            ->whereKey($notification)
            ->firstOrFail();

        $userNotification->markAsRead();
        $actionUrl = $userNotification->data['action_url'] ?? null;

        if (is_string($actionUrl) && str_starts_with($actionUrl, '/') && ! str_starts_with($actionUrl, '//')) {
            return redirect($actionUrl);
        }

        return redirect()->route('student.notifications.index');
    }

    public function markAllRead(): RedirectResponse
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
