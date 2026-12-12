<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\BudgetTransaction;
use App\Models\Interview;
use App\Models\PasswordResetApproval;
use App\Models\Scholarship;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('superadmin.layouts.app', function ($view): void {
            $pendingPasswordResetApprovals = auth()->check() && auth()->user()->role === 'superadmin'
                ? PasswordResetApproval::where('status', 'pending')->count()
                : 0;

            $view->with('pendingPasswordResetApprovals', $pendingPasswordResetApprovals);
        });

        View::composer('student.partials.topbar', function ($view): void {
            $user = auth()->user();
            if (! $user || $user->role !== 'student') {
                $view->with([
                    'studentNotifications' => collect(),
                    'unreadStudentNotificationCount' => 0,
                ]);

                return;
            }

            $view->with([
                'studentNotifications' => $user->notifications()->latest()->limit(8)->get(),
                'unreadStudentNotificationCount' => $user->unreadNotifications()->count(),
            ]);
        });

        foreach ([
            Application::class => 'applications',
            Scholarship::class => 'scholarships',
            BudgetTransaction::class => 'budget',
            Announcement::class => 'announcements',
            Interview::class => 'interviews',
        ] as $modelClass => $module) {
            $modelClass::created(fn (Model $model) => AuditLog::record(
                'created',
                $module,
                class_basename($model).' #'.$model->getKey().' created.'
            ));
            $modelClass::updated(fn (Model $model) => AuditLog::record(
                'updated',
                $module,
                class_basename($model).' #'.$model->getKey().' updated.'
            ));
            $modelClass::deleted(fn (Model $model) => AuditLog::record(
                'deleted',
                $module,
                class_basename($model).' #'.$model->getKey().' deleted.'
            ));
        }

        User::created(fn (User $user) => AuditLog::record(
            'created',
            'users',
            'User account '.$user->name.' (#'.$user->getKey().') created.'
        ));
        User::updated(function (User $user): void {
            if ($user->wasChanged(['role', 'is_active', 'name', 'email'])) {
                AuditLog::record(
                    'updated',
                    'users',
                    'User account '.$user->name.' (#'.$user->getKey().') updated.'
                );
            }
        });
        User::deleted(fn (User $user) => AuditLog::record(
            'deleted',
            'users',
            'User account '.$user->name.' (#'.$user->getKey().') deleted.'
        ));
    }
}
