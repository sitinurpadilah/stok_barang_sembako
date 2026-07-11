<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Tambah Transaksi</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9ff; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background: #ffffff; border-radius: 1rem; box-shadow: 0px 10px 24px rgba(15, 23, 42, 0.08); }
    </style>
</head>
<body class="flex min-h-screen">
    <aside class="fixed left-0 top-0 h-full w-[260px] bg-white shadow-sm flex flex-col py-6 px-4 gap-4">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-11 h-11 rounded-2xl bg-emerald-600 flex items-center justify-center text-white">
                <span class="material-symbols-outlined">inventory_2</span>
            </div>
            <div>
                <h1 class="text-xl font-semibold text-slate-900">FreshStock</h1>
                <p class="text-sm text-slate-500">Inventory Pro</p>
            </div>
        </div>
        <nav class="flex flex-col gap-2">
            <a href="{{ url(session('role') === 'staff' ? '/staff-dashboard' : '/dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a href="{{ url('/products') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">inventory_2</span>
                Products
            </a>
            @if(session('role') === 'admin')
            <a href="{{ url('/categories') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">category</span>
                Categories
            </a>
            <a href="{{ url('/suppliers') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">local_shipping</span>
                Suppliers
            </a>
            @endif
            <a href="{{ url('/stock') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 text-emerald-700 font-semibold">
                <span class="material-symbols-outlined">swap_horiz</span>
                Stock In/Out
            </a>
            @if(session('role') === 'admin')
            <a href="{{ url('/reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">assessment</span>
                Reports
            </a>
            <a href="{{ url('/users') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">group</span>
                User Management
            </a>
            @endif
        </nav>
        <div class="mt-auto pt-6 border-t border-slate-200">
            <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50">
                <div class="w-11 h-11 rounded-full bg-slate-200"></div>
                <div>
                    <p class="font-semibold">Admin</p>
                    <p class="text-xs text-slate-500">Inventory Manager</p>
                </div>
            </div>
            <a href="{{ url('/logout') }}" class="mt-4 inline-flex items-center justify-center w-full rounded-2xl bg-rose-600 px-4 py-3 text-white font-semibold hover:bg-rose-700 transition">Logout</a>
        </div>
    </aside>

    <main class="ml-[260px] flex-1 min-h-screen">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Tambah Transaksi</h1>
                <p class="mt-2 text-slate-500">Catat stok masuk atau keluar untuk produk.</p>
            </div>
            <a href="{{ route('transaksi.index') }}" class="inline-flex items-center gap-2 rounded-2xl bg-slate-100 px-6 py-3 text-slate-700 font-semibold hover:bg-slate-200 transition">
                <span class="material-symbols-outlined">arrow_back</span>
                Kembali
            </a>
        </header>
        <div class="p-8">
            <div class="bento-card p-8">
                @if($errors->any())
                    <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-100 px-5 py-4 text-amber-700">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Produk</span>
                        <select name="barang_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                            <option value="">Pilih produk</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}">{{ $barang->nama }} ({{ $barang->kode_barang }})</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Jenis Transaksi</span>
                        <select name="jenis_transaksi" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                            <option value="masuk">Stock In</option>
                            <option value="keluar">Stock Out</option>
                        </select>
                    </label>
                    <div class="grid gap-6 md:grid-cols-2">
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700">Jumlah</span>
                            <input type="number" name="jumlah" value="{{ old('jumlah') }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold text-slate-700">Tanggal</span>
                            <input type="datetime-local" name="tanggal" value="{{ old('tanggal') }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                        </label>
                    </div>
                    <label class="block">
                        <span class="text-sm font-semibold text-slate-700">Keterangan</span>
                        <textarea name="keterangan" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none">{{ old('keterangan') }}</textarea>
                    </label>
                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">Simpan Transaksi</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
