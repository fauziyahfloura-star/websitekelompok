
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kategori Lampu - Bengkel Nyonya Ahwei</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/aki.css') }}">
</head>

<body>

    <!-- HEADER -->
    <header class="oil-banner">

        <a href="/" class="back-category">
            ← Kembali ke Beranda
        </a>

        <h1>Kategori Lampu Motor</h1>

        <p>
            Temukan berbagai pilihan lampu berkualitas
            untuk penerangan kendaraan Anda.
        </p>

    </header>


    <!-- DAFTAR PRODUK -->
    <main class="oil-container">

        <div class="oil-heading">

            <div>
                <h2>Produk Lampu Motor</h2>
                <p>Pilih lampu sesuai kebutuhan kendaraan Anda.</p>
            </div>

            <span>{{ count($products) }} Produk</span>

        </div>


        <div class="oil-grid">

            @forelse ($products as $product)

                <div class="oil-card">

                    <!-- GAMBAR PRODUK -->
                    <div class="oil-image">

                        <img
                            src="{{ asset($product['image']) }}"
                            alt="{{ $product['name'] }}"
                        >

                    </div>


                    <!-- INFORMASI PRODUK -->
                    <div class="oil-info">

                        <h3>{{ $product['name'] }}</h3>

                        <p>
                            {{ $product['description'] }}
                        </p>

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

                <div class="empty-product">
                    Belum ada produk lampu tersedia.
                </div>

            @endforelse

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="oil-footer">

        <p>
            <strong>Bengkel Nyonya Ahwei</strong>
        </p>

        <small>
            Solusi perawatan kendaraan Anda.
        </small>

    </footer>

</body>
</html>
