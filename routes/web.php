<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SurveiPengaduanController;
use Illuminate\Support\Facades\Route;
use App\Models\Route as PelabuhanRoute;
use App\Http\Controllers\DemoBookingController;


// HALAMAN UTAMA (INI YANG PENTING)
Route::get('/', function () {
    $routes = PelabuhanRoute::all(); // ambil dari database
    return view('welcome', compact('routes'));
});

// SEARCH
Route::get('/search', [SearchController::class, 'index'])->name('search');

// KUESIONER / PENGADUAN PENGGUNA
Route::post('/survei-pengaduan', [SurveiPengaduanController::class, 'store'])->name('survei-pengaduan.store');

// DASHBOARD (BREEZE)
// DASHBOARD PELANGGAN - REDIRECT KE HOMEPAGE
Route::get('/dashboard', function () {
    return redirect('/');
})->middleware(['auth'])->name('dashboard');

// PROFILE
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->prefix('pesan-tiket')->name('booking.demo.')->group(function () {
    Route::get('/{schedule}/detail', [DemoBookingController::class, 'detail'])->name('detail');
    Route::post('/{schedule}/detail', [DemoBookingController::class, 'saveDetails'])->middleware('throttle:10,1')->name('detail.save');
    Route::get('/{schedule}/pembayaran', [DemoBookingController::class, 'payment'])->name('payment');
    Route::post('/{schedule}/request', [DemoBookingController::class, 'requestBooking'])->middleware('throttle:5,1')->name('request');
    Route::get('/berhasil/{code}', [DemoBookingController::class, 'receipt'])->name('receipt');
    Route::post('/berhasil/{code}/bayar-demo', [DemoBookingController::class, 'simulatePayment'])->middleware('throttle:5,1')->name('simulate');
});

Route::get('/cek-booking', [DemoBookingController::class, 'lookupForm'])->name('booking.lookup');
Route::post('/cek-booking', [DemoBookingController::class, 'lookupSearch'])->middleware('throttle:6,1')->name('booking.lookup.search');
Route::get('/cek-booking/{code}', [DemoBookingController::class, 'lookupShow'])->middleware('throttle:20,1')->name('booking.lookup.show');
Route::get('/cek-booking/{code}/print', [DemoBookingController::class, 'printTicket'])->middleware('throttle:12,1')->name('booking.lookup.print');



require __DIR__.'/auth.php';