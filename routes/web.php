<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ForgotPasswordController;
use App\Models\Transaksi;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/forget-password', function() {
    return view('auth.forget');
})->name('forgot-password');

Route::get('/login', fn () => view('auth.login'))->name('login');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth', 'role:admin'])->group(function () {
    
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Route::get('/dashboard', [DashboardController::class, 'chart'])->name('chart');
    // kategori
    Route::get('/kategori', [CategoriesController::class, 'view'])->name('kategori.view');
    Route::post('/kategori', [CategoriesController::class, 'create'])->name('kategori');
    Route::put('/kategori/{id}', [CategoriesController::class, 'update'])->name('kategori.update');
    Route::patch('/kategori/{id}/toggle', [CategoriesController::class, 'toggle'])->name('kategori.toggle');
    Route::delete('/kategori/{id}/delete', [CategoriesController::class, 'delete'])->name('kategori.delete');
    // menu
    Route::get('/menu', [MenuController::class, 'view'])->name('menu');
    Route::post('/menu', [MenuController::class, 'store'])->name('menu');
    Route::patch('/menu/{id}/toggle', [MenuController::class, 'toggle'])->name('menu.toggle');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}/delete', [MenuController::class, 'delete'])->name('menu.delete');
    // accounts
    Route::get('/user', [AuthController::class, 'view'])->name('user');
    Route::post('/user', [AuthController::class, 'create'])->name('user');
    Route::put('/user/{user}', [AuthController::class, 'update'])->name('user.update');
    Route::put('/user/{user}/status', [AuthController::class, 'status'])->name('toggle.status');

    // laporan admin
    Route::get('laporan.index', [LaporanController::class, 'index'])->name('laporan_admin');
    Route::get('laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
});


Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/kasir', [PesanController::class, 'view'])->name('kasir');
    Route::post('/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');

    Route::get('laporan', [LaporanController::class, 'view'])->name('laporan');
    Route::get('/transaksi/{id}', [LaporanController::class, 'detail']);

    // admin dashboard
    });


Route::get('/test-email', function () {
Mail::raw('Tes Email Laravel', function ($message) {
    $message->to('emailtujuan@gmail.com')
            ->subject('Tes SMTP');
});
    return 'Email berhasil dikirim';
});

Route::post('/forgot-password/send-otp',[ForgotPasswordController::class, 'sendOtp'])->name('forgot-password.send-otp');

// verifikasi otp
Route::get('/verify-otp', [ForgotPasswordController::class, 'showVerifyOtpForm'])
    ->name('otp.form');
Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])
    ->name('otp.verify');

// reset
Route::get('/reset-password', function () {

    if (
        !session()->has('reset_user_id') ||
        !session()->has('otp_verified')
    ) {
        return redirect()->route('forgot.password');
    }
    return view('auth.reset-password');})->name('password.reset.form');

Route::post(
    '/reset-password',
    [ForgotPasswordController::class, 'updatePassword']
)->name('password.reset.update');

Route::get('/test-qris', [TransaksiController::class, 'testQris']);


// for testing
Route::get('/test-callback', function () {
    return 'callback ready';
});


Route::get('/test-paid/{kode}', function ($kode) {

    $transaksi = App\Models\Transaksi::where(
        'kode_transaksi',
        $kode
    )->first();

    if (!$transaksi) {
        return 'Transaksi tidak ditemukan';
    }

    $transaksi->update([
        'status_pembayaran' => 'paid'
    ]);

    return 'Status berhasil diubah menjadi paid';
});

Route::post('/midtrans/callback', [TransaksiController::class, 'callback']);

Route::get('/transaksi/status/{id}', [TransaksiController::class, 'status']);
Route::patch('/transaksi/cancel/{id}', [TransaksiController::class, 'cancel'])->name('transaksi.cancel');


Route::get('/transaksi/{id}/receipt', [TransaksiController::class, 'receipt']);


Route::post('/forgot-password/resend-otp', [ForgotPasswordController::class, 'resendOtp'])
    ->name('password.resendOtp');