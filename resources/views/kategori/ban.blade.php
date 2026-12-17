<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ban Motor - Bengkel Nyonya Ahwei</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    {{-- HEADER / BANNER --}}
    <div class="page-header">

        <a href="{{ url('/') }}" class="back-link">
            ← Kembali ke Beranda
        </a>

        <h1>Ban Motor</h1>

        <p>
            Pilihan ban motor berkualitas untuk kendaraan Anda.
        </p>

    </div>


    {{-- PRODUK --}}
    <div class="oil-container">

        <div class="product-section">

            <div class="oil-heading">

                <div>
                    <h2>Produk Ban Motor</h2>

                    <p>
                        Pilih produk sesuai kebutuhan kendaraan Anda.
                    </p>
                </div>

                <span>
                    {{ count($products) }} Produk
                </span>

            </div>


            <div class="oil-grid">

                @forelse ($products as $product)

                    <div class="oil-card">

                        {{-- GAMBAR --}}
                        <div class="oil-image">
                            <img
                                src="{{ asset($product['image']) }}"
                                alt="{{ $product['name'] }}"
                            >
                        </div>


                        {{-- INFORMASI PRODUK --}}
                        <div class="oil-info">

                            <h3>
                                {{ $product['name'] }}
                            </h3>

                            <p class="brand">
                                {{ $product['brand'] }}
                            </p>

                            <p class="description">
                                {{ $product['description'] }}
                            </p>

                            <p class="oil-price">
                                Rp{{ number_format($product['price'], 0, ',', '.') }}
                            </p>

                            <p class="stock">
                                Stok: {{ $product['stock'] }}
                            </p>

                            <a
                                href="{{ route('login') }}"
                                class="oil-cart-btn"
                            >
                                + Tambah ke Keranjang
                            </a>

                        </div>

                    </div>

                @empty

                    <p class="empty-product">
                        Belum ada produk Ban Motor tersedia.
                    </p>

                @endforelse

            </div>

        </div>

    </div>

</body>
</html>