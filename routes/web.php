<?php

use App\Http\Controllers\Admin\ReportAdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\ReportController;

// ============================
// LANDING
// ============================
Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/', [LaptopController::class, 'showLanding'])->name('landing');
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/', [LandingController::class, 'index']);

// ============================
// AUTH
// ============================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================
// AUTH MIDDLEWARE
// ============================
Route::middleware(['auth'])->group(function () {

    // Dashboard (admin & petugas)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,petugas')
        ->name('dashboard');

    // Kelola user (hanya admin)
    Route::resource('users', UserController::class)
        ->middleware('role:admin');

    // Kelola laptop (admin & petugas)
    Route::resource('laptops', LaptopController::class)
        ->middleware('role:admin,petugas');

    // Kelola transaksi (admin & petugas)
    Route::get('/admin/transactions', [TransactionController::class, 'index'])
        ->middleware('role:admin,petugas')
        ->name('admin.transactions');
});

// ============================
// ADMIN ONLY (prefix admin)
// ============================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('users', UserController::class);
});

// ============================
// PROFILE
// ============================
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/delete-photo', [ProfileController::class, 'deletePhoto'])->name('profile.delete-photo'); // Tambahkan ini
});

// ============================
// LAPTOP
// ============================
Route::resource('laptops', LaptopController::class);
Route::get('/laptops/detail', fn() => view('landing.detail'));
Route::get('/laptops/{id}', [LaptopController::class, 'show'])->name('laptops.show');
Route::get('/laptops/brand/{brand}', [LaptopController::class, 'brand'])->name('laptops.brand');

// ============================
// TRANSACTIONS (auth required)
// ============================
Route::middleware('auth')->group(function () {
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
});

Route::middleware(['auth', 'adminOrPetugas'])->group(function () {
    Route::get('/admin/transactions', [TransactionController::class, 'adminIndex'])->name('admin.transactions');
    Route::post('/transactions/{id}/approve', [TransactionController::class, 'approve'])->name('transactions.approve');
    Route::post('/transactions/{id}/reject', [TransactionController::class, 'reject'])->name('transactions.reject');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
});

Route::middleware(['auth', 'adminOrPetugas'])->get('/admin/transactions/{id}/json', function ($id) {
    $trx = \App\Models\Transaction::with('laptop')->findOrFail($id);
    return response()->json($trx);
});

Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store')->middleware('auth');

// ============================
// USER TRANSACTION ROUTES
// ============================
Route::get('/my-transactions', [TransactionController::class, 'userTransactions'])->name('transactions.my');
Route::get('/my-transactions', [TransactionController::class, 'userTransactions'])->name('transactions.my')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/my-transactions', [TransactionController::class, 'userTransactions'])->name('transactions.my');
});

Route::get('/transactions/my', [TransactionController::class, 'userTransactions'])->name('transactions.my');
Route::get('/user/transactions', [TransactionController::class, 'userTransactions'])->name('transactions.userTransactions');

// ============================
// TRANSACTION ACTIONS
// ============================
Route::post('/transactions/start-rental/{id}', [TransactionController::class, 'startRental'])->name('transactions.startRental');
Route::post('/transactions/process-return/{id}', [TransactionController::class, 'processReturn'])->name('transactions.processReturn');
Route::post('/transactions/request-return/{id}', [TransactionController::class, 'requestReturn'])->name('transactions.requestReturn');
Route::post('/transactions/{id}/rate', [TransactionController::class, 'rate'])->name('transactions.rate');
Route::post('/transactions/{id}/finish', [TransactionController::class, 'finish'])->name('transactions.finish');

// ============================
// TRANSACTION RETURN FORMS
// ============================
Route::get('/transactions/return/{id}', [TransactionController::class, 'showReturnForm'])->name('transactions.showReturnForm');
Route::post('/transactions/return/{id}', [TransactionController::class, 'submitReturn'])->name('transactions.submitReturn');
Route::post('/transactions/{id}/return', [TransactionController::class, 'submitReturn'])->name('transactions.submitReturn');
Route::get('/transactions/{id}/return', [TransactionController::class, 'showReturnForm'])->name('transactions.showReturnForm');

// ============================
// FILE ACCESS (KTP)
// ============================
Route::get('/view-ktp/{filename}', function ($filename) {
    $path = storage_path('app/ktp/' . $filename);

    if (!file_exists($path)) {
        abort(404, 'File tidak ditemukan.');
    }

    if (!auth()->check() || !in_array(auth()->user()->role, ['admin', 'petugas'])) {
        abort(403, 'Anda tidak memiliki akses untuk melihat file ini.');
    }

    return response()->file($path);
})->name('view.ktp');

// ============================
// ADMIN DASHBOARD
// ============================
Route::get('/admin', fn() => view('dashboard'))->name('admin.dashboard');

// ============================
// INVOICE
// ============================
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
Route::get('/invoice/{id}', [TransactionController::class, 'invoice'])->name('transactions.invoice');
Route::post('/transactions/store', [TransactionController::class, 'store'])->name('transactions.store');
Route::get('/transactions/{id}/invoice-pdf', [TransactionController::class, 'invoicePdf'])->name('transactions.invoice.pdf');
Route::get('/transactions/{id}/invoice', [TransactionController::class, 'invoice'])->name('transactions.invoice');
Route::get('/transactions/{id}/final-invoice', [TransactionController::class, 'finalInvoice'])->name('transactions.finalInvoice');

// ============================
// QUESTIONS & REVIEWS
// ============================
Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
Route::get('/admin/questions', [QuestionController::class, 'index'])->name('questions.index');
Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])->name('questions.destroy');
Route::get('/admin/laptops/all', [LaptopController::class, 'allLaptops'])->name('laptops.all');
Route::get('/reviews', [LandingController::class, 'reviews'])->name('reviews.index');
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');

// ============================
// AUTH DEFAULT & HOME
// ============================
Auth::routes(['verify' => true]);
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('home');

// ============================
// EMAIL VERIFICATION (Laravel 10)
// ============================
// Email verification
Route::get('/email/verify', [VerificationController::class, 'notice'])
    ->middleware('auth')
    ->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    ->middleware(['signed']) // tidak pakai 'auth', biar bisa klik tanpa login
    ->name('verification.verify');

Route::post('/email/verification-notification', [VerificationController::class, 'resend'])
    ->middleware(['throttle:6,1'])
    ->name('verification.resend');



Route::get('/email/verify', function () {
    return view('auth.verify');
})->name('verification.notice');

Route::post('/questions/{id}/reply', [QuestionController::class, 'reply'])->name('questions.reply');

Route::middleware(['auth'])->group(function () {
    // Halaman laporan user (jika ada)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Simpan laporan dari modal (riwayat transaksi)
    Route::post('/transactions/report', [ReportController::class, 'store'])->name('transactions.report.submit');
});

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin/reports', [ReportAdminController::class, 'index'])->name('admin.reports.index');
    Route::get('/admin/reports/{id}', [ReportAdminController::class, 'show'])->name('admin.reports.show');
    Route::post('/admin/reports/{id}', [ReportAdminController::class, 'update'])->name('admin.reports.update');

    Route::post('/admin/reports/reply/{id}', [ReportAdminController::class, 'reply'])
    ->name('admin.reports.reply');

});

Route::get('/reports/history', [App\Http\Controllers\ReportController::class, 'history'])
    ->name('reports.history');

Route::delete('/admin/reports/{id}', [ReportController::class, 'destroy'])->name('admin.reports.destroy');

Route::delete('/laptops/{id}/delete-photo/{photo}', [LaptopController::class, 'deletePhoto'])
    ->where('photo', '.*');

Route::get('/laptops/{id}', [LaptopController::class, 'show'])->name('laptops.show');
Route::get('/laptops/{id}', [App\Http\Controllers\LaptopController::class, 'show'])->name('laptops.show');

Route::delete('/laptops/{id}/photos/delete/{photo}', [LaptopController::class, 'deletePhoto']);

// Export routes
Route::get('/admin/export/{type}', [App\Http\Controllers\DashboardController::class, 'export'])
    ->middleware(['auth', 'role:admin,petugas'])
    ->name('admin.export');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/ratings', [App\Http\Controllers\Admin\RatingController::class, 'index'])->name('ratings.index');
    Route::get('/ratings/{id}', [App\Http\Controllers\Admin\RatingController::class, 'show'])->name('ratings.show');
    Route::post('/ratings/{id}/reply', [App\Http\Controllers\Admin\RatingController::class, 'reply'])->name('ratings.reply');
    Route::delete('/ratings/{id}', [App\Http\Controllers\Admin\RatingController::class, 'destroy'])->name('ratings.destroy');
});