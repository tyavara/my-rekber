<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\TransactionCreate;
use App\Livewire\TransactionRoom;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN DEPAN
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// 2. DASHBOARD USER
Route::get('/dashboard', function () {
    // Ambil transaksi dimana user bertindak sebagai pembeli ATAU penjual
    // Menggunakan 'with' agar query lebih cepat (Eager Loading)
    $transactions = Transaction::with(['buyer', 'seller'])
        ->where('buyer_id', Auth::id())
        ->orWhere('seller_id', Auth::id())
        ->latest()
        ->get();

    return view('dashboard', compact('transactions'));
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. FITUR TRANSAKSI (LIVEWIRE)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // A. Form Buat Transaksi Baru (Urutan ini penting, taruh diatas {code})
    Route::get('/transaction/create', TransactionCreate::class)
        ->name('transaction.create');

    // B. Room Transaksi / Chat / Upload Bukti
    Route::get('/transaction/{code}', TransactionRoom::class)
        ->name('transaction.room');

});

// 4. PROFILE ROUTES (Bawaan Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';