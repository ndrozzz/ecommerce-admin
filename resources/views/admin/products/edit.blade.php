@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')

<a href="{{ route('admin.products.index') }}" style="color:#38bdf8;text-decoration:none;">
    ⬅ Kembali
</a>

<h2 style="margin-top:20px;">Edit Produk</h2>

<form method="POST"
      action="{{ route('admin.products.update', $product) }}"
      enctype="multipart/form-data"
      style="max-width:500px;margin-top:20px;">

    @csrf
    @method('PUT')

    <div style="margin-bottom:15px;">
        <label>Nama Produk</label>
        <input type="text" name="name"
               value="{{ old('name', $product->name) }}"
               required
               style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Deskripsi</label>
        <textarea name="description"
                  rows="4"
                  style="width:100%;padding:8px;">{{ old('description', $product->description) }}</textarea>
    </div>

    <div style="margin-bottom:15px;">
        <label>Harga</label>
        <input type="number" name="price"
               value="{{ old('price', $product->price) }}"
               required
               style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Stok</label>
        <input type="number" name="stock"
               value="{{ old('stock', $product->stock) }}"
               required
               style="width:100%;padding:8px;">
    </div>

    <div style="margin-bottom:15px;">
        <label>Foto Produk</label>
        <input type="file" name="image">
    </div>

    @if($product->image)
        <div style="margin-bottom:15px;">
            <p>Foto saat ini:</p>
            <img src="{{ asset('storage/'.$product->image) }}"
                 style="max-width:200px;border-radius:8px;">
        </div>
    @endif

    <div style="margin-bottom:15px;">
        <label>
            <input type="checkbox" name="is_active"
                   {{ $product->is_active ? 'checked' : '' }}>
            Aktifkan Produk
        </label>
    </div>

    <button type="submit"
            style="padding:10px 20px;background:#22c55e;border:none;color:white;border-radius:6px;">
        Update Produk
    </button>

</form>

@endsection
