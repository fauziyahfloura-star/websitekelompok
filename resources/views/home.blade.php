<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bengkel Nyonya Ahwei</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <a href="#home" class="brand">
            <img src="{{ asset('images/profile nyonya ahwei.png') }}"
                 alt="Logo Bengkel Nyonya Ahwei"
                 class="brand-logo">

            <div>
                <h2>Bengkel Nyonya Ahwei</h2>
                <p>Servis Motor &amp; Spare Part</p>
            </div>
        </a>

      <nav class="nav-menu">
            <a href="#home">Beranda</a>
            <a href="#layanan">Layanan</a>
            <a href="#sparepart">Spare Part</a>
            <a href="#booking">Booking</a>
            <a href="#tentang">Tentang</a>
        </nav>

        <div class="nav-actions">
            <a href="#sparepart" class="search-btn">
                ⌕ Cari spare part...
            </a>
            
            <a href="{{ route('keranjang') }}" class="cart-link">
                🛒
                <span id="cart-count">0</span>
            </a>

            @auth
                <a href="#profil" class="login-btn">♟ {{ Auth::user()->name }}</a>
            @else
                <a href="{{ route('login') }}" class="login-btn">♟ Login / Daftar</a>
            @endauth
        </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="home">
        <img src="{{ asset('images/banner-bg.png') }}"
        alt="Banner Bengkel Nyonya Ahwei"
        class="hero-bg">

        <div class="hero-copy">
            <span class="hero-label">Selamat Datang di</span>
            <h1>Bengkel Nyonya Ahwei</h1>
            <h2>Spare Part &amp; Servis Motor</h2>
            <p>
                Solusi lengkap untuk kebutuhan servis dan spare part
                motor kesayanganmu. Cepat, terpercaya, dan harga terbaik!
            </p>
            <a href="#layanan" class="btn">Lihat Layanan →</a>
        </div>
    </section>   

    <!-- MENU LAYANAN -->
    <section class="quick-menu" id="layanan">
        <a href="#kategori" class="quick-item">
            <span class="quick-icon">🔧</span>
            <div>
            <h3>Booking Servis</h3>
            <p>Pesan jadwal servis dengan mudah.</p>
            </div>
            <span class="arrow">➜</span>
        </a>

        <a href="#footer" class="quick-item">
            <span class="quick-icon">⚙️</span>
            <div>
                <h3>Spare Part</h3>
                <p>Berbagai kebutuhan motor.</p>
            </div>
            <span class="arrow">➜</span>
        </a>

        <a href="#footer" class="quick-item">
            <span class="quick-icon">🛒</span>
            <div>
                <h3>Belanja Produk</h3>
                <p>Pilih spare part favoritmu.</p>
            </div>
            <span class="arrow">➜</span>
        </a>

        <a href="#footer" class="quick-item">
            <span class="quick-icon">📍</span>
            <div>
                <h3>Lokasi Bengkel</h3>
                <p>Temukan lokasi bengkel kami.</p>
            </div>
            <span class="arrow">➜</span>
        </a>
    </section>

    <!-- REKOMENDASI PRODUK -->
        <section class="section" id="sparepart">
            <div class="section-heading">
                <div>
                    <h2>🌿 Produk Terlaris</h2>
                    <p>Spare part pilihan yang paling diminati pelanggan.</p>
                </div>
            </div>

            <div class="product-grid" id="productGrid">

            <article class="product-card" data-category="busi">
                <img src="{{ asset('images/busi.png') }}" alt="Busi NGK">
                <div class="product-info">
                    <h3>Busi NGK</h3>
                    <p>Honda Beat / Vario 110</p>
                    <div class="product-bottom">
                        <strong>Rp 35.000</strong>
                        <button class="cart-btn" data-product="Busi NGK">+</button>
                    </div>
                </div>
            </article>

            <article class="product-card" data-category="ban">
                <img src="{{ asset('images/ban.png') }}" alt="Ban Tubeless">
                <div class="product-info">
                    <h3>Ban Tubeless</h3>
                    <p>90/90 - 14 (Depan/Belakang)</p>
                    <div class="product-bottom">
                        <strong>Rp 160.000</strong>
                        <button class="cart-btn" data-product="Ban Tubeless">+</button>
                    </div>
                </div>
            </article>

            <article class="product-card" data-category="aki">
                <img src="{{ asset('images/aki.png') }}" alt="Aki Motor">
                <div class="product-info">
                    <h3>Aki Motor</h3>
                    <p>GS Astra GTZ5S</p>
                    <div class="product-bottom">
                        <strong>Rp 275.000</strong>
                        <button class="cart-btn" data-product="Aki Motor">+</button>
                    </div>
                </div>
            </article>

            <article class="product-card" data-category="shockbreaker">
                <img src="{{ asset('images/shockbreaker.png') }}" alt="Shockbreaker">
                <div class="product-info">
                    <h3>Shockbreaker</h3>
                    <p>Honda Beat</p>
                    <div class="product-bottom">
                        <strong>Rp 125.000</strong>
                        <button class="cart-btn" data-product="Shockbreaker">+</button>
                    </div>
                </div>
            </article>

            <article class="product-card" data-category="kampas-rem">
                <img src="{{ asset('images/kampas-rem.png') }}" alt="Kampas Rem">
                <div class="product-info">
                    <h3>Kampas Rem</h3>
                    <p>Honda Vario 110</p>
                    <div class="product-bottom">
                        <strong>Rp 55.000</strong>
                        <button class="cart-btn" data-product="Kampas Rem">+</button>
                    </div>
                </div>
            </article>

            <!-- PRODUK OLI -->
            <article class="product-card" data-category="oli">
                <img src="{{ asset('images/oli-a.png') }}" alt="Oli Mesin A">
                <div class="product-info">
                    <h3>Oli Mesin Matic</h3>
                    <p>Oli untuk motor matic</p>
                    <div class="product-bottom">
                        <strong>Rp 45.000</strong>
                        <button class="cart-btn" data-product="Oli Mesin Matic">+</button>
                    </div>
                </div>
            </article>

            <article class="product-card" data-category="oli">
                <img src="{{ asset('images/oli-b.png') }}" alt="Oli Mesin B">
                <div class="product-info">
                    <h3>Oli Mesin Premium</h3>
                    <p>Perlindungan mesin harian</p>
                    <div class="product-bottom">
                        <strong>Rp 60.000</strong>
                        <button class="cart-btn" data-product="Oli Mesin Premium">+</button>
                    </div>
                </div>
            </article>

            <article class="product-card" data-category="oli">
                <img src="{{ asset('images/oli-c.png') }}" alt="Oli Mesin C">
                <div class="product-info">
                    <h3>Oli Mesin 10W-40</h3>
                    <p>Pelumas mesin motor</p>
                    <div class="product-bottom">
                        <strong>Rp 55.000</strong>
                        <button class="cart-btn" data-product="Oli Mesin 10W-40">+</button>
                    </div>
                </div>
            </article>

            <!-- PRODUK RANTAI & GIR -->
            <article class="product-card" data-category="rantai">
                <img src="{{ asset('images/rantai-gear.png') }}" alt="Rantai dan Gir">
                <div class="product-info">
                    <h3>Rantai &amp; Gir</h3>
                    <p>Komponen penggerak motor</p>
                    <div class="product-bottom">
                        <strong>Rp 95.000</strong>
                        <button class="cart-btn" data-product="Rantai dan Gir">+</button>
                    </div>
                </div>
            </article>
            </div>

        <p class="product-message" id="productMessage" role="status"></p>
    </section>

    
<!-- HALAMAN KERANJANG -->
<section class="section cart-section" id="keranjang">

    <div class="cart-section-heading">
        <div>
            <span class="cart-label">BELANJA KEBUTUHAN MOTOR</span>
            <h2>🛒 Keranjang Belanja</h2>
            <p>Periksa kembali produk pilihanmu sebelum checkout.</p>
        </div>
    </div>

    <div class="home-cart-layout">

        <!-- DAFTAR PRODUK -->
        <div class="home-cart-products">

            <div class="home-cart-title">
                <h3>Produk Pilihanmu</h3>
                <span id="cart-total-items">0 barang</span>
            </div>

            <div id="home-cart-items">
                <div class="home-cart-empty">
                    <div>🛒</div>
                    <h3>Keranjang masih kosong</h3>
                    <p>Yuk, pilih spare part yang kamu butuhkan!</p>
                    <a href="#sparepart">Mulai Belanja →</a>
                </div>
            </div>

        </div>

        <!-- RINGKASAN BELANJA -->
        <div class="cart-summary">

            <div class="summary-heading">
                <span>📋</span>
                <h3>Ringkasan Belanja</h3>
            </div>

            <div class="summary-row">
                <span>Total Produk</span>
                <strong id="cart-summary-items">0 barang</strong>
            </div>

            <div class="summary-row">
                <span>Subtotal</span>
                <strong id="cart-subtotal">Rp 0</strong>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-row total-row">
                <span>Total Harga</span>
                <strong id="cart-total-price">Rp 0</strong>
            </div>

            <a href="{{ route('keranjang') }}" class="home-checkout-btn">
                Lihat Keranjang →
            </a>

            <p class="cart-note">
                🔒 Belanja lebih mudah dan nyaman bersama kami.
            </p>

        </div>

    </div>

</section>

<!-- KATEGORI -->
<section class="category-section" id="kategori">
    <div class="section-heading">
        <div>
            <h2>Kategori Spare Part</h2>
            <p>Pilih kebutuhan motor kamu.</p>
        </div>
    </div>

    <!-- PEMBUNGKUS GRID KATEGORI -->
    <div class="category-grid">

        <a href="{{ route('kategori.oli') }}" class="category-card">
            <span>🛢️</span>
            <p>Oli Mesin</p>
        </a>

        <a href="{{ route('kategori.ban') }}" class="category-card">
            <span>🛞</span>
            <p>Ban</p>
        </a>

        <a href="{{ route('kategori.aki') }}" class="category-card">
            <span>🔋</span>
            <p>Aki</p>
        </a>

        <a href="{{ route('kategori.busi') }}" class="category-card">
            <span>🔌</span>
            <p>Busi</p>
        </a>
           
        <a href="{{ route('kategori.lampu') }}" class="category-card">
            <span>💡</span>
            <p>Lampu</p>
        </a>

        <a href="{{ route('kategori.shockbreaker') }}" class="category-card">
            <span>🔩</span>
            <p>Shockbreaker</p>
        </a>

         <a href="{{ route('kategori.kampasrem') }}" class="category-card">
            <span>⚙️</span>
            <p>Kampas Rem</p>
        </a>

        <a href="#sparepart" class="category-card" data-filter="shockbreaker">
            <span>⛓️</span>
            <p>Rantai &amp; Gir</p>
        </a>

        <a href="#sparepart" class="category-card" data-filter="peralatan">
            <span>🧰</span>
            <p>Peralatan</p>
        </a>

        <a href="#sparepart" class="category-card" data-filter="lainnya">
            <span>•••</span>
            <p>Lainnya</p>
        </a>

    </div>
</section>


        @auth
    <section class="section" id="profil">
        <div class="section-heading">
            <div>
                <h2>Profil & Pengaturan Akun</h2>
                <p>Kelola informasi akun, tampilan web, dan riwayat servis kamu.</p>
            </div>
        </div>

        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">

            <!-- KARTU 1: EDIT PROFIL & LOGOUT -->
            <div class="history-card" style="padding: 20px; border-radius: 14px; border: 1px solid #e5e7eb;">
                <h3>👤 Pengaturan Profil</h3>
                <form action="{{ route('profile.update') }}" method="POST" style="margin-top: 12px;">
                    @csrf
                    @method('PUT')

                    <div style="margin-bottom: 12px;">
                        <label style="display: block; font-size: 14px; margin-bottom: 4px;">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" required
                            style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid #ccc; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label style="display: block; font-size: 14px; margin-bottom: 4px;">Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email }}" required
                            style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid #ccc; box-sizing: border-box;">
                    </div>

                    <button type="submit" class="btn" style="border: none; cursor: pointer;">
                        Simpan Perubahan
                    </button>
                </form>

                <hr style="margin: 18px 0; border: 0; border-top: 1px solid #e5e7eb;">

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="login-btn" style="border: none; cursor: pointer; width: 100%; text-align: center;">
                        🚪 Logout dari Akun
                    </button>
                </form>
            </div>

            <!-- KARTU 2: PENGATURAN TAMPILAN WEB -->
            <div class="history-card" style="padding: 20px; border-radius: 14px; border: 1px solid #e5e7eb;">
                <h3>🎨 Pengaturan Tampilan</h3>
                <p style="font-size: 14px; margin-bottom: 14px;">Sesuaikan kenyamanan tampilan website Bengkel Nyonya Ahwei.</p>

                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 14px; margin-bottom: 6px;">Tema Warna</label>
                    <select id="themeSelect" style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid #ccc;">
                        <option value="light">☀️ Mode Terang (Default)</option>
                        <option value="dark">🌙 Mode Gelap</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 14px; margin-bottom: 6px;">Ukuran Teks</label>
                    <select id="fontSizeSelect" style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid #ccc;">
                        <option value="normal">Normal</option>
                        <option value="large">Besar (Lebih Mudah Dibaca)</option>
                    </select>
                </div>
            </div>

            <!-- KARTU 3: RIWAYAT SERVIS -->
            <div class="history-card" style="padding: 20px; border-radius: 14px; border: 1px solid #e5e7eb;">
                <h3>📋 Riwayat Servis</h3>
                <p style="font-size: 14px;">Catatan servis motor yang pernah kamu lakukan di Bengkel Nyonya Ahwei akan tampil di sini.</p>
            </div>

        </div>
    </section>
    @endauth

    
        <!-- FOOTER -->
        <footer id="footer" class="main-footer">

            <div class="footer-container">

                <div class="footer-brand">
                    <h3>📍 Bengkel Nyonya Ahwei 🔧</h3>
                    <p>Jl. Pemuda No. 123, Semarang</p>
                </div>

                <div class="footer-slogan">
                    <p>Servis Sekarang,</p>
                    <p>Perjalanan Lebih Aman! ♡</p>
                </div>

                <a href="https://wa.me/" class="footer-btn">
                    Booking Sekarang →
                </a>

                <div class="footer-social">
                    <span>◎</span>
                    <span>♪</span>
                    <span>☏</span>
                </div>

                <small>© 2026 Bengkel Nyonya Ahwei</small>

            </div>

        </footer>

    <!-- INTERAKSI KATEGORI DAN KERANJANG DEMO -->
    <script>
        const cards = document.querySelectorAll('.product-card');
        const message = document.getElementById('productMessage');

        function filterProducts(category) {
            let found = 0;

            cards.forEach(card => {
                const match =
                    category === 'semua' ||
                    card.dataset.category === category;

                card.hidden = !match;

                if (match) found++;
            });

            document.getElementById('sparepart').scrollIntoView({
                behavior: 'smooth'
            });

            message.textContent = found
                ? `${found} produk ditampilkan.`
                : 'Produk kategori ini belum tersedia.';
        }

        document.querySelectorAll('.category-card[data-filter]').forEach(button => {
    button.addEventListener('click', () => {
        filterProducts(button.dataset.filter);
    });
});

        function getCart() {
            return JSON.parse(localStorage.getItem('ahwei_cart') || '[]');
        }

        // Update angka ikon keranjang
        function updateCartCount() {
            const cart = getCart();

            const total = cart.reduce((sum, item) => {
                return sum + Number(item.qty || 0);
            }, 0);

            const badge = document.getElementById('cart-count');

            if (badge) {
                badge.textContent = total;
            }
        }

        // Event tombol tambah produk
        const productGrid = document.getElementById('productGrid');

        if (productGrid) {
            productGrid.addEventListener('click', function(e) {

                const button = e.target.closest('.cart-btn');

                if (!button) return;

                const card = button.closest('.product-card');

                const name = card.querySelector('h3').textContent.trim();

                const price = Number(
                    card.querySelector('.product-bottom strong')
                        .textContent.replace(/\D/g, '')
                );

                const image = card.querySelector('img').src;

                let cart = getCart();

                const existing = cart.find(item => item.name === name);

                if (existing) {
                    existing.qty += 1;
                } else {
                    cart.push({
                        name: name,
                        price: price,
                        image: image,
                        qty: 1
                    });
                }

                localStorage.setItem(
                    'ahwei_cart',
                    JSON.stringify(cart)
                );

                updateCartCount();
                showCartToast(name);

                const message = document.getElementById('productMessage');

                if (message) {
                    message.textContent =
                        name + ' berhasil ditambahkan ke keranjang!';
                }
            });
        }

        // Update angka saat halaman dibuka
        updateCartCount();

        // Update jika keranjang berubah dari tab lain
        window.addEventListener('storage', function(e) {
            if (e.key === 'ahwei_cart') {
                updateCartCount();
            }
        });

        // Pengaturan Tampilan (Dark Mode & Ukuran Teks)
    const themeSelect = document.getElementById('themeSelect');
    const fontSizeSelect = document.getElementById('fontSizeSelect');

    
function applyPreferences() {
    const savedTheme = localStorage.getItem('ahwei_theme') || 'light';
    const savedFont = localStorage.getItem('ahwei_font') || 'normal';

    // Aktifkan class Dark Mode
    document.body.classList.toggle('dark', savedTheme === 'dark');

    // Atur ukuran teks
    document.documentElement.style.fontSize =
        savedFont === 'large' ? '18px' : '16px';

    // Sinkronisasi pilihan pengaturan
    if (themeSelect) themeSelect.value = savedTheme;
    if (fontSizeSelect) fontSizeSelect.value = savedFont;
}


    if (themeSelect) {
        themeSelect.addEventListener('change', (e) => {
            localStorage.setItem('ahwei_theme', e.target.value);
            applyPreferences();
        });
    }

    if (fontSizeSelect) {
        fontSizeSelect.addEventListener('change', (e) => {
            localStorage.setItem('ahwei_font', e.target.value);
            applyPreferences();
        });
    }

    applyPreferences();

        let toastTimer;

        function showCartToast(productName) {
            const toast = document.getElementById('cart-toast');
            const message = document.getElementById('toast-message');

            message.textContent = productName + ' berhasil masuk ke keranjang!';

            toast.classList.add('show');

            clearTimeout(toastTimer);

            toastTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        function closeCartToast() {
            document.getElementById('cart-toast')
                .classList.remove('show');

            clearTimeout(toastTimer);
        }
    </script>

    <div id="cart-toast" class="cart-toast">
        <div class="toast-icon">✓</div>

        <div class="toast-content">
            <strong>Berhasil ditambahkan!</strong>
            <p id="toast-message">
                Produk masuk ke keranjang.
            </p>
        </div>

        <button onclick="closeCartToast()">×</button>
    </div>

</body>
</html>