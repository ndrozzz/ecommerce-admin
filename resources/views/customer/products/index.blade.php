<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>
    <style>
        body {
            background: linear-gradient(135deg, #020617, #020617);
            color: white;
            font-family: 'Segoe UI', sans-serif;
            padding: 24px;
        }
        .container {
            max-width: 1200px;
            margin: auto;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 18px;
            transition: .3s;
        }
        .card:hover {
            transform: translateY(-6px);
            background: rgba(255,255,255,0.1);
        }
        .price {
            color: #22c55e;
            font-weight: bold;
        }
        a {
            color: #60a5fa;
            text-decoration: none;
        }
        .back {
            margin-bottom: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('customer.dashboard') }}" class="back">⬅ Kembali ke Dashboard</a>

    <h1>🛒 Daftar Produk</h1>

    @if ($products->isEmpty())
        <p>Tidak ada produk tersedia.</p>
    @else
        <div class="grid">
            @foreach ($products as $product)
                <div class="card">
                    <h3>{{ $product->name }}</h3>
                    <p class="price">Rp {{ number_format($product->price) }}</p>
                    <p>Stok: {{ $product->stock }}</p>

                    <a href="{{ route('customer.products.show', $product) }}">
                        Lihat Detail →
                    </a>
                </div>
            @endforeach
        </div>
    @endif

</div>

</body>
</html>
