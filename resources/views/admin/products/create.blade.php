@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto mt-10">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">➕ Tambah Produk</h1>
        <a href="{{ route('admin.products.index') }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali
        </a>
    </div>

    {{-- Error Validation --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            {{-- Nama --}}
            <div class="mb-4">
                <label class="block font-semibold mb-1">Nama Produk</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
                       required>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-4">
                <label class="block font-semibold mb-1">Deskripsi</label>
                <textarea name="description"
                          rows="4"
                          class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">{{ old('description') }}</textarea>
            </div>

            {{-- Harga --}}
            <div class="mb-4">
                <label class="block font-semibold mb-1">Harga (Rp)</label>
                <input type="number"
                       name="price"
                       value="{{ old('price') }}"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
                       required>
            </div>

            {{-- Stok --}}
            <div class="mb-4">
                <label class="block font-semibold mb-1">Stok</label>
                <input type="number"
                       name="stock"
                       value="{{ old('stock') }}"
                       class="w-full border rounded px-3 py-2 focus:outline-none focus:ring"
                       required>
            </div>

            {{-- Upload Gambar --}}
            <div class="mb-6">
                <label class="block font-semibold mb-1">Foto Produk</label>
                <input type="file"
                       name="image"
                       class="w-full border rounded px-3 py-2">
                <small class="text-gray-500">
                    Format: JPG / PNG (max 2MB)
                </small>
            </div>

            {{-- Button --}}
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow">
                    💾 Simpan Produk
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
