<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshStock | Edit Barang</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9ff; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background: #ffffff; border-radius: 1rem; box-shadow: 0px 10px 24px rgba(15, 23, 42, 0.08); }
    </style>
</head>
<body class="min-h-screen text-slate-900">
    <div class="mx-auto max-w-3xl px-4 py-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold">Edit Barang</h1>
                <p class="mt-2 text-slate-500">Perbarui data barang yang sudah ada.</p>
            </div>
            <a href="{{ route('barang.index') }}" class="inline-flex items-center gap-2 rounded-2xl bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                <span class="material-symbols-outlined">arrow_back</span>
                Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-100 px-5 py-4 text-amber-700">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bento-card p-8">
            <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid gap-6 md:grid-cols-2">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Kode Barang</span>
                        <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Nama</span>
                        <input type="text" name="nama" value="{{ old('nama', $barang->nama) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                    </label>
                </div>
                <label class="block">
                    <span class="text-sm font-semibold text-slate-700">Deskripsi</span>
                    <textarea name="deskripsi" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                </label>
                <div class="grid gap-6 md:grid-cols-3">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Kategori</span>
                        <select name="category_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none">
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $barang->category_id) == $category->id ? 'selected' : '' }}>{{ $category->nama }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Supplier</span>
                        <select name="supplier_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none">
                            <option value="">Pilih supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id', $barang->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->nama }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Harga</span>
                        <input type="number" step="0.01" name="harga" value="{{ old('harga', $barang->harga) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                    </label>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Stok</span>
                        <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Gambar</span>
                        <input type="file" name="gambar" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none">
                        @if($barang->gambar)
                            <img src="{{ asset('storage/barang/' . $barang->gambar) }}" alt="{{ $barang->nama }}" class="mt-3 h-24 rounded-xl object-cover">
                        @endif
                    </label>
                </div>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">Perbarui Barang</button>
            </form>
        </div>
    </div>
</body>
</html>
