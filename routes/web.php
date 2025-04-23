<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ManageRoomController;
use App\Http\Controllers\RoomManagementController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\RoomListingController;
use App\Http\Controllers\RoomDetailController;
use App\Http\Controllers\LandingPagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResidentApplicationController;
use App\Http\Controllers\GuestDashboardController;
use App\Http\Controllers\ResidentAprovalController;
use App\Http\Controllers\ResidentDashboardController;
use App\Http\Controllers\ResidentRoomInformationController;
use App\Http\Controllers\BillingControlController;
use App\Http\Controllers\BillingManageController;
use App\Http\Controllers\BillingOverviewController;
use App\Http\Controllers\GatewayPaymentController;

Route::get('/', [LandingPagesController::class, 'index']);

// Auth Routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Guest Dashboard Route
Route::get('/dashboard', [GuestDashboardController::class, 'index'])->name('guest.dashboard');

// Resident Dashboard Route (untuk pengguna dengan grant_access 'penghuni kos')
Route::get('/resident/dashboard', [ResidentDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('resident.dashboard');

// Resident Room Information Route (untuk pengguna dengan grant_access 'penghuni kos')
Route::get('/resident/room-information', [ResidentRoomInformationController::class, 'index'])
    ->middleware('auth')
    ->name('resident.room-information');

// Resident Billing Overview Route (untuk pengguna dengan grant_access 'penghuni kos')
Route::get('/resident/billing', [BillingOverviewController::class, 'index'])
    ->middleware('auth')
    ->name('resident.billing-overview');

// Resident Payment Submit Route
Route::post('/resident/billing/payment', [BillingOverviewController::class, 'submitPayment'])
    ->middleware('auth')
    ->name('resident.payment.submit');

// Payment Gateway Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Show payment page
    Route::get('/gateway/payment/{billingId}', [GatewayPaymentController::class, 'showPaymentPage'])->name('gateway.payment.show');

    // Get new snap token
    Route::post('/gateway/payment/get-token', [GatewayPaymentController::class, 'getNewSnapToken'])->name('gateway.payment.get-token');

    // Check payment status
    Route::post('/gateway/payment/check-status', [GatewayPaymentController::class, 'checkPaymentStatus'])->name('gateway.payment.check-status');

    // Process payment
    Route::post('/gateway/payment/process', [GatewayPaymentController::class, 'processPayment'])->name('gateway.payment.process');

    // Cancel transaction
    Route::post('/gateway-payment/cancel-transaction', [GatewayPaymentController::class, 'cancelTransaction'])->name('gateway.payment.cancel');
});

// Midtrans Callback (tidak memerlukan auth)
Route::post('/gateway/payment/callback', [GatewayPaymentController::class, 'paymentCallback'])->name('gateway.payment.callback');

// Room Listing Routes (untuk pengguna)
Route::get('/rooms', [RoomListingController::class, 'index'])->name('anyone.room-listing');
Route::get('/rooms/{id}', [RoomDetailController::class, 'show'])->name('anyone.room-detail');

// Profile Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/print/{userId?}', [ProfileController::class, 'printProfile'])->name('profile.print');

    // Resident Application Routes
    Route::get('/resident-application', [ResidentApplicationController::class, 'index'])->name('resident.application.index');
    Route::post('/resident-application', [ResidentApplicationController::class, 'store'])->name('resident.application.store');
    Route::get('/resident-application/cancel/{id}', [ResidentApplicationController::class, 'cancel'])->name('resident.application.cancel');
});

// Admin Dashboard Route
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('admin.dashboard');

// Rooms Management Routes
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Halaman daftar kamar
    Route::get('/rooms', [RoomManagementController::class, 'index'])->name('admin.room-management');

    // Halaman tambah kamar
    Route::get('/rooms/manage', [ManageRoomController::class, 'create'])->name('admin.manage-room');

    // Halaman edit kamar berdasarkan ID
    Route::get('/rooms/manage/{id}', [ManageRoomController::class, 'edit'])->name('admin.edit-room');

    // Menyimpan kamar baru
    Route::post('/rooms', [ManageRoomController::class, 'store'])->name('admin.store-room');

    // Memperbarui kamar yang ada
    Route::put('/rooms/{id}', [ManageRoomController::class, 'update'])->name('admin.update-room');

    // Menghapus kamar
    Route::delete('/rooms/{id}', [RoomManagementController::class, 'destroy'])->name('admin.delete-room');

    // Menghapus foto kamar
    Route::post('/rooms/delete-photo', [ManageRoomController::class, 'deletePhoto'])->name('admin.delete-photo');

    // Tambahkan route endpoint untuk pemeriksaan nomor kamar
    Route::get('/rooms/check-room-number/{roomNumber}', [ManageRoomController::class, 'checkRoomNumber'])->name('admin.check-room-number');

    // Route untuk Resident Approval
    Route::get('/resident-approval', [ResidentAprovalController::class, 'index'])->middleware(['auth'])->name('admin.resident-approval');
    Route::get('/resident-applications/{id}', [ResidentAprovalController::class, 'show'])->middleware(['auth'])->name('admin.resident-applications.show');
    Route::post('/resident-applications/process', [ResidentAprovalController::class, 'process'])->middleware(['auth'])->name('admin.resident-approval.process');

    // Route untuk Payment Management
    Route::get('/payment-management', function() {
        return view('admin-layouts.payment-management');
    })->name('admin.payment-management');

    // Route untuk Billing Control
    Route::get('/billing', [BillingControlController::class, 'index'])->name('admin.billing.control');
    Route::get('/billing/manage/{residentId}', [BillingControlController::class, 'showDetail'])->name('admin.billing.manage');
    Route::post('/billing/create', [BillingControlController::class, 'createBill'])->name('admin.billing.create');
    Route::put('/billing/{billId}/update', [BillingControlController::class, 'updateBill'])->name('admin.billing.update');
    Route::delete('/billing/{billId}/delete', [BillingControlController::class, 'deleteBill'])->name('admin.billing.delete');
    Route::get('/billing/{billId}/transaction-info', [BillingControlController::class, 'getTransactionInfo'])->name('admin.billing.transaction-info');

    // Route untuk melihat profil pengguna lain
    Route::get('/user/profile/{userId}', [ProfileController::class, 'viewUserProfile'])->name('admin.user.profile');
});

// Password Reset Routes (belum diimplementasikan)
// Untuk mengaktifkan fitur lupa password, tambahkan route berikut:
// Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
// Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
// Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
// Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
