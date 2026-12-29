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
        [
            'name' => 'Repsol Moto 4T',
            'brand' => 'Repsol',
            'image' => 'images/oli-6.png',
            'description' => 'Oli mesin motor dengan teknologi pelumasan untuk menjaga performa mesin.',
            'price' => 65000,
            'stock' => 10,
        ],
        [
            'name' => 'Suzuki ECSTAR 4T',
            'brand' => 'Suzuki',
            'image' => 'images/oli-7.png',
            'description' => 'Oli mesin untuk sepeda motor Suzuki dengan perlindungan terhadap keausan.',
            'price' => 60000,
            'stock' => 10,
        ],
        [
            'name' => 'Pertamina Enduro 4T',
            'brand' => 'Pertamina',
            'image' => 'images/oli-8.png',
            'description' => 'Oli mesin motor yang membantu menjaga kebersihan dan performa mesin.',
            'price' => 55000,
            'stock' => 10,
        ],
        [
            'name' => 'TOP 1 HP',
            'brand' => 'TOP 1',
            'image' => 'images/oli-9.png',
            'description' => 'Oli motor untuk membantu memberikan perlindungan dan pelumasan mesin.',
            'price' => 58000,
            'stock' => 10,
        ],
        [
            'name' => 'Liqui Moly 4T',
            'brand' => 'Liqui Moly',
            'image' => 'images/oli-10.png',
            'description' => 'Oli mesin motor dengan formula untuk mendukung kinerja dan perlindungan mesin.',
            'price' => 85000,
            'stock' => 10,
        ],
    ];

    return view('kategori.oli', compact('products'));

})->name('kategori.oli');

// ===============================
// KATEGORI BAN MOTOR
// ===============================

Route::get('/kategori/ban', function () {

    $products = [
        [
            'name' => 'IRC NR91',
            'brand' => 'IRC',
            'price' => 185000,
            'stock' => 15,
            'description' => 'Ban motor untuk penggunaan sehari-hari dengan desain nyaman.',
            'image' => 'images/ban1.png',
        ],
        [
            'name' => 'Michelin Pilot Street',
            'brand' => 'Michelin',
            'price' => 325000,
            'stock' => 12,
            'description' => 'Ban motor dengan daya cengkeram dan stabilitas yang baik.',
            'image' => 'images/ban2.png',
        ],
        [
            'name' => 'FDR Sport XR Evo',
            'brand' => 'FDR',
            'price' => 215000,
            'stock' => 10,
            'description' => 'Ban motor dengan desain sporty untuk kebutuhan berkendara.',
            'image' => 'images/ban3.png',
        ],
        [
            'name' => 'Aspira Premio Sportivo',
            'brand' => 'Aspira',
            'price' => 195000,
            'stock' => 18,
            'description' => 'Ban motor dengan kenyamanan untuk aktivitas harian.',
            'image' => 'images/ban4.png',
        ],
        [
            'name' => 'Pirelli Diablo Rosso Sport',
            'brand' => 'Pirelli',
            'price' => 450000,
            'stock' => 8,
            'description' => 'Ban sporty yang mendukung pengendalian motor.',
            'image' => 'images/ban5.png',
        ],
    ];

    return view('kategori.ban', compact('products'));

})->middleware('auth')->name('kategori.ban');

Route::get('/kategori/aki', function () {

    $products = [
        [
            'name' => 'GS Astra GTZ5S',
            'brand' => 'GS Astra',
            'price' => 275000,
            'stock' => 15,
            'description' => 'Aki motor berkualitas dengan daya tahan lama.',
            'image' => 'images/aki1.png',
        ],
        [
            'name' => 'Yuasa YTZ5S',
            'brand' => 'Yuasa',
            'price' => 290000,
            'stock' => 12,
            'description' => 'Aki motor dengan performa maksimal.',
            'image' => 'images/aki2.png',
        ],
        [
            'name' => 'Aspira MF GTZ5S',
            'brand' => 'Aspira',
            'price' => 245000,
            'stock' => 10,
            'description' => 'Aki motor berkualitas dan praktis.',
            'image' => 'images/aki3.png',
        ],
        [
            'name' => 'Federal Battery FTZ5S',
            'brand' => 'Federal',
            'price' => 260000,
            'stock' => 18,
            'description' => 'Aki motor untuk kebutuhan kelistrikan.',
            'image' => 'images/aki4.png',
        ],
        [
            'name' => 'Bosch S5',
            'brand' => 'Bosch',
            'price' => 320000,
            'stock' => 8,
            'description' => 'Aki berkualitas dengan performa optimal.',
            'image' => 'images/aki5.png',
        ],
    ];

    return view('kategori.aki', compact('products'));

})->middleware('auth')->name('kategori.aki');


Route::get('/kategori/busi', function () {

    $products = [
        [
            'name' => 'NGK DPR7EA-9',
            'brand' => 'NGK',
            'price' => 65000,
            'stock' => 20,
            'description' => 'Busi berkualitas tinggi untuk performa kendaraan maksimal.',
            'image' => 'images/busi1.png',
        ],
        [
            'name' => 'Denso U27ESR-N',
            'brand' => 'Denso',
            'price' => 70000,
            'stock' => 15,
            'description' => 'Busi iridium dengan pembakaran lebih sempurna.',
            'image' => 'images/busi2.png',
        ],
        [
            'name' => 'Bosch FR7DCX+',
            'brand' => 'Bosch',
            'price' => 75000,
            'stock' => 12,
            'description' => 'Busi premium untuk performa kendaraan optimal.',
            'image' => 'images/busi3.png',
        ],
        [
            'name' => 'Champion RA6HC',
            'brand' => 'Champion',
            'price' => 60000,
            'stock' => 18,
            'description' => 'Busi andal dengan daya tahan lama.',
            'image' => 'images/busi4.png',
        ],
        [
            'name' => 'Yamaha CR7E',
            'brand' => 'Yamaha',
            'price' => 68000,
            'stock' => 14,
            'description' => 'Busi untuk kebutuhan kendaraan Yamaha.',
            'image' => 'images/busi5.png',
        ],
    ];

    return view('kategori.busi', compact('products'));

})->middleware('auth')->name('kategori.busi');

        // ===============================
        // KATEGORI LAMPU MOTOR
        // ===============================

        Route::get('/kategori/lampu', function () {

            $products = [
                [
                    'name' => 'Lampu Motor LED',
                    'brand' => 'LED',
                    'price' => 40000,
                    'stock' => 10,
                    'description' => 'Lampu LED terang dan hemat energi.',
                    'image' => 'images/lampu1.png',
                ],
                [
                    'name' => 'Lampu LED H4',
                    'brand' => 'LED H4',
                    'price' => 55000,
                    'stock' => 8,
                    'description' => 'Penerangan putih untuk perjalanan malam.',
                    'image' => 'images/lampu2.png',
                ],
                [
                    'name' => 'Lampu Projector',
                    'brand' => 'Projector',
                    'price' => 85000,
                    'stock' => 5,
                    'description' => 'Pencahayaan fokus dan lebih modern.',
                    'image' => 'images/lampu3.png',
                ],
                [
                    'name' => 'Lampu Halogen',
                    'brand' => 'Halogen',
                    'price' => 25000,
                    'stock' => 12,
                    'description' => 'Lampu motor dengan cahaya standar.',
                    'image' => 'images/lampu4.png',
                ],
                [
                    'name' => 'Lampu Belakang LED',
                    'brand' => 'LED',
                    'price' => 35000,
                    'stock' => 7,
                    'description' => 'Lampu belakang dengan cahaya terang.',
                    'image' => 'images/lampu5.png',
                ],
            ];

            return view('kategori.lampu', compact('products'));

        })->middleware('auth')->name('kategori.lampu');

        // ===============================
        // KATEGORI SHOCKBREAKER MOTOR
        // ===============================

        Route::get('/kategori/shockbreaker', function () {

            $products = [
                [
                    'name' => 'Shockbreaker Honda Beat',
                    'brand' => 'Honda',
                    'price' => 125000,
                    'stock' => 15,
                    'description' => 'Shockbreaker untuk Honda Beat dengan kenyamanan dan kestabilan berkendara.',
                    'image' => 'images/shockbreaker.png',
                ],
                [
                    'name' => 'Shockbreaker Yamaha Mio',
                    'brand' => 'Yamaha',
                    'price' => 135000,
                    'stock' => 12,
                    'description' => 'Shockbreaker untuk Yamaha Mio dengan kualitas yang baik.',
                    'image' => 'images/shockbreaker2.png',
                ],
                [
                    'name' => 'Shockbreaker Honda Vario',
                    'brand' => 'Honda',
                    'price' => 145000,
                    'stock' => 10,
                    'description' => 'Shockbreaker untuk Honda Vario untuk mendukung kenyamanan perjalanan.',
                    'image' => 'images/shockbreaker3.png',
                ],
                [
                    'name' => 'Shockbreaker Yamaha NMAX',
                    'brand' => 'Yamaha',
                    'price' => 250000,
                    'stock' => 8,
                    'description' => 'Shockbreaker untuk Yamaha NMAX dengan desain kokoh.',
                    'image' => 'images/shockbreaker4.png',
                ],
                [
                    'name' => 'Shockbreaker Universal',
                    'brand' => 'Universal',
                    'price' => 175000,
                    'stock' => 10,
                    'description' => 'Shockbreaker universal untuk beberapa jenis motor.',
                    'image' => 'images/shockbreaker5.png',
                ],
            ];

            return view('kategori.shockbreaker', compact('products'));

        })->middleware('auth')->name('kategori.shockbreaker');

        // ===============================
        // KATEGORI KAMPAS REM MOTOR
        // ===============================

        Route::get('/kategori/kampasrem', function () {

            $products = [
                [
                    'name' => 'Kampas Rem Cakram',
                    'brand' => 'Honda Vario',
                    'price' => 55000,
                    'stock' => 20,
                    'description' => 'Kampas rem cakram untuk pengereman yang optimal dan responsif.',
                    'image' => 'images/kampas-rem.png',
                ],
                [
                    'name' => 'Kampas Rem Tromol',
                    'brand' => 'Yamaha',
                    'price' => 35000,
                    'stock' => 18,
                    'description' => 'Kampas rem tromol dengan bentuk sepatu rem melengkung.',
                    'image' => 'images/kampasrem2.png',
                ],
                [
                    'name' => 'Kampas Rem Ceramic',
                    'brand' => 'Universal',
                    'price' => 65000,
                    'stock' => 12,
                    'description' => 'Kampas rem berbahan ceramic untuk pengereman yang nyaman.',
                    'image' => 'images/kampasrem3.png',
                ],
                [
                    'name' => 'Kampas Rem Semi Metallic',
                    'brand' => 'Universal',
                    'price' => 55000,
                    'stock' => 15,
                    'description' => 'Kampas rem dengan campuran material logam dan bahan gesek.',
                    'image' => 'images/kampasrem4.png',
                ],
                [
                    'name' => 'Kampas Rem Universal',
                    'brand' => 'Universal',
                    'price' => 40000,
                    'stock' => 10,
                    'description' => 'Kampas rem untuk berbagai tipe motor sesuai ukuran dan kecocokan.',
                    'image' => 'images/kampasrem5.png',
                ],
            ];

            return view('kategori.kampasrem', compact('products'));

        })->middleware('auth')->name('kategori.kampasrem');
