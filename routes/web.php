<?php

use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WisataController;
use App\Models\Wisata;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $wisata = Schema::hasTable('wisatas') ? Wisata::latest()->get() : collect();

    return view('home', compact('wisata'));
})->name('home');

Route::get('/destinasi/{slug}', [DestinasiController::class, 'show'])->name('destination');

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    $wisata = Schema::hasTable('wisatas') ? Wisata::latest()->limit(3)->get() : collect();

    return view('dashboard', compact('wisata'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified', 'is_admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/destinasi/{wisata:slug}/pesan', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/destinasi/{wisata:slug}/pesan', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/pesanan-saya', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/pesanan/{booking}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/pesanan/{booking}/bayar', [PaymentController::class, 'show'])->name('bookings.payment');

    Route::resource('wisata', WisataController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/payments/midtrans/callback', [PaymentController::class, 'callback'])->name('payments.midtrans.callback');

Route::middleware(['auth', 'verified', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pesanan', [AdminBookingController::class, 'index'])->name('bookings.index');
});

require __DIR__.'/auth.php';
