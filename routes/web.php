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

Route::get('/kategori/oli', function () {

    $products = [
        [
            'name' => 'Honda AHM MPX 2',
            'brand' => 'Honda',
            'price' => 55000,
            'stock' => 50,
            'description' => 'Oli mesin untuk motor Honda matic.',
            'image' => 'images/oli-1.png',
        ],
        [
            'name' => 'Yamalube 4T',
            'brand' => 'Yamaha',
            'price' => 48000,
            'stock' => 40,
            'description' => 'Pelumas mesin untuk motor Yamaha.',
            'image' => 'images/oli-2.png',
        ],
        [
            'name' => 'Shell Advance 4T',
            'brand' => 'Shell',
            'price' => 65000,
            'stock' => 35,
            'description' => 'Pelumas untuk menjaga performa mesin.',
            'image' => 'images/oli-3.png',
        ],
        [
            'name' => 'Motul 7100 4T',
            'brand' => 'Motul',
            'price' => 95000,
            'stock' => 25,
            'description' => 'Pelumas premium untuk performa mesin.',
            'image' => 'images/oli-4.png',
        ],
        [
            'name' => 'Castrol Power1 4T',
            'brand' => 'Castrol',
            'price' => 70000,
            'stock' => 30,
            'description' => 'Oli mesin untuk perlindungan dan performa.',
            'image' => 'images/oli-5.png',
        ],
    ];

    return view('kategori.oli', compact('products'));

})->name('kategori.oli');