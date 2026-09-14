<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\WishController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\PasswordController;

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\GuestGeneratorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// File static fallback untuk folder uploads & storage (menjamin gambar langsung tampil 100% tanpa 404)
Route::get('/uploads/{path}', function ($path) {
    $filePath = public_path('uploads/' . $path);
    if (file_exists($filePath)) {
        return response()->file($filePath);
    }
    $storagePath = storage_path('app/public/' . $path);
    if (file_exists($storagePath)) {
        return response()->file($storagePath);
    }
    abort(404);
})->where('path', '.*');

Route::get('/storage/{path}', function ($path) {
    $storagePath = storage_path('app/public/' . $path);
    if (file_exists($storagePath)) {
        return response()->file($storagePath);
    }
    $publicPath = public_path('uploads/' . $path);
    if (file_exists($publicPath)) {
        return response()->file($publicPath);
    }
    abort(404);
})->where('path', '.*');

// Halaman Publik: Generator Tamu & Link Undangan (Mendukung Multi-Client / Slug Acara)
Route::prefix('generator')->name('generator.')->group(function () {
    Route::get('/{slug?}', [GuestGeneratorController::class, 'index'])->name('index');
    Route::post('/single/{slug?}', [GuestGeneratorController::class, 'generateSingle'])->name('single');
    Route::post('/batch/{slug?}', [GuestGeneratorController::class, 'generateBatch'])->name('batch');
    Route::get('/template/{slug?}', [GuestGeneratorController::class, 'downloadTemplate'])->name('template');
    Route::get('/export/{slug?}', [GuestGeneratorController::class, 'exportCsv'])->name('export');
    Route::delete('/guest/{guest}', [GuestGeneratorController::class, 'destroy'])->name('destroy');
});

// Autentikasi Admin (Login & Logout)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Panel Admin (Dilindungi Middleware Auth)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen Acara / Klien (Multi-Client)
    Route::resource('events', EventController::class);

    // Tamu Undangan (Guests)
    Route::resource('guests', GuestController::class);
    Route::patch('guests/{guest}/status', [GuestController::class, 'updateStatus'])->name('guests.status');

    // Ucapan & Doa (Wishes)
    Route::get('wishes', [WishController::class, 'index'])->name('wishes.index');
    Route::delete('wishes/{wish}', [WishController::class, 'destroy'])->name('wishes.destroy');
    Route::patch('wishes/{wish}/toggle', [WishController::class, 'toggleApproval'])->name('wishes.toggle');

    // Pengaturan & Studio Builder Desain Undangan (Event Settings)
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('settings/quick-expiry', [SettingController::class, 'quickExpiryAction'])->name('settings.quick_expiry');

    // Keamanan & Ganti Password Admin
    Route::get('password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::put('profile', [PasswordController::class, 'updateProfile'])->name('profile.update');
});

// Halaman Utama Undangan Pengunjung (Publik) & Undangan Khusus Acara via Slug
Route::get('/', [InvitationController::class, 'index'])->name('invitation.index');
Route::post('/wish', [InvitationController::class, 'sendWish'])->name('invitation.wish');
Route::get('/{slug}', [InvitationController::class, 'index'])->name('invitation.slug')->where('slug', '^(?!admin|generator|login|logout|api|_debugbar).*$');
Route::post('/{slug}/wish', [InvitationController::class, 'sendWish'])->name('invitation.slug.wish')->where('slug', '^(?!admin|generator|login|logout|api|_debugbar).*$');

