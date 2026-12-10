<?php

use Illuminate\Http\Request; // <--- TAMBAHAN BARU (1)
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return view('home');
});

// Login dan Register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.process');
});

// <--- TAMBAHAN BARU (2): Update Profil
Route::put('/profile', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . Auth::id(),
    ]);

    /** @var \App\Models\User $user */
    $user = Auth::user();
    $user->update([
        'name' => $request->name,
        'email' => $request->email,
    ]);

    return redirect('/#profil')->with('success', 'Profil berhasil diperbarui!');
})->middleware('auth')->name('profile.update');
// <--- BATAS TAMBAHAN BARU

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard admin
Route::get('/admin', function () {
    if (Auth::user()->role !== 'admin') {
        abort(403);
    }

    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

Route::get('/keranjang', function () {
    return view('keranjang');
})->name('keranjang');