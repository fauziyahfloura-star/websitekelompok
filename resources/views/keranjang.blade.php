
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Bengkel Nyonya Ahwei</title>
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

    <!-- KONTEN KERANJANG -->
    <main class="cart-page">

        <div class="cart-page-heading">
            <a href="{{ url('/') }}" class="back-link">
                ← Kembali Belanja
            </a>

            <h1>Keranjang Belanja 🛒</h1>
            <p>Periksa produk pilihanmu sebelum melanjutkan pesanan.</p>
        </div>

        <div class="cart-layout">

            <!-- DAFTAR PRODUK -->
            <div class="cart-products">
                <h2>Produk Pilihanmu</h2>
                <div id="cart-items"></div>
            </div>

            <!-- RINGKASAN -->
            <div class="cart-summary">
                <h2>Ringkasan Belanja</h2>

                <div class="summary-row">
                    <span>Total Produk</span>
                    <strong id="cart-total-items">0 barang</strong>
                </div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong id="cart-subtotal">Rp 0</strong>
                </div>

                <hr>

                <div class="summary-row total">
                    <span>Total Harga</span>
                    <strong id="cart-total-price">Rp 0</strong>
                </div>

                <button id="checkout-btn" type="button">
                    Lanjut Checkout →
                </button>

                <p class="cart-note">
                    Pastikan produk dan jumlah pesanan sudah benar.
                </p>
            </div>

        </div>
    </main>

    <footer>
        <div>
            <h3>📍 Bengkel Nyonya Ahwei 🔧</h3>
            <p>Jl. Pemuda No. 123, Semarang</p>
        </div>

        <p>© 2026 Bengkel Nyonya Ahwei</p>
    </footer>

    <script>
        let cart = JSON.parse(localStorage.getItem('ahwei_cart')) || [];

        const cartItems = document.getElementById('cart-items');

        function rupiah(number) {
            return 'Rp ' + number.toLocaleString('id-ID');
        }

        function renderCart() {
            let totalItems = 0;
            let totalPrice = 0;

            cart.forEach(item => {
                totalItems += item.qty;
                totalPrice += item.price * item.qty;
            });

            document.getElementById('cart-count').textContent = totalItems;
            document.getElementById('cart-total-items').textContent =
                totalItems + ' barang';

            document.getElementById('cart-subtotal').textContent =
                rupiah(totalPrice);

            document.getElementById('cart-total-price').textContent =
                rupiah(totalPrice);

            if (cart.length === 0) {
                cartItems.innerHTML = `
                    <div class="empty-cart">
                        <div>🛒</div>
                        <h3>Keranjangmu masih kosong</h3>
                        <p>Yuk, temukan spare part yang kamu butuhkan!</p>
                        <a href="{{ url('/#sparepart') }}">
                            Mulai Belanja →
                        </a>
                    </div>
                `;
                return;
            }

            cartItems.innerHTML = cart.map((item, index) => `
                <div class="cart-item">
                    <img src="${item.image}" alt="Produk">

                    <div class="cart-item-info">
                        <h3>${item.name}</h3>
                        <p>${rupiah(item.price)}</p>

                        <div class="quantity-control">
                            <button data-action="minus"
                                data-index="${index}">−</button>

                            <span>${item.qty}</span>

                            <button data-action="plus"
                                data-index="${index}">+</button>
                        </div>
                    </div>

                    <button class="remove-item"
                        data-action="remove"
                        data-index="${index}">
                        Hapus
                    </button>
                </div>
            `).join('');
        }

        function saveCart() {
            localStorage.setItem('ahwei_cart', JSON.stringify(cart));
            renderCart();
        }

        cartItems.addEventListener('click', function(e) {
            const button = e.target.closest('[data-action]');

            if (!button) return;

            const index = Number(button.dataset.index);
            const action = button.dataset.action;

            if (action === 'plus') {
                cart[index].qty++;
            }

            if (action === 'minus') {
                cart[index].qty--;

                if (cart[index].qty <= 0) {
                    cart.splice(index, 1);
                }
            }

            if (action === 'remove') {
                cart.splice(index, 1);
            }

            saveCart();
        });

        document.getElementById('checkout-btn')
            .addEventListener('click', function() {
                if (cart.length === 0) {
                    alert('Keranjang masih kosong!');
                    return;
                }

                alert('Fitur konfirmasi pesanan akan segera dibuat.');
            });

        renderCart();
    </script>

</body>
</html>
