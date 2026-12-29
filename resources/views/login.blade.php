
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Bengkel Nyonya Ahwei</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="login-page">


    <!-- NAVBAR -->
    <header class="navbar">

        <a href="{{ url('/') }}" class="brand">
            <img src="{{ asset('images/profile nyonya ahwei.png') }}"
                alt="Logo Bengkel Nyonya Ahwei"
                class="brand-logo">

            <div>
                <h2>Bengkel Nyonya Ahwei</h2>
                <p>Servis Motor &amp; Spare Part</p>
            </div>
        </a>

        <nav class="nav-menu">
            <a href="{{ url('/#home') }}">Beranda</a>
            <a href="{{ url('/#layanan') }}">Layanan</a>
            <a href="{{ url('/#sparepart') }}">Spare Part</a>
            <a href="{{ url('/#booking') }}">Booking</a>
            <a href="{{ url('/#tentang') }}">Tentang</a>
        </nav>

        <div class="nav-actions">

            <a href="{{ url('/#sparepart') }}" class="search-btn">
                ⌕ Cari spare part...
            </a>

            <a href="{{ route('keranjang') }}" class="cart-link">
                🛒
                <span id="cart-count">0</span>
            </a>

            @auth
                <a href="#profil" class="login-btn">
                    ♟ {{ Auth::user()->name }}
                </a>
            @else
                <a href="{{ route('login') }}" class="login-btn">
                    ♟ Login / Daftar
                </a>
            @endauth

        </div>

    </header>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- ILUSTRASI KIRI -->
        <section class="illustration">
        <img src="{{ asset('images/nyonya-ahwei-login-visual.jpg') }}"
        alt="Nyonya Ahwei">
        </section>

        <!-- FORM LOGIN -->
        <section class="form-area">

            <div class="login-card">

                <a href="{{ url('/') }}" class="back">
                    ← Kembali ke Beranda
                </a>

                <div class="form-heading">

                    <div class="user-icon">♙</div>

                    <div>
                        <h1>Selamat Datang!</h1>
                        <p>Silakan login ke akun kamu.</p>
                    </div>

                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="input-group">
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="✉   Masukkan email"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <input
                            type="password"
                            name="password"
                            placeholder="🔒   Masukkan password"
                            required
                        >
                    </div>

                    @if ($errors->any())
                        <p style="color: #a20f46; font-size: 12px; margin-bottom: 10px;">
                            {{ $errors->first() }}
                        </p>
                    @endif

                    <button type="submit" class="btn-login">
                        Login
                    </button>

                </form>

                <div class="separator">
                    atau
                </div>

                <p class="switch">
                    Belum punya akun?
                    <a href="{{ route('register') }}">
                        Daftar sekarang
                    </a>
                </p>

            </div>

        </section>

    </main>

</body>
</html>
