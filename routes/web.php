<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\WhatsappTemplateController;
use App\Http\Controllers\Admin\WishController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\GuestGeneratorController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// File static fallback untuk folder uploads & storage (menjamin gambar langsung tampil 100% tanpa 404)
Route::get('/uploads/{path}', function ($path) {
    $filePath = public_path('uploads/'.$path);
    if (file_exists($filePath)) {
        return response()->file($filePath);
    }
    $storagePath = storage_path('app/public/'.$path);
    if (file_exists($storagePath)) {
        return response()->file($storagePath);
    }
    abort(404);
})->where('path', '.*');

Route::get('/storage/{path}', function ($path) {
    $storagePath = storage_path('app/public/'.$path);
    if (file_exists($storagePath)) {
        return response()->file($storagePath);
    }
    $publicPath = public_path('uploads/'.$path);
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
    Route::get('/generator/{slug}', [GuestGeneratorController::class, 'index'])->name('generator.index');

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

    // Manajemen Paket Harga & Halaman Promosi
    Route::get('pricing', [PricingController::class, 'index'])->name('pricing.index');
    Route::post('pricing/settings', [PricingController::class, 'updateSettings'])->name('pricing.settings');
    Route::post('pricing/packages', [PricingController::class, 'storePackage'])->name('pricing.packages.store');
    Route::put('pricing/packages/{package}', [PricingController::class, 'updatePackage'])->name('pricing.packages.update');
    Route::delete('pricing/packages/{package}', [PricingController::class, 'destroyPackage'])->name('pricing.packages.destroy');

    // Moderasi Testimoni & Ulasan Klien
    Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::post('testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::put('testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
    Route::patch('testimonials/{testimonial}/toggle-approval', [TestimonialController::class, 'toggleApproval'])->name('testimonials.toggle_approval');
    Route::patch('testimonials/{testimonial}/toggle-featured', [TestimonialController::class, 'toggleFeatured'])->name('testimonials.toggle_featured');

    // Template Pesan WhatsApp Pemesanan (Khusus Admin)
    Route::get('whatsapp-template', [WhatsappTemplateController::class, 'index'])->name('whatsapp-template.index');
    Route::post('whatsapp-template', [WhatsappTemplateController::class, 'update'])->name('whatsapp-template.update');
    Route::post('whatsapp-template/reset', [WhatsappTemplateController::class, 'reset'])->name('whatsapp-template.reset');
});

// Halaman Utama: Buka localhost (/) langsung ke Halaman Promosi & Pricing
Route::get('/', [InvitationController::class, 'pricing'])->name('home');
Route::get('/pricing', [InvitationController::class, 'pricing'])->name('pricing');
Route::post('/pricing/testimonial', [InvitationController::class, 'submitTestimonial'])->name('pricing.testimonial');
Route::get('/harga', [InvitationController::class, 'pricing'])->name('pricing.harga');
Route::get('/promo', [InvitationController::class, 'pricing'])->name('pricing.promo');
Route::get('/paket', [InvitationController::class, 'pricing'])->name('pricing.paket');

// Halaman Undangan Pernikahan (Demo, Pratinjau & Slug Acara Klien)
Route::get('/demo', [InvitationController::class, 'index'])->name('invitation.demo');
Route::get('/undangan/{slug?}', [InvitationController::class, 'index'])->name('invitation.undangan');
Route::post('/wish', [InvitationController::class, 'sendWish'])->name('invitation.wish');
Route::get('/{slug}', [InvitationController::class, 'index'])->name('invitation.slug')->where('slug', '^(?!admin|generator|login|logout|pricing|harga|promo|paket|demo|undangan|api|_debugbar).*$');
Route::post('/{slug}/wish', [InvitationController::class, 'sendWish'])->name('invitation.slug.wish')->where('slug', '^(?!admin|generator|login|logout|pricing|harga|promo|paket|demo|undangan|api|_debugbar).*$');
