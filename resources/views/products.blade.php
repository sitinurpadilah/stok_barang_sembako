<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Inventaris Produk</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9ff;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bento-card {
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0px 10px 24px rgba(15, 23, 42, 0.08);
        }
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
                <p class="text-sm text-slate-500">Sistem Inventaris</p>
            </div>
        </div>
        <nav class="flex flex-col gap-2">
            <a href="/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">dashboard</span>
                Dasbor
            </a>
            <a href="/products" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 text-emerald-700 font-semibold">
                <span class="material-symbols-outlined">inventory_2</span>
                Produk
            </a>
            @if(session('role') === 'admin')
            <a href="{{ url('/categories') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">category</span>
                Kategori
            </a>
            <a href="{{ url('/suppliers') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">local_shipping</span>
                Supplier
            </a>
            @endif
            <a href="{{ url('/stock') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">swap_horiz</span>
                Stok Masuk/Keluar
            </a>
            @if(session('role') === 'admin')
            <a href="{{ url('/reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">assessment</span>
                Laporan
            </a>
            <a href="{{ url('/users') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">group</span>
                Pengguna
            </a>
            @endif
        </nav>
        <div class="mt-auto pt-6 border-t border-slate-200">
            <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50">
                <div class="w-11 h-11 rounded-full bg-slate-200"></div>
                <div>
                    <p class="font-semibold">
                        {{ session('user') ?? 'Staff' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Staff Gudang
                    </p>
                </div>
            </div>
            <a href="/logout" class="mt-4 inline-flex items-center justify-center w-full rounded-2xl bg-rose-600 px-4 py-3 text-white font-semibold hover:bg-rose-700 transition">Logout</a>
        </div>
    </aside>
    <main class="ml-[260px] flex-1 min-h-screen">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
            <div class="relative w-full max-w-lg">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                <input name="search" form="productFilters" class="w-full rounded-full border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm text-slate-700 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none" placeholder="Cari produk, SKU, atau batch..." value="{{ request('search') }}" />
            </div>
            <div class="flex items-center gap-3">
                <button class="w-11 h-11 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <button class="w-11 h-11 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                    <span class="material-symbols-outlined">settings</span>
                </button>
            </div>
        </header>
        <div class="p-8 space-y-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Inventaris Produk</h1>
                    <p class="mt-2 text-slate-500">Kelola stok segar Anda, pantau persediaan, dan perbarui informasi supplier.</p>
                </div>
                @if(session('role') === 'admin')
                <a href="{{ route('barang.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">
                    <span class="material-symbols-outlined">add</span>
                    Tambah Produk Baru
                </a>
                @endif
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bento-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase tracking-[0.18em] text-slate-500">Total SKU</span>
                        <span class="text-emerald-600 rounded-2xl bg-emerald-50 px-2 py-1 text-sm">{{ $totalSkus }}</span>
                    </div>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $totalSkus }}</h2>
                </div>
                <div class="bento-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase tracking-[0.18em] text-slate-500">Peringatan Stok Rendah</span>
                        <span class="text-rose-600 rounded-2xl bg-rose-50 px-2 py-1 text-sm">Segera</span>
                    </div>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $lowStockAlerts }}</h2>
                </div>
                <div class="bento-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase tracking-[0.18em] text-slate-500">Habis</span>
                        <span class="text-slate-700 rounded-2xl bg-slate-100 px-2 py-1 text-sm">Habis</span>
                    </div>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $outOfStock }}</h2>
                </div>
                <div class="bento-card p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs uppercase tracking-[0.18em] text-slate-500">Nilai Persediaan</span>
                        <span class="text-emerald-600 rounded-2xl bg-emerald-50 px-2 py-1 text-sm">Terkini</span>
                    </div>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">Rp {{ number_format($inventoryValue, 0, ',', '.') }}</h2>
                </div>
            </div>
            <form id="productFilters" method="GET" action="{{ url('/products') }}" class="grid grid-cols-1 lg:grid-cols-4 gap-4">
                <div class="bento-card p-5">
                    <span class="text-xs uppercase tracking-[0.2em] text-slate-500">Kategori</span>
                    <select name="category_id" class="mt-4 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none shadow-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="bento-card p-5">
                    <span class="text-xs uppercase tracking-[0.2em] text-slate-500">Supplier</span>
                    <select name="supplier_id" class="mt-4 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none shadow-sm">
                        <option value="">Semua Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="bento-card p-5">
                    <span class="text-xs uppercase tracking-[0.2em] text-slate-500">Stok</span>
                    <select name="stock_status" class="mt-4 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none shadow-sm">
                        <option value="">Semua Status Stok</option>
                        <option value="in_stock" {{ request('stock_status') === 'in_stock' ? 'selected' : '' }}>Tersedia</option>
                        <option value="out_of_stock" {{ request('stock_status') === 'out_of_stock' ? 'selected' : '' }}>Habis</option>
                        <option value="low_stock" {{ request('stock_status') === 'low_stock' ? 'selected' : '' }}>Stok Rendah</option>
                    </select>
                </div>
                <div class="bento-card p-5 flex flex-col justify-between">
                    <div>
                        <span class="text-xs uppercase tracking-[0.2em] text-slate-500">Export</span>
                        <p class="mt-3 text-sm text-slate-600">Unduh laporan transaksi sesuai kebutuhan Anda.</p>
                    </div>
                    <div class="mt-4 grid gap-2">
                        <a href="{{ url('/reports/export/csv') }}" class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white hover:bg-emerald-700 transition">Ekspor CSV</a>
                        <a href="{{ url('/reports/export/excel') }}" class="inline-flex items-center justify-center rounded-2xl bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">Ekspor Excel</a>
                        <a href="{{ url('/reports/export/pdf') }}" class="inline-flex items-center justify-center rounded-2xl bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">Ekspor PDF</a>
                    </div>
                </div>
                <div class="lg:col-span-4 bento-card overflow-hidden">
                    <div class="p-6 border-b border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="rounded-2xl border border-emerald-600 bg-emerald-600 px-4 py-3 text-sm text-white hover:bg-emerald-700 transition">Terapkan Filter</button>
                            <a href="{{ url('/products') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 hover:bg-slate-100 transition">Atur Ulang</a>
                        </div>
                        <div class="text-sm text-slate-500">Kategori, Supplier, dan Status Stok dikelompokkan sesuai isi</div>
                    </div>
                </div>
            </form>
            <div class="mt-4 bento-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 uppercase text-xs tracking-[0.18em]">
                                <th class="px-6 py-4">Gambar</th>
                                <th class="px-6 py-4">Kode Produk</th>
                                <th class="px-6 py-4">Nama</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Supplier</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4">Stok</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @forelse($barangs as $barang)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-5">
                                        @if($barang->gambar)
                                            <img src="{{ asset('storage/barang/'.$barang->gambar) }}" alt="{{ $barang->nama }}" class="w-12 h-12 rounded-2xl object-cover">
                                        @else
                                            <div class="w-12 h-12 rounded-2xl bg-slate-100"></div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-slate-800 font-medium">{{ $barang->kode_barang }}</td>
                                    <td class="px-6 py-5 text-slate-900 font-semibold">{{ $barang->nama }}</td>
                                    <td class="px-6 py-5">
                                        @if($barang->category)
                                            <a href="{{ request()->fullUrlWithQuery(['category_id' => $barang->category_id]) }}" class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-slate-700 text-xs hover:bg-slate-200 transition">
                                                {{ $barang->category->nama }}
                                            </a>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700 text-xs">Tidak Berkategori</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-slate-500">{{ $barang->supplier?->nama ?? 'Tidak Diketahui' }}</td>
                                    <td class="px-6 py-5 text-slate-900">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                    <td class="px-6 py-5"><span class="font-semibold text-slate-900">{{ $barang->stok }}</span></td>
                                    <td class="px-6 py-5 text-right">
                                        @if(session('role') === 'admin')
                                            <a href="{{ route('barang.edit', $barang) }}" class="rounded-2xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200 transition">Ubah</a>
                                        @else
                                            <a href="{{ url('/stock') }}" class="rounded-2xl bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200 transition">Stok</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-10 text-center text-slate-500">Belum ada produk. Tambahkan produk baru untuk mulai mengisi inventaris.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
