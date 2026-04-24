<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; // <-- Cukup tambahkan baris ini saja di sini

Route::get('/', function () {
    return view('welcome');
});

// --- Kode rute Login & Register di bawahnya ---
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    // ... dan seterusnya ...