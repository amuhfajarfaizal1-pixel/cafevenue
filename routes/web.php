<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\PortalAuthController;
use App\Http\Controllers\CafeOwnerController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC / BEFORE LOGIN ====================
Route::get('/', [PublicController::class, 'landing'])->name('landing');
Route::get('/venues', [PublicController::class, 'catalog'])->name('venues.index');
Route::get('/cafes/{cafe}', [PublicController::class, 'showCafe'])->name('cafes.show');
Route::get('/venues/{area}', [PublicController::class, 'showVenue'])->name('venues.show');
Route::get('/offline', [PublicController::class, 'offline'])->name('offline');

// ==================== SEPARATE ROLE AUTH PORTALS ====================
// 1. Portal Khusus Penyelenggara (Organizer)
Route::get('/login', [PortalAuthController::class, 'showOrganizerLogin'])->name('login');
Route::post('/login', [PortalAuthController::class, 'loginOrganizer'])->name('organizer.login.submit');
Route::get('/register', [PortalAuthController::class, 'showOrganizerRegister'])->name('register');
Route::post('/register', [PortalAuthController::class, 'registerOrganizer'])->name('organizer.register.submit');

// 2. Portal Khusus Pemilik / Pengelola Cafe
Route::get('/cafe/login', [PortalAuthController::class, 'showCafeLogin'])->name('cafe.login');
Route::post('/cafe/login', [PortalAuthController::class, 'loginCafe'])->name('cafe.login.submit');
Route::get('/cafe/register', [PortalAuthController::class, 'showCafeRegister'])->name('cafe.register');
Route::post('/cafe/register', [PortalAuthController::class, 'registerCafe'])->name('cafe.register.submit');

// 3. Portal Khusus Admin Platform (Terpisah, tanpa registrasi publik)
Route::get('/admin/login', [PortalAuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [PortalAuthController::class, 'loginAdmin'])->name('admin.login.submit');

Route::post('/logout', [PortalAuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==================== MEDIA / BUKTI TRANSFER AMAN ====================
Route::get('/media/cafe-photo/{filename}', [MediaController::class, 'showCafePhoto'])->name('media.cafe-photo');
Route::middleware('auth')->group(function () {
    Route::get('/media/payment-proof/{payment}', [MediaController::class, 'showPaymentProof'])->name('media.payment-proof');
    Route::get('/media/refund-proof/{booking}', [MediaController::class, 'showRefundProof'])->name('media.refund-proof');
    Route::post('/notifications/read', [OrganizerController::class, 'markNotificationsRead'])->name('notifications.read');
});

// ==================== DASHBOARD PENYELENGGARA ====================
Route::middleware(['auth', 'role:organizer'])->prefix('penyelenggara')->name('organizer.')->group(function () {
    Route::get('/dashboard', [OrganizerController::class, 'dashboard'])->name('dashboard');
    Route::get('/venues', [OrganizerController::class, 'venues'])->name('venues');
    Route::post('/venues/{area}/book', [OrganizerController::class, 'storeBooking'])->name('bookings.store');
    Route::post('/venues/{area}/message', [OrganizerController::class, 'sendMessage'])->name('messages.store');

    Route::get('/bookings', [OrganizerController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{booking}/payment', [OrganizerController::class, 'uploadPayment'])->name('bookings.payment');
    Route::post('/bookings/{booking}/cancel', [OrganizerController::class, 'requestCancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/review', [OrganizerController::class, 'storeReview'])->name('bookings.review');

    Route::get('/templat', [OrganizerController::class, 'templates'])->name('templates');
    Route::get('/templat/{template}/download', [OrganizerController::class, 'downloadTemplate'])->name('templates.download');
    Route::post('/laporan', [OrganizerController::class, 'storeReport'])->name('reports.store');
});

// ==================== DASHBOARD PEMILIK / PENGELOLA CAFE ====================
Route::middleware(['auth', 'role:cafe_owner'])->prefix('cafe')->name('cafe.')->group(function () {
    Route::get('/dashboard', [CafeOwnerController::class, 'dashboard'])->name('dashboard');

    Route::get('/kelola', [CafeOwnerController::class, 'cafes'])->name('cafes');
    Route::post('/kelola', [CafeOwnerController::class, 'storeCafe'])->name('cafes.store');
    Route::put('/kelola/{cafe}', [CafeOwnerController::class, 'updateCafe'])->name('cafes.update');

    Route::post('/kelola/{cafe}/area', [CafeOwnerController::class, 'storeArea'])->name('areas.store');
    Route::put('/area/{area}', [CafeOwnerController::class, 'updateArea'])->name('areas.update');
    Route::delete('/area/{area}', [CafeOwnerController::class, 'deleteArea'])->name('areas.delete');

    Route::post('/kelola/{cafe}/menu', [CafeOwnerController::class, 'storeMenu'])->name('menus.store');
    Route::delete('/menu/{menu}', [CafeOwnerController::class, 'deleteMenu'])->name('menus.delete');

    Route::get('/bookings', [CafeOwnerController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{booking}/approve', [CafeOwnerController::class, 'approveBooking'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [CafeOwnerController::class, 'rejectBooking'])->name('bookings.reject');
    Route::post('/bookings/{booking}/payment-valid', [CafeOwnerController::class, 'verifyPaymentValid'])->name('bookings.payment-valid');
    Route::post('/bookings/{booking}/payment-invalid', [CafeOwnerController::class, 'verifyPaymentInvalid'])->name('bookings.payment-invalid');
    Route::post('/bookings/{booking}/refund', [CafeOwnerController::class, 'processRefund'])->name('bookings.refund');
    Route::post('/bookings/{booking}/complete', [CafeOwnerController::class, 'completeBooking'])->name('bookings.complete');

    Route::get('/kalender', [CafeOwnerController::class, 'calendar'])->name('calendar');
    Route::post('/kalender/{area}/toggle-block', [CafeOwnerController::class, 'toggleBlock'])->name('calendar.toggle-block');

    Route::get('/pesan', [CafeOwnerController::class, 'messages'])->name('messages');
    Route::post('/pesan/{message}/reply', [CafeOwnerController::class, 'replyMessage'])->name('messages.reply');
    Route::post('/laporan', [CafeOwnerController::class, 'storeReport'])->name('reports.store');
});

// ==================== DASHBOARD ADMIN PLATFORM (CRUD LENGKAP) ====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Cafe & Verifikasi
    Route::get('/cafes', [AdminController::class, 'cafes'])->name('cafes');
    Route::post('/cafes', [AdminController::class, 'storeCafe'])->name('cafes.store');
    Route::put('/cafes/{cafe}', [AdminController::class, 'updateCafe'])->name('cafes.update');
    Route::post('/cafes/{cafe}/verify', [AdminController::class, 'verifyCafe'])->name('cafes.verify');
    Route::post('/cafes/{cafe}/toggle', [AdminController::class, 'toggleCafeStatus'])->name('cafes.toggle');
    Route::delete('/cafes/{cafe}', [AdminController::class, 'destroyCafe'])->name('cafes.destroy');

    // CRUD Akun Pengguna
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // CRUD Data Master (Kategori, Tipe Area, Fasilitas)
    Route::get('/master', [AdminController::class, 'masters'])->name('masters');
    Route::post('/master/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/master/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/master/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    Route::post('/master/area-types', [AdminController::class, 'storeAreaType'])->name('area-types.store');
    Route::put('/master/area-types/{areaType}', [AdminController::class, 'updateAreaType'])->name('area-types.update');
    Route::delete('/master/area-types/{areaType}', [AdminController::class, 'destroyAreaType'])->name('area-types.destroy');

    Route::post('/master/facilities', [AdminController::class, 'storeFacility'])->name('facilities.store');
    Route::put('/master/facilities/{facility}', [AdminController::class, 'updateFacility'])->name('facilities.update');
    Route::delete('/master/facilities/{facility}', [AdminController::class, 'destroyFacility'])->name('facilities.destroy');

    // CRUD Templat Proposal
    Route::get('/templat', [AdminController::class, 'templates'])->name('templates');
    Route::post('/templat', [AdminController::class, 'storeTemplate'])->name('templates.store');
    Route::put('/templat/{template}', [AdminController::class, 'updateTemplate'])->name('templates.update');
    Route::delete('/templat/{template}', [AdminController::class, 'destroyTemplate'])->name('templates.destroy');

    // Moderasi Ulasan
    Route::get('/ulasan', [AdminController::class, 'reviews'])->name('reviews');
    Route::post('/ulasan/{review}/toggle', [AdminController::class, 'toggleReviewVisibility'])->name('reviews.toggle');
    Route::delete('/ulasan/{review}', [AdminController::class, 'destroyReview'])->name('reviews.destroy');

    // Monitoring Transaksi, Laporan & Audit Log
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports');
    Route::put('/laporan/{report}', [AdminController::class, 'updateReport'])->name('reports.update');
    Route::delete('/laporan/{report}', [AdminController::class, 'destroyReport'])->name('reports.destroy');
    Route::get('/audit-log', [AdminController::class, 'auditLogs'])->name('audit-logs');
});
