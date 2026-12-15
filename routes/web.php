<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Single Page Design)
Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::post('/lapor', [PublicController::class, 'storeReport'])
    ->middleware('throttle:5,1')
    ->name('public.report.store');
Route::get('/lacak', [PublicController::class, 'trackReport'])->name('public.report.track');
Route::post('/hubungi-kami', [PublicController::class, 'storeContact'])
    ->middleware('throttle:5,1')
    ->name('public.contact.store');

// Autentikasi Internal
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/login/2fa', [AuthController::class, 'show2fa'])->name('login.2fa');
Route::post('/login/2fa', [AuthController::class, 'verify2fa'])->name('login.2fa.verify');
Route::post('/login/2fa/resend', [AuthController::class, 'resend2fa'])->name('login.2fa.resend');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Panel Internal (Backoffice)
Route::prefix('admin')->name('admin.')->middleware(['auth', CheckRole::class])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('/laporan/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::post('/laporan/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.status');
    Route::delete('/laporan/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
    Route::get('/lampiran/{attachment}/download', [ReportController::class, 'downloadAttachment'])->name('attachments.download');

    // Modul khusus Admin & Superadmin
    Route::middleware(CheckRole::class . ':superadmin,admin')->group(function () {
        // Manajemen Konten (FAQ & Kontak)
        Route::get('/konten/faq', [\App\Http\Controllers\Admin\ContentController::class, 'faqs'])->name('content.faqs');
        Route::post('/konten/faq', [\App\Http\Controllers\Admin\ContentController::class, 'storeFaq'])->name('content.faqs.store');
        Route::put('/konten/faq/{faq}', [\App\Http\Controllers\Admin\ContentController::class, 'updateFaq'])->name('content.faqs.update');
        Route::delete('/konten/faq/{faq}', [\App\Http\Controllers\Admin\ContentController::class, 'destroyFaq'])->name('content.faqs.destroy');

        Route::get('/konten/kontak', [\App\Http\Controllers\Admin\ContentController::class, 'contact'])->name('content.contact');
        Route::put('/konten/kontak', [\App\Http\Controllers\Admin\ContentController::class, 'updateContact'])->name('content.contact.update');

        // Manajemen Pesan (Template Email & Status + Pengaturan SMTP Gmail)
        Route::get('/pesan', [\App\Http\Controllers\Admin\MessageTemplateController::class, 'index'])->name('messages.index');
        Route::put('/pesan/mail-settings', [\App\Http\Controllers\Admin\MessageTemplateController::class, 'updateMailSettings'])->name('messages.mail-settings');
        Route::put('/pesan/{template}', [\App\Http\Controllers\Admin\MessageTemplateController::class, 'update'])->name('messages.update');

        // Master OPD
        Route::get('/opd', [\App\Http\Controllers\Admin\OpdController::class, 'index'])->name('opds.index');
        Route::post('/opd', [\App\Http\Controllers\Admin\OpdController::class, 'store'])->name('opds.store');
        Route::put('/opd/{opd}', [\App\Http\Controllers\Admin\OpdController::class, 'update'])->name('opds.update');
        Route::delete('/opd/{opd}', [\App\Http\Controllers\Admin\OpdController::class, 'destroy'])->name('opds.destroy');

        // Manajemen Pengguna & Role
        Route::get('/pengguna', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/role/{role}/toggle', [\App\Http\Controllers\Admin\UserController::class, 'toggleRole'])->name('roles.toggle');
    });
});
