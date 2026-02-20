@extends('layouts.customer')

@section('title', $product->name)

@section('content')

<style>
    /* FORCE OVERRIDE LARAVEL BACKGROUND */
    html, body {
        background: linear-gradient(135deg, #020617, #020617) !important;
        min-height: 100vh;
        margin: 0;
    }

    /* HILANGKAN CONTAINER DEFAULT LARAVEL */
    .py-12,
    .max-w-7xl,
    .sm\:px-6,
    .lg\:px-8 {
        max-width: 100% !important;
        padding: 0 !important;
    }

    .page-wrapper {
        min-height: 100vh;
        padding: 40px 20px;
        background: linear-gradient(135deg, #1f2937, #020617);
    }

    .product-container {
        max-width: 1000px;
        margin: auto;
    }

    .back-link {
        color: #93c5fd;
        text-decoration: none;
        font-size: 14px;
    }

    .card {
        margin-top: 24px;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(20px);
        border-radius: 18px;
        padding: 32px;
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 32px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.5);
    }

    .product-image {
        width: 100%;
        max-height: 360px;
        object-fit: cover;
        border-radius: 14px;
    }

    .no-image {
        height: 360px;
        border-radius: 14px;
        background: rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #9ca3af;
        font-size: 14px;
    }

    .title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .desc {
        color: #d1d5db;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .price {
        font-size: 26px;
        font-weight: bold;
        color: #22c55e;
        margin-bottom: 8px;
    }

    .stock {
        color: #93c5fd;
        font-size: 14px;
        margin-bottom: 24px;
    }

    .badge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(34,197,94,0.2);
        color: #22c55e;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .btn {
        display: inline-block;
        padding: 14px 22px;
        border-radius: 12px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(34,197,94,0.4);
    }

    @media (max-width: 768px) {
        .card {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-wrapper">
    <div class="product-container">

        <a href="{{ route('customer.products.index') }}" class="back-link">
            ⬅ Kembali ke Daftar Produk
        </a>

        <div class="card">

            {{-- IMAGE --}}
            <div>
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="product-image">
                @else
                    <div class="no-image">Tidak ada foto produk</div>
                @endif
            </div>

            {{-- INFO --}}
            <div>
                <div class="badge">Produk Aktif</div>

                <div class="title">{{ $product->name }}</div>

                <div class="desc">{{ $product->description }}</div>

                <div class="price">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>

                <div class="stock">
                    Stok tersedia: {{ $product->stock }}
                </div>

                <a href="#" class="btn">
                    Tambah ke Keranjang
                </a>
            </div>

        </div>
    </div>
</div>

@endsection
