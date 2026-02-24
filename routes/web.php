<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicInfoController;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\PemesananSayaController;
use App\Http\Controllers\PembayaranController;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminJalurController;
use App\Http\Controllers\AdminPemesananController;
use App\Http\Controllers\AdminRedeemController;
use App\Http\Controllers\AdminMonitoringController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\ChatController;



Route::get('/', [HomeController::class, 'index'])->name('home');

// publik
Route::get('/jalur', [PublicInfoController::class, 'jalurIndex'])->name('jalur.index');
Route::get('/hari-ini', [PublicInfoController::class, 'hariIni'])->name('hari_ini.index');

// auth (tanpa breeze)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginProses'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'registerProses'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// user (tanpa dashboard)
Route::middleware('auth')->group(function () {
    Route::get('/booking/syarat', [BookingController::class, 'syarat'])->name('booking.syarat');

    Route::get('/booking/form', [BookingController::class, 'form'])->name('booking.form');
    Route::post('/booking/form', [BookingController::class, 'postForm'])->name('booking.form.post');

    Route::get('/booking/pendaki', [BookingController::class, 'pendaki'])->name('booking.pendaki');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');

    Route::get('/pemesanan', [PemesananSayaController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{pemesanan}', [PemesananSayaController::class, 'show'])->name('pemesanan.show');

    Route::get('/pemesanan/{pemesanan}/bayar', [PembayaranController::class, 'form'])->name('pemesanan.bayar');
    Route::post('/pemesanan/{pemesanan}/bayar', [PembayaranController::class, 'submit'])->name('pemesanan.bayar.submit');

    // Chat routes for user
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{chat}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{chat}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
});

// admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('/jalur', AdminJalurController::class);

    Route::get('/pemesanan', [AdminPemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{pemesanan}', [AdminPemesananController::class, 'show'])->name('pemesanan.show');
    Route::put('/pemesanan/{pemesanan}/approve', [AdminPemesananController::class, 'approve'])->name('pemesanan.approve');
    Route::put('/pemesanan/{pemesanan}/reject', [AdminPemesananController::class, 'reject'])->name('pemesanan.reject');

    Route::get('/redeem', [AdminRedeemController::class, 'form'])->name('redeem.form');
    Route::post('/redeem', [AdminRedeemController::class, 'submit'])->name('redeem.submit');

    Route::get('/monitoring', [AdminMonitoringController::class, 'index'])->name('monitoring.index');
    Route::put('/monitoring/{pemesanan}/kembali', [AdminMonitoringController::class, 'markKembali'])->name('monitoring.kembali');

    // Admin chat routes
    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{chat}', [AdminChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{chat}/send', [AdminChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/{chat}/close', [AdminChatController::class, 'closeChat'])->name('chat.close');
    Route::get('/chat/unread/count', [AdminChatController::class, 'getUnreadCount'])->name('chat.unread.count');
});
