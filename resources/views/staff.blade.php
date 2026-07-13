<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Dasbor Staf</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9ff; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background: #ffffff; border-radius: 1rem; box-shadow: 0px 10px 24px rgba(15, 23, 42, 0.08); }
        .custom-scrollbar::-webkit-scrollbar { width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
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
            <a href="{{ url('/staff-dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 text-emerald-700 font-semibold">
                <span class="material-symbols-outlined">dashboard</span>
                Dasbor
            </a>
            <a href="{{ url('/products') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">inventory_2</span>
                Daftar Produk
            </a>
            <a href="{{ url('/stock') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">swap_horiz</span>
                Stok Masuk/Keluar
            </a>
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
            <a href="{{ url('/logout') }}" class="mt-4 inline-flex items-center justify-center w-full rounded-2xl bg-rose-600 px-4 py-3 text-white font-semibold hover:bg-rose-700 transition">Keluar</a>
        </div>
    </aside>
    <main class="ml-[260px] flex-1 min-h-screen">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
            <div class="relative w-full max-w-xl">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                <input class="w-full rounded-full border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm text-slate-700 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none" placeholder="Pencarian Produk (Nama, SKU, atau Barcode)..." />
            </div>
            <div class="flex items-center gap-3">
                <button
                    onclick="toggleNotification()"
                    class="w-12 h-12 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center">
                    <span class="material-symbols-outlined">
                        notifications
                    </span>
                </button>

                <div id="notificationDropdown"
                    class="hidden absolute right-0 mt-3 w-96 bg-white rounded-2xl shadow-xl border border-slate-200 z-50">

                    <div class="px-5 py-4 border-b">
                        <h3 class="font-bold text-lg">
                            Notifikasi
                        </h3>
                    </div>

                    <div class="max-h-80 overflow-y-auto">

                        @forelse($recentTransaksis as $transaksi)

                            <div class="px-5 py-4 border-b hover:bg-slate-50">

                                <p class="font-semibold">
                                    {{ $transaksi->barang->nama }}
                                </p>

                                <p class="text-sm text-slate-500 mt-1">
                                    {{ ucfirst($transaksi->jenis_transaksi) }}
                                    {{ $transaksi->jumlah }} Unit
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $transaksi->tanggal->format('d M Y H:i') }}
                                </p>

                            </div>

                        @empty

                            <div class="p-5 text-center text-slate-500">
                                Tidak ada notifikasi.
                            </div>

                        @endforelse

                    </div>

                </div>

                <button class="w-11 h-11 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    <span class="material-symbols-outlined">settings</span>
                </button>
            </div>
        </header>
        <div class="px-8 py-8 space-y-8">
            <section class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Dasbor Staf</h1>
                    <p class="mt-2 text-slate-500">Ringkasan stok hari ini berdasarkan data transaksi terbaru.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 inline-flex items-center gap-2 text-sm text-slate-600">
                    <span class="material-symbols-outlined text-emerald-600">calendar_today</span>
                    08:00 AM - 04:00 PM
                </div>
            </section>
            <section class="grid grid-cols-1 gap-4 xl:grid-cols-6">
                <div class="bento-card xl:col-span-2 p-6 flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined">add_circle</span>
                    </div>
                    <h2 class="font-semibold text-slate-900">Stok Masuk Hari Ini</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $stockInToday }} unit tercatat</p>
                </div>
                <div class="bento-card xl:col-span-2 p-6 flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined">remove_circle</span>
                    </div>
                    <h2 class="font-semibold text-slate-900">Stok Keluar Hari Ini</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $stockOutToday }} unit tercatat</p>
                </div>
                <div class="bento-card xl:col-span-2 p-6 bg-emerald-950 text-white">
                    <div class="flex items-center gap-3">
                        <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-white">
                            <span class="material-symbols-outlined">person</span>
                        </div>
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-200">
                                {{ strtoupper(session('user') ?? 'Staff') }}
                            </p>

                            <p class="mt-1 font-semibold text-xl">
                                Staff Gudang
                            </p>

                        </div>
                    </div>
                </div>
            </section>
            <section class="grid gap-4 lg:grid-cols-3">
                <div class="bento-card p-6">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Total Item Diproses</p>
                    <h2 class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalItemsProcessed }}</h2>
                    <p class="mt-2 text-sm text-emerald-600">Jumlah transaksi tercatat</p>
                </div>
                <div class="bento-card p-6">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Peringatan Stok Rendah</p>
                    <h2 class="mt-4 text-3xl font-semibold text-slate-900">{{ $lowStockAlerts }}</h2>
                    <p class="mt-2 text-sm text-rose-600">Item dengan stok minim</p>
                </div>
                <div class="bento-card p-6">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Pergerakan Hari Ini</p>
                    <h2 class="mt-4 text-3xl font-semibold text-slate-900">{{ $stockInToday }} / {{ $stockOutToday }}</h2>
                    <p class="mt-2 text-sm text-slate-500">Masuk / keluar hari ini</p>
                </div>
            </section>
            <section class="grid gap-4 lg:grid-cols-12">
                <div class="lg:col-span-8 bento-card p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-semibold text-slate-900">Aktivitas Hari Ini</h2>
                        <a href="{{ url('/stock') }}" class="text-emerald-700 text-sm font-semibold hover:underline">Lihat Riwayat</a>
                    </div>
                    <div class="space-y-4 overflow-y-auto custom-scrollbar max-h-[360px] pr-2">
                        @forelse($recentTransaksis as $transaksi)
                            <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 flex items-center gap-4">
                                <div class="w-14 h-14 rounded-3xl bg-white border border-slate-200 flex items-center justify-center">
                                    <span class="material-symbols-outlined {{ $transaksi->jenis_transaksi === 'masuk' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $transaksi->jenis_transaksi === 'masuk' ? 'add_circle' : 'remove_circle' }}</span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-slate-900">{{ optional($transaksi->barang)->nama ?? 'Barang dihapus' }}</p>
                                    <p class="text-sm text-slate-500">{{ $transaksi->keterangan ?: 'Tanpa keterangan' }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex rounded-full {{ $transaksi->jenis_transaksi === 'masuk' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} px-3 py-1 text-xs">{{ $transaksi->jenis_transaksi === 'masuk' ? 'Stok Masuk' : 'Stok Keluar' }}</span>
                                    <p class="mt-2 font-semibold text-slate-900">{{ $transaksi->jenis_transaksi === 'masuk' ? '+' : '-' }}{{ $transaksi->jumlah }} Unit</p>
                                    <p class="text-[11px] text-slate-500">{{ $transaksi->tanggal ? $transaksi->tanggal->format('d M Y H:i') : '-' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-3xl border border-dashed border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">Belum ada transaksi.</div>
                        @endforelse
                    </div>
                </div>
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <div class="bento-card p-6">
                    <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-error">error</span>
                            <h2 class="font-semibold text-slate-900">Peringatan Stok Kritis</h2>
                        </div>
                        <div class="space-y-3">
                            @forelse($criticalItems as $item)
                                <div class="rounded-3xl border {{ $item->stok === 0 ? 'border-rose-100 bg-rose-50' : 'border-amber-100 bg-amber-50' }} p-4">
                                    <p class="font-semibold text-slate-900">{{ $item->nama }}</p>
                                    <p class="text-sm {{ $item->stok === 0 ? 'text-rose-700' : 'text-amber-700' }} mt-1">Stok saat ini: {{ $item->stok }}</p>
                                    <p class="text-[11px] text-slate-500 mt-2">Batas aman: 10 unit</p>
                                    <a href="{{ url('/stock') }}" class="mt-3 inline-flex items-center gap-1 {{ $item->stok === 0 ? 'text-rose-700' : 'text-amber-700' }} text-sm font-semibold hover:underline">Catat stok <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                                </div>
                            @empty
                                <div class="rounded-3xl border border-emerald-100 bg-emerald-50 p-4 text-sm text-emerald-700">Tidak ada item yang membutuhkan perhatian.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script>
    function toggleNotification(){

        document
            .getElementById('notificationDropdown')
            .classList
            .toggle('hidden');

    }

    window.onclick = function(e){

        if(!e.target.closest('.relative')){

            document
                .getElementById('notificationDropdown')
                ?.classList
                .add('hidden');
        }
    }
    </script>
</body>
</html>
