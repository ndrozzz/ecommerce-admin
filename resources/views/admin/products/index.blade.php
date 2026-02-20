<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin | Manajemen Produk</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #020617, #020617);
            color: #fff;
            padding: 24px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .header h1 {
            font-size: 28px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-add {
            background: #22c55e;
            color: #022c22;
        }

        .btn-add:hover {
            background: #16a34a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255,255,255,0.05);
            border-radius: 14px;
            overflow: hidden;
        }

        thead {
            background: rgba(255,255,255,0.1);
        }

        th, td {
            padding: 14px;
            text-align: left;
        }

        th {
            font-size: 14px;
            color: #cbd5f5;
        }

        tr:not(:last-child) {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .price {
            color: #22c55e;
            font-weight: bold;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .active {
            background: rgba(34,197,94,0.2);
            color: #22c55e;
        }

        .inactive {
            background: rgba(239,68,68,0.2);
            color: #ef4444;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background: rgba(59,130,246,0.2);
            color: #60a5fa;
        }

        .btn-delete {
            background: rgba(239,68,68,0.2);
            color: #f87171;
        }

        .btn-edit:hover {
            background: rgba(59,130,246,0.4);
        }

        .btn-delete:hover {
            background: rgba(239,68,68,0.4);
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #60a5fa;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('admin.dashboard') }}" class="back">⬅ Kembali ke Dashboard</a>

    <div class="header">
        <h1>📦 Manajemen Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-add">
            + Tambah Produk
        </a>
    </div>

    @if ($products->isEmpty())
        <div class="empty">
            Belum ada produk.
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td class="price">Rp {{ number_format($product->price) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            @if ($product->is_active)
                                <span class="badge active">Aktif</span>
                            @else
                                <span class="badge inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete" type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>

</body>
</html>
