
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Bengkel Nyonya Ahwei</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', sans-serif;
        }

        body {
            background: #fff8f3;
            color: #4b2630;
        }

        /* NAVBAR */
        .navbar {
            height: 70px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            border-bottom: 1px solid #f1e5e2;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #f9e4e5;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #8e203b;
            font-size: 22px;
        }

        .brand h3 {
            color: #8e203b;
            font-size: 21px;
            font-weight: 800;
        }

        .brand p {
            color: #888;
            font-size: 12px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #555;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-menu a:hover {
            color: #a20f46;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search {
            padding: 11px 16px;
            border: 1px solid #eee;
            border-radius: 25px;
            font-size: 11px;
            width: 210px;
            color: #888;
        }

        .cart {
            font-size: 22px;
            color: #777;
        }

        .login-nav {
            background: #a20f46;
            color: white;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 700;
        }

        /* MAIN */
        .main {
            min-height: calc(100vh - 70px);
            display: grid;
            grid-template-columns: 60% 40%;
            background: #fff0ed;
            overflow: hidden;
        }

        /* GAMBAR KIRI */
        .illustration {
            display: block;
            min-height: 650px;
            background-image: url('/images/nyonya-ahwei-login-visual.jpg');
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
            background-color: #fff0ed;
        }

        /* FORM KANAN */
        .form-area {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            background: #fff8f3;
        }

        .register-card {
            width: 100%;
            max-width: 500px;
            background: white;
            padding: 25px 35px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .back {
            text-decoration: none;
            color: #8e203b;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 12px;
        }

        .form-heading {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 16px;
        }

        .user-icon {
            width: 70px;
            height: 70px;
            flex-shrink: 0;
            background: #fbe3e4;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 35px;
            color: #a20f46;
        }

        .form-heading h1 {
            color: #8e203b;
            font-size: 30px;
            font-weight: 800;
        }

        .form-heading p {
            color: #777;
            font-size: 13px;
        }

        .input-group {
            margin-bottom: 12px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 10px;
            outline: none;
            font-size: 13px;
        }

        .input-group input:focus {
            border-color: #a20f46;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: #a20f46;
            border: none;
            border-radius: 30px;
            color: white;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 2px;
        }

        .btn-register:hover {
            background: #801033;
        }

        .switch {
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-top: 18px;
        }

        .switch a {
            color: #a20f46;
            text-decoration: none;
            font-weight: 800;
        }

        /* RESPONSIVE */
        @media(max-width: 900px) {
            .nav-menu,
            .search {
                display: none;
            }

            .main {
                min-height: calc(100vh - 70px);
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 30px 15px;
            }

            .illustration {
                display: none;
            }

            .form-area {
                width: 100%;
                max-width: 500px;
                padding: 15px;
            }

            .register-card {
                width: 100%;
                padding: 25px;
            }
        }

        @media(max-width: 500px) {
            .brand h3 {
                font-size: 15px;
            }

            .brand-icon {
                width: 38px;
                height: 38px;
            }

            .login-nav {
                padding: 10px 13px;
                font-size: 11px;
            }

            .form-heading h1 {
                font-size: 25px;
            }

            .register-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="brand">
            <div class="brand-icon">🔧</div>
            <div>
                <h3>Bengkel Nyonya Ahwei</h3>
                <p>Servis Motor & Spare Part</p>
            </div>
        </div>

        <nav class="nav-menu">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/#layanan') }}">Layanan</a>
            <a href="{{ url('/#produk') }}">Spare Part</a>
            <a href="{{ url('/#booking') }}">Booking</a>
            <a href="{{ url('/#tentang') }}">Tentang</a>
        </nav>

        <div class="nav-right">
            <div class="search">⌕ Cari spare part...</div>
            <span class="cart">🛒</span>
            <a href="{{ route('login') }}" class="login-nav">
                ♟ Login
            </a>
        </div>

    </header>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- GAMBAR KIRI -->
        <section class="illustration"></section>

        <!-- FORM REGISTER -->
        <section class="form-area">

            <div class="register-card">

                <a href="{{ url('/') }}" class="back">
                    ← Kembali ke Beranda
                </a>

                <div class="form-heading">

                    <div class="user-icon">♙</div>

                    <div>
                        <h1>Buat Akun</h1>
                        <p>Daftar untuk menikmati layanan kami.</p>
                    </div>

                </div>

               
            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <!-- NAMA LENGKAP -->
                <div class="input-group">
                    <input
                        type="text"
                        name="name"
                        placeholder="♙   Nama Lengkap"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <!-- EMAIL -->
                <div class="input-group">
                    <input
                        type="email"
                        name="email"
                        placeholder="✉   Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <!-- PASSWORD -->
                <div class="input-group">
                    <input
                        type="password"
                        name="password"
                        placeholder="🔒   Buat password"
                        required
                    >
                </div>

                <!-- KONFIRMASI PASSWORD -->
                <div class="input-group">
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="🔒   Konfirmasi password"
                        required
                    >
                </div>

                <!-- PESAN ERROR -->
                @if ($errors->any())
                    <div style="color: red; margin-bottom: 12px;">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- TOMBOL DAFTAR -->
                <button type="submit" class="btn-register">
                    Daftar Sekarang
                </button>

            </form>


                <p class="switch">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Login</a>
                </p>

            </div>

        </section>

    </main>

</body>
</html>
