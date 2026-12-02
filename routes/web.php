<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventSettingController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\InvitationController;
use App\Http\Controllers\Admin\OfficerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\Officer\DashboardController as OfficerDashboardController;
use App\Http\Controllers\Officer\HistoryController;
use App\Http\Controllers\Public\InvitationController as PublicInvitationController;
use App\Http\Controllers\Public\RsvpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicInvitationController::class, 'general'])->name('home');
Route::get('/invitation/{token}', [PublicInvitationController::class, 'show'])
    ->whereAlphaNumeric('token')
    ->name('invitation.show');
Route::get('/invitation/{token}/qr', [PublicInvitationController::class, 'qrCode'])
    ->whereAlphaNumeric('token')
    ->name('invitation.qr');
Route::get('/invitation/{token}/qr/download', [PublicInvitationController::class, 'downloadQr'])
    ->whereAlphaNumeric('token')
    ->name('invitation.qr.download');
Route::post('/invitation/{token}/rsvp', [RsvpController::class, 'store'])
    ->whereAlphaNumeric('token')
    ->middleware('throttle:30,1')
    ->name('invitation.rsvp');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin,officer'])->group(function (): void {
    Route::post('/checkin/validate', [CheckInController::class, 'validateToken'])->name('checkin.validate');
    Route::post('/checkin', [CheckInController::class, 'store'])->name('checkin.store');
    Route::get('/checkin/stats', [CheckInController::class, 'stats'])->name('checkin.stats');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/scan', [AdminDashboardController::class, 'scan'])->name('scan.index');

    Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
    Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
    Route::post('/guests/bulk', [GuestController::class, 'bulk'])->name('guests.bulk');
    Route::get('/guests/{guest}', [GuestController::class, 'show'])->name('guests.show');
    Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
    Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');
    Route::get('/guests/{guest}/qr', [GuestController::class, 'qrCode'])->name('guests.qr');
    Route::get('/guests/{guest}/qr/download', [GuestController::class, 'downloadQr'])->name('guests.qr.download');
    Route::post('/guests/{guest}/qr/regenerate', [GuestController::class, 'regenerateQr'])->name('guests.qr.regenerate');

    Route::get('/invitations', [InvitationController::class, 'index'])->name('invitations.index');
    Route::post('/invitations/{guest}/send', [InvitationController::class, 'send'])->name('invitations.send');
    Route::post('/invitations/bulk-send', [InvitationController::class, 'bulkSend'])->name('invitations.bulk-send');
    Route::post('/invitations/{invitation}/cancel', [InvitationController::class, 'cancel'])->name('invitations.cancel');
    Route::post('/invitations/{invitation}/reactivate', [InvitationController::class, 'reactivate'])->name('invitations.reactivate');
    Route::get('/email-logs', [InvitationController::class, 'emailLogs'])->name('email-logs.index');

    Route::get('/officers', [OfficerController::class, 'index'])->name('officers.index');
    Route::post('/officers', [OfficerController::class, 'store'])->name('officers.store');
    Route::put('/officers/{user}', [OfficerController::class, 'update'])->name('officers.update');
    Route::delete('/officers/{user}', [OfficerController::class, 'destroy'])->name('officers.destroy');
    Route::post('/officers/{user}/toggle', [OfficerController::class, 'toggle'])->name('officers.toggle');

    Route::get('/event', [EventSettingController::class, 'edit'])->name('event.edit');
    Route::put('/event', [EventSettingController::class, 'update'])->name('event.update');
    Route::post('/event/photos', [EventSettingController::class, 'storePhoto'])->name('event.photos.store');
    Route::delete('/event/photos/{photo}', [EventSettingController::class, 'destroyPhoto'])->name('event.photos.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/activity', [ActivityController::class, 'index'])->name('activity.index');
});

Route::put('/account/password', [AccountController::class, 'updatePassword'])
    ->middleware('auth')
    ->name('password.update');

Route::middleware(['auth', 'role:officer'])->prefix('officer')->name('officer.')->group(function (): void {
    Route::get('/dashboard', [OfficerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/scan', [OfficerDashboardController::class, 'scan'])->name('scan.index');
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
});
