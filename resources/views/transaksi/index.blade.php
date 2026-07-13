<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Stock In/Out</title>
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
                    <p class="font-semibold">
                        {{ session('user') ?? 'Staff' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Staff Gudang
                    </p>
                </div>
            </div>
            <a href="{{ url('/logout') }}" class="mt-4 inline-flex items-center justify-center w-full rounded-2xl bg-rose-600 px-4 py-3 text-white font-semibold hover:bg-rose-700 transition">Logout</a>
        </div>
    </aside>

    <main class="ml-[260px] flex-1 min-h-screen">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Stock In/Out</h1>
                <p class="mt-2 text-slate-500">Record incoming and outgoing stock movements for the store.</p>
            </div>
            <a href="{{ route('transaksi.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">
                <span class="material-symbols-outlined">add</span>
                Tambah Transaksi
            </a>
        </header>
        <div class="p-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bento-card p-5">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Stock In</p>
                            <h2 class="mt-4 text-3xl font-bold text-emerald-700">{{ $stockIn }}</h2>
                        </div>
                        <div class="bento-card p-5">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Stock Out</p>
                            <h2 class="mt-4 text-3xl font-bold text-rose-700">{{ $stockOut }}</h2>
                        </div>
                        <div class="bento-card p-5">
                            <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Net Change</p>
                            <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $stockIn - $stockOut }}</h2>
                        </div>
                    </div>

                    <div class="bento-card p-6 overflow-x-auto">
                        <table class="min-w-full text-left divide-y divide-slate-200">
                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-[0.18em]">
                                <tr>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4">Jenis</th>
                                    <th class="px-6 py-4">Produk</th>
                                    <th class="px-6 py-4">Jumlah</th>
                                    <th class="px-6 py-4">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                @forelse($transaksis as $transaksi)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 text-slate-900">{{ $transaksi->tanggal->format('d M Y H:i') }}</td>
                                    <td class="px-6 py-4 text-{{ $transaksi->jenis_transaksi === 'masuk' ? 'emerald' : 'rose' }}-700">{{ ucfirst($transaksi->jenis_transaksi) }}</td>
                                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $transaksi->barang->nama }}</td>
                                    <td class="px-6 py-4 text-slate-900">{{ $transaksi->jumlah }}</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $transaksi->keterangan }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada transaksi. Tambah stok masuk atau keluar terlebih dahulu.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <aside class="lg:col-span-1">
                    <div class="bento-card p-6">
                        <h3 class="font-semibold text-lg text-slate-900 mb-4">Form Stock In / Stock Out</h3>
                        @if(session('success'))
                            <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-emerald-700">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-rose-700">{{ session('error') }}</div>
                        @endif
                        <form action="{{ route('transaksi.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-700">Produk</span>
                                <select name="barang_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 focus:border-emerald-400 focus:outline-none" required>
                                    <option value="">Pilih produk</option>
                                    @foreach($barangs as $barang)
                                        <option value="{{ $barang->id }}">{{ $barang->nama }} ({{ $barang->kode_barang }}) — stok: {{ $barang->stok }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-700">Jenis</span>
                                <select name="jenis_transaksi" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3" required>
                                    <option value="masuk">Stock In</option>
                                    <option value="keluar">Stock Out</option>
                                </select>
                            </label>
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-700">Jumlah</span>
                                <input type="number" name="jumlah" min="1" value="1" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3" required>
                            </label>
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-700">Tanggal</span>
                                <input type="datetime-local" name="tanggal" value="{{ now()->format('Y-m-d\\TH:i') }}" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3" required>
                            </label>
                            <label class="block">
                                <span class="text-sm font-semibold text-slate-700">Keterangan</span>
                                <input type="text" name="keterangan" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3" placeholder="(opsional)">
                            </label>
                            <div class="flex gap-2">
                                <button type="submit" class="flex-1 inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-4 py-3 text-white font-semibold">Simpan</button>
                                <a href="{{ route('transaksi.create') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-3 text-slate-700">Form Lengkap</a>
                            </div>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </main>
</body>
</html>
