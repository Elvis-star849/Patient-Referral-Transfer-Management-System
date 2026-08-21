<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\BedController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ReferralDocumentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\WardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::match(['get', 'post'], '/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/search', SearchController::class)->name('search');

    Route::get('/patients/{patient}/history', [PatientController::class, 'history'])->name('patients.history');
    Route::resource('patients', PatientController::class)->except(['destroy']);

    Route::get('/admissions/{admission}/discharge', [AdmissionController::class, 'dischargeForm'])->name('admissions.discharge');
    Route::post('/admissions/{admission}/discharge', [AdmissionController::class, 'discharge'])->name('admissions.discharge.store');
    Route::resource('admissions', AdmissionController::class)->except(['edit', 'update', 'destroy']);

    Route::get('/transfers/incoming', [TransferController::class, 'incoming'])->name('transfers.incoming');
    Route::get('/transfers/outgoing', [TransferController::class, 'outgoing'])->name('transfers.outgoing');
    Route::get('/transfers/{transfer}/history', [TransferController::class, 'history'])->name('transfers.history');
    Route::post('/transfers/{transfer}/accept', [TransferController::class, 'accept'])->name('transfers.accept');
    Route::post('/transfers/{transfer}/decline', [TransferController::class, 'decline'])->name('transfers.decline');
    Route::post('/transfers/{transfer}/request-info', [TransferController::class, 'requestInfo'])->name('transfers.request-info');
    Route::post('/transfers/{transfer}/ready', [TransferController::class, 'ready'])->name('transfers.ready');
    Route::post('/transfers/{transfer}/transit', [TransferController::class, 'transit'])->name('transfers.transit');
    Route::post('/transfers/{transfer}/complete', [TransferController::class, 'complete'])->name('transfers.complete');
    Route::resource('transfers', TransferController::class)->except(['edit', 'update', 'destroy']);

    Route::get('/referrals/incoming', [ReferralController::class, 'incoming'])->name('referrals.incoming');
    Route::get('/referrals/outgoing', [ReferralController::class, 'outgoing'])->name('referrals.outgoing');
    Route::get('/referrals/{referral}/history', [ReferralController::class, 'history'])->name('referrals.history');
    Route::post('/referrals/{referral}/submit', [ReferralController::class, 'submit'])->name('referrals.submit');
    Route::post('/referrals/{referral}/accept', [ReferralController::class, 'accept'])->name('referrals.accept');
    Route::post('/referrals/{referral}/reject', [ReferralController::class, 'reject'])->name('referrals.reject');
    Route::post('/referrals/{referral}/request-info', [ReferralController::class, 'requestInfo'])->name('referrals.request-info');
    Route::post('/referrals/{referral}/advance', [ReferralController::class, 'advance'])->name('referrals.advance');
    Route::get('/referral-documents/{document}', [ReferralDocumentController::class, 'show'])->name('referral-documents.show');
    Route::resource('referrals', ReferralController::class)->except(['destroy']);

    Route::resource('departments', DepartmentController::class)->only(['index', 'show']);
    Route::resource('wards', WardController::class)->except(['destroy']);
    Route::get('/beds/{bed}/status', [BedController::class, 'show'])->name('beds.status');
    Route::post('/beds/{bed}/status', [BedController::class, 'updateStatus'])->name('beds.status.update');
    Route::resource('beds', BedController::class)->only(['index', 'show']);

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/referrals', [ReportController::class, 'referrals'])->name('referrals');
        Route::get('/transfers', [ReportController::class, 'transfers'])->name('transfers');
        Route::get('/bed-occupancy', [ReportController::class, 'beds'])->name('beds');
        Route::get('/patients', [ReportController::class, 'patients'])->name('patients');
        Route::get('/facilities', [ReportController::class, 'facilities'])->name('facilities');
    });

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::get('/settings/general', [SettingController::class, 'general'])->name('settings.general');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->except(['show', 'destroy']);
    Route::resource('roles', RoleController::class)->only(['index', 'edit', 'update']);
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
