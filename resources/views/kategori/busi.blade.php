<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kategori Busi - Bengkel Nyonya Ahwei</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/aki.css') }}">
</head>

<body>

    <header class="page-header">

        <a href="{{ url('/') }}" class="back-link">
            ← Kembali ke Beranda
        </a>

        <h1>Kategori Busi</h1>

        <p>
            Temukan berbagai pilihan busi berkualitas
            untuk kendaraan Anda.
        </p>

    </header>

    <main class="oil-container">

        <div class="oil-heading">
            <div>
                <h2>Produk Busi</h2>
                <p>Pilih busi sesuai kebutuhan kendaraan Anda.</p>
            </div>

            <span>{{ count($products) }} Produk</span>
        </div>

        <div class="oil-grid">

            @forelse ($products as $product)

                <div class="oil-card">

                    <div class="oil-image">
                        <img
                            src="{{ asset($product['image']) }}"
                            alt="{{ $product['name'] }}"
                        >
                    </div>

                    <div class="oil-info">

                        <h3>{{ $product['name'] }}</h3>

                        <p>{{ $product['description'] }}</p>

                        <strong class="oil-price">
                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                        </strong>

                        <div class="oil-stock">
                            Stok:
                            <span>{{ $product['stock'] }} tersedia</span>
                        </div>

                        <button
                            type="button"
                            class="oil-cart-btn"
                            onclick="alert('Kamu memilih {{ $product['name'] }}')"
                        >
                            + Pilih Produk
                        </button>

                    </div>

                </div>

            @empty

                <p>Belum ada produk busi tersedia.</p>

            @endforelse

        </div>

    </main>

    <footer class="oil-footer">
        <p><strong>Bengkel Nyonya Ahwei</strong></p>
        <small>Solusi perawatan kendaraan Anda.</small>
    </footer>

</body>
</html>
