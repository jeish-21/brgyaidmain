<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ApplicationReviewController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BudgetController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentVerificationController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\InterviewController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\RenewalController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScholarshipController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\StaffAccessRequestController as PublicStaffAccessRequestController;
use App\Http\Controllers\Student\ApplicationController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\InterviewScheduleController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\StatusController;
use App\Http\Controllers\Student\StudentNotificationController;
use App\Http\Controllers\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\SuperAdmin\PasswordResetApprovalController;
use App\Http\Controllers\SuperAdmin\SearchController as SuperAdminSearchController;
use App\Http\Controllers\SuperAdmin\StaffAccessRequestController;
use App\Http\Controllers\SuperAdmin\SystemSettingsController;
use App\Http\Controllers\SuperAdmin\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    if ($user->role === 'superadmin') {
        return redirect()->route('superadmin.dashboard');
    }

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'student') {
        return redirect()->route('student.dashboard');
    }

    abort(403);

});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->middleware('throttle:5,1');

    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register'])->middleware('throttle:5,1');
    Route::get('staff/request', [PublicStaffAccessRequestController::class, 'create'])->name('staff.request.create');
    Route::post('staff/request', [PublicStaffAccessRequestController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('staff.request.store');

    Route::get('forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'requestApproval'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

Route::post('logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// SUPER ADMIN ROUTES
Route::prefix('superadmin')->name('superadmin.')->middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/applications/export', [ApplicationReviewController::class, 'export'])
        ->name('applications.export');
    Route::get('/applications', [ApplicationReviewController::class, 'index'])
        ->name('applications.index');
    Route::get('/search', [SuperAdminSearchController::class, 'index'])->name('search');
    Route::get('/password-reset-requests', [PasswordResetApprovalController::class, 'index'])
        ->name('password-reset-requests.index');
    Route::patch('/password-reset-requests/{passwordResetApproval}/approve', [PasswordResetApprovalController::class, 'approve'])
        ->name('password-reset-requests.approve');
    Route::patch('/password-reset-requests/{passwordResetApproval}/reject', [PasswordResetApprovalController::class, 'reject'])
        ->name('password-reset-requests.reject');

    Route::get('/admin-verification', [StaffAccessRequestController::class, 'index'])
        ->name('adminverification.verification');
    Route::get('/staff-access-requests/{staffAccessRequest}/proof', [StaffAccessRequestController::class, 'proof'])
        ->name('staff-access-requests.proof');
    Route::patch('/staff-access-requests/{staffAccessRequest}/approve', [StaffAccessRequestController::class, 'approve'])
        ->name('staff-access-requests.approve');
    Route::patch('/staff-access-requests/{staffAccessRequest}/reject', [StaffAccessRequestController::class, 'reject'])
        ->name('staff-access-requests.reject');

    Route::get('/user-management', [UserManagementController::class, 'index'])->name('user.user');
    Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.role.update');
    Route::patch('/users/{user}/status', [UserManagementController::class, 'toggleStatus'])->name('users.status.toggle');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

    Route::get('/system-audit', [AuditLogController::class, 'superadminIndex'])->name('systemaudit.system');

    Route::get('/system-settings', [SystemSettingsController::class, 'edit'])->name('settings.sys-set');
    Route::post('/barangays', [SystemSettingsController::class, 'store'])->name('barangays.store');
    Route::put('/barangays/{barangay}', [SystemSettingsController::class, 'update'])->name('barangays.update');

});

/*
| Student Routes
|--------------------------------------------------------------------------
*/
Route::prefix('student')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [StudentNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [StudentNotificationController::class, 'markAllRead'])
        ->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [StudentNotificationController::class, 'read'])
        ->whereUuid('notification')
        ->name('notifications.read');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/applications/editsched', [InterviewScheduleController::class, 'index'])->name('applications.editsched');
    Route::post('/interviews/book', [InterviewScheduleController::class, 'store'])->name('interviews.book');

    // Applications Routes
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/scholarships/available', [ApplicationController::class, 'availableScholarships'])->name('scholarships.available');
    Route::get('/applications/status', [StatusController::class, 'index'])->name('applications.status');
    Route::get('/applications/upload-id', [ApplicationController::class, 'uploadIdLatest'])->name('applications.upload-id');
    Route::get('/applications/create', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications/{application}/edit', [ApplicationController::class, 'edit'])->name('applications.edit');
    Route::get('/applications/{application}/valid-id', [ApplicationController::class, 'editValidId'])->name('applications.valid-id.edit');
    Route::post('/applications/{application}/valid-id', [ApplicationController::class, 'updateValidId'])->name('applications.valid-id.update');
    Route::get('/applications/{application}/valid-id/download', [ApplicationController::class, 'downloadValidId'])->name('applications.valid-id.download');
    Route::get('/applications/{application}/documents/{index}', [ApplicationController::class, 'downloadDocument'])->whereNumber('index')->name('applications.documents.download');
    Route::put('/applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');

    Route::get('/announcements', [AnnouncementController::class, 'publicIndex'])->name('announcements');

    Route::get('/status', [StatusController::class, 'index'])->name('status.index');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Main Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/bargy', [DashboardController::class, 'showApplicantDetails'])
        ->name('dashboard.bargy');

    Route::get('/reports/post-audit', fn () => redirect('/admin/reports'))
        ->name('dashboard.gene');

    // Budget Route (Fixed position and naming)
    Route::get('/budget', [BudgetController::class, 'index'])->name('budget.index');

    // Record Allotment Update
    Route::get('/budget/allotment/create', [BudgetController::class, 'createAllotment'])
        ->name('budget.allotment.create');

    // Release Milestone Disbursement
    Route::get('/budget/milestone/create', [BudgetController::class, 'createMilestone'])
        ->name('budget.milestone.create');
    Route::get('/budget/disbursement/create', [BudgetController::class, 'createDisbursement'])
        ->name('budget.disbursement.create');
    Route::post('/budget/milestone/release', [BudgetController::class, 'releaseMilestones'])
        ->name('budget.milestone.release');
    Route::post('/budget/allotment', [BudgetController::class, 'storeAllotment'])
        ->name('budget.allotment.store');
    Route::post('/budget/milestone', [BudgetController::class, 'storeMilestone'])
        ->name('budget.milestone.store');
    Route::post('/budget/compliance/{application}/reminder', [BudgetController::class, 'sendComplianceReminder'])
        ->whereNumber('application')->name('budget.compliance.reminder');
    Route::post('/budget/compliance/{application}/document', [BudgetController::class, 'uploadComplianceDocument'])
        ->whereNumber('application')->name('budget.compliance.document');
    Route::post('/budget/safeguard-requests', [BudgetController::class, 'storeSafeguardRequest'])
        ->name('budget.safeguards.store');
    Route::post('/budget/safeguard-requests/{safeguardRequest}/resolve', [BudgetController::class, 'resolveSafeguardRequest'])
        ->whereNumber('safeguardRequest')->name('budget.safeguards.resolve');
    Route::post('/budget/program-cap', [BudgetController::class, 'setProgramCap'])
        ->name('budget.cap.store');
    Route::post('/budget/{budgetTransaction}/schedule', [BudgetController::class, 'manageScheduledRelease'])
        ->whereNumber('budgetTransaction')->name('budget.schedule');
    Route::get('/budget/export', [BudgetController::class, 'export'])
        ->name('budget.export');
    Route::get('/budget/post-audit-report', [BudgetController::class, 'postAuditReport'])
        ->name('budget.post-audit-report');
    Route::get('/budget/{budgetTransaction}/voucher', [BudgetController::class, 'voucher'])
        ->whereNumber('budgetTransaction')->name('budget.voucher');
    Route::get('/budget/{budgetTransaction}/document', [BudgetController::class, 'downloadSupportingDocument'])
        ->whereNumber('budgetTransaction')->name('budget.document');
    Route::post('/budget/{budgetTransaction}/re-audit', [BudgetController::class, 'flagForAudit'])
        ->whereNumber('budgetTransaction')->name('budget.re-audit');
    Route::post('/budget/{budgetTransaction}/complete', [BudgetController::class, 'completeRelease'])
        ->whereNumber('budgetTransaction')->name('budget.complete');
    Route::get('/budget/{budgetTransaction}', [BudgetController::class, 'show'])
        ->whereNumber('budgetTransaction')->name('budget.show');
    Route::get('/budget/{budgetTransaction}/edit', [BudgetController::class, 'edit'])
        ->whereNumber('budgetTransaction')->name('budget.edit');
    Route::put('/budget/{budgetTransaction}', [BudgetController::class, 'update'])
        ->whereNumber('budgetTransaction')->name('budget.update');
    Route::delete('/budget/{budgetTransaction}', [BudgetController::class, 'destroy'])
        ->whereNumber('budgetTransaction')->name('budget.destroy');

    Route::get('/budget/block/block', [BudgetController::class, 'block'])
        ->name('budget.block.block');

    Route::get('/budget/limit/limit', [BudgetController::class, 'limit'])
        ->name('budget.limit.limit');

    // New Routes for Batch 3 and Skills Training Releases
    Route::get('/budget/batch3/index', [BudgetController::class, 'batch3Index'])->name('budget.batch3.index');
    Route::get('/budget/skills/index', [BudgetController::class, 'skillsIndex'])->name('budget.skills.index');

    // Audit Logs Route
    Route::get('/audit/export', [AuditLogController::class, 'export'])
        ->name('audit.export');
    Route::get('/audit', [AuditLogController::class, 'index'])
        ->name('audit.index');

    Route::get('/reports/masterlist', [ReportController::class, 'masterlist'])->name('reports.masterlist');
    Route::post('/reports/export', [ExportController::class, 'generateCsv'])->name('reports.export');
    Route::post('/reports/post-audit', [ExportController::class, 'generatePostAuditReport'])->name('reports.post-audit');
    Route::get('/reports/exports/{reportExport}/download', [ExportController::class, 'downloadExport'])
        ->whereNumber('reportExport')->name('reports.exports.download');
    Route::post('/reports/applications/{application}/renewals', [RenewalController::class, 'storeRenewal'])
        ->whereNumber('application')->name('reports.renewals.store');
    Route::patch('/reports/renewals/{renewal}', [RenewalController::class, 'updateRenewal'])
        ->whereNumber('renewal')->name('reports.renewals.update');
    Route::get('/reports/renewals/{renewal}/grade-document', [RenewalController::class, 'downloadRenewalDocument'])
        ->whereNumber('renewal')->name('reports.renewals.document');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/total-disbursed', [ReportController::class, 'totalDisbursed'])->name('reports.total');
    Route::get('/reports/active-scholars', [ReportController::class, 'activeScholars'])->name('reports.active');
    Route::get('/reports/average-gwa', [ReportController::class, 'gwaAnalysis'])->name('reports.gwa');
    Route::get('/reports/renewal-renew', [ReportController::class, 'renewalAnalysis'])->name('reports.renew');

    Route::get('/settings', [SettingController::class, 'config'])->name('settings.config');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/settings/{section}', [SettingController::class, 'saveSection'])->whereIn('section', ['general', 'cycle', 'review', 'notifications'])->name('settings.section.update');
    Route::get('/settings/cycle', [SettingController::class, 'cycleDefaults'])->name('settings.cycle');
    Route::get('/settings/review', [SettingController::class, 'reviewRules'])->name('settings.review');
    Route::get('/settings/notif', [SettingController::class, 'notifications'])->name('settings.notif');
    Route::get('/settings/role', [SettingController::class, 'roles'])->name('settings.role');
    Route::get('/settings/system', [SettingController::class, 'systemLogs'])->name('settings.system');

    // Upcoming Panel Interviews
    Route::get('/upcoming', [InterviewController::class, 'index'])->name('dashboard.upcoming');

    Route::prefix('document-verification')->name('document-verification.')->group(function () {
        Route::get('/certi', [DocumentVerificationController::class, 'index'])->name('certi');
        Route::get('/brg', [DocumentVerificationController::class, 'index'])->name('brg');
        Route::get('/report', [DocumentVerificationController::class, 'index'])->name('report');
        Route::get('/applications/{application}/documents/{index}/preview', [DocumentVerificationController::class, 'previewSupportingDocument'])
            ->whereNumber('index')->name('documents.preview');
        Route::get('/applications/{application}/valid-id/preview', [DocumentVerificationController::class, 'previewValidId'])
            ->name('valid-id.preview');
        Route::post('/applications/{application}/review', [DocumentVerificationController::class, 'updateReview'])
            ->name('review');
    });

    Route::get('/interviews/configure', [InterviewController::class, 'create'])->name('interviews.configure');
    Route::post('/interviews/{interview}/applications/{application}/evaluation', [InterviewController::class, 'saveEvaluation'])
        ->name('interviews.evaluation');
    Route::post('/interviews/{interview}/applications/{application}/reschedule', [InterviewController::class, 'reschedule'])
        ->name('interviews.reschedule');
    Route::resource('interviews', InterviewController::class)->except(['show']);
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Main Dashboard Sub-pages
    Route::get('/dashboard/pending', [DashboardController::class, 'pending'])->name('dashboard.pending');
    Route::get('/dashboard/total', [DashboardController::class, 'total'])->name('dashboard.total');
    Route::get('/dashboard/approve', [DashboardController::class, 'approve'])->name('dashboard.approve');

    Route::get('/dashboard/interview', [DashboardController::class, 'interview'])->name('dashboard.interview');
    Route::get('/dashboard/qualified', [DashboardController::class, 'qualified'])->name('dashboard.qualified');
    Route::get('/dashboard/flag', [DashboardController::class, 'flag'])->name('dashboard.flag');
    Route::get('/dashboard/allocated', [DashboardController::class, 'allocated'])->name('dashboard.allocated');
    Route::get('/dashboard/request', [DashboardController::class, 'request'])->name('dashboard.request');

    Route::get('/dashboard/edit-schedule', [DashboardController::class, 'editSchedule'])
        ->name('dashboard.editsched');

    // Applications Management Routes
    Route::get('/applications/export', [ApplicationReviewController::class, 'export'])->name('applications.export');
    Route::resource('applications', ApplicationReviewController::class);
    Route::patch('/applications/{application}/status', [ApplicationReviewController::class, 'updateStatus'])->name('applications.status.update');
    Route::get('/applications/{application}/documents/{index}', [ApplicationReviewController::class, 'downloadDocument'])->whereNumber('index')->name('applications.documents.download');
    Route::get('/applications/{application}/valid-id', [ApplicationReviewController::class, 'downloadValidId'])->name('applications.valid-id.download');

    // Resource Controller for Scholarships
    Route::resource('scholarships', ScholarshipController::class);
});
