<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\UserController;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// ── Midtrans Webhook (TANPA auth & TANPA CSRF) ────────────────────────────────
// Midtrans server yang panggil ini, bukan user — jadi tidak perlu login & csrf
Route::post('/midtrans/webhook', [MidtransController::class, 'webhook'])
    ->name('midtrans.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// Authenticated Routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.laporan');
        }
        return redirect()->route('kasir.index');
    })->name('dashboard');

    // ── Kasir & Admin ─────────────────────────────────────────────────────────
    Route::middleware('role:kasir,admin')->group(function () {
        Route::get('/kasir',                                        [KasirController::class, 'index'])->name('kasir.index');
        Route::post('/kasir/pesanan',                               [KasirController::class, 'store'])->name('pesanan.store');
        Route::patch('/kasir/pesanan/{pesanan}/status',             [KasirController::class, 'updateStatus'])->name('pesanan.status');
        Route::post('/kasir/pesanan/{pesanan}/bayar-cash',          [KasirController::class, 'bayarCash'])->name('pesanan.bayarCash');
        Route::get('/kasir/riwayat',                                [KasirController::class, 'riwayat'])->name('pesanan.riwayat');

        // Struk — bisa diakses kasir & admin
        Route::get('/pesanan/{pesanan}/struk',                      [KasirController::class, 'struk'])->name('pesanan.struk');

        // Midtrans — generate snap token
        Route::post('/midtrans/token',                              [MidtransController::class, 'getToken'])->name('midtrans.token');
    });

    // ── Admin Only ────────────────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('menu',     MenuController::class);
        Route::resource('user',     UserController::class);

        Route::get('pesanan',                   [PesananController::class, 'index'])->name('pesanan.index');
        Route::get('pesanan/{pesanan}',          [PesananController::class, 'show'])->name('pesanan.show');

        Route::get('laporan',                   [PesananController::class, 'laporan'])->name('laporan');
        Route::get('laporan/cetak-pdf',         [PesananController::class, 'cetakLaporan'])->name('laporan.pdf');
        Route::get('laporan/export-excel',      [PesananController::class, 'exportExcel'])->name('laporan.excel');

        // Struk dari sisi admin
        Route::get('pesanan/{pesanan}/struk',   [PesananController::class, 'cetakStruk'])->name('pesanan.struk');
    });
});

require __DIR__.'/auth.php';