<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kategori Kampas Rem - Bengkel Nyonya Ahwei</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <!-- HEADER KATEGORI -->
    <header class="oil-banner">
        <a href="{{ url('/') }}" class="back-category">← Kembali</a>

        <div>
            <h1>Kategori Kampas Rem Motor</h1>
            <p>
                Temukan kampas rem berkualitas untuk menjaga
                keamanan dan kenyamanan berkendara.
            </p>
        </div>
    </header>

    <!-- DAFTAR PRODUK -->
    <main class="oil-container">

        <div class="oil-heading">
            <div>
                <h2>Kampas Rem Motor</h2>
                <p>Pilihan kampas rem untuk kebutuhan motor kamu.</p>
            </div>

            <span>{{ count($products) }} Produk</span>
        </div>

        <div class="oil-grid">

            @forelse ($products as $product)

                <article class="oil-card">

                    <div class="oil-image">
                        <img
                            src="{{ asset($product['image']) }}"
                            alt="{{ $product['name'] }}"
                        >
                    </div>

                    <div class="oil-info">

                        <h3>{{ $product['name'] }}</h3>

                        <p>
                            {{ $product['description'] ?? 'Kampas rem motor berkualitas.' }}
                        </p>

                        <div class="oil-price">
                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                        </div>

                        <div class="oil-stock"
                             style="color: #16a34a; font-weight: 600;">
                            Stok tersedia:
                            {{ $product['stock'] ?? '-' }}
                        </div>

                        <button
                            class="oil-cart-btn"
                            onclick="alert('Kamu memilih {{ $product['name'] }}')"
                        >
                            Lihat Produk
                        </button>

                    </div>

                </article>

            @empty

                <div class="empty-product">
                    <h3>Produk Belum Tersedia</h3>
                    <p>Produk kampas rem belum tersedia saat ini.</p>
                </div>

            @endforelse

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="oil-footer">
        <p>© 2026 Bengkel Nyonya Ahwei</p>
        <p>Servis Sekarang, Perjalanan Lebih Aman! ♡</p>
    </footer>

</body>
</html>