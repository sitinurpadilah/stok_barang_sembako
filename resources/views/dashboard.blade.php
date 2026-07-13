<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9ff; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background: #ffffff; border-radius: 1rem; box-shadow: 0px 10px 24px rgba(15, 23, 42, 0.08); }
        .sidebar-link.active { background: #ecfdf5; color: #047857; }
        .sidebar-link:hover { background: #f8fafc; }
    </style>
</head>
<body class="text-slate-900">
    <div class="min-h-screen flex">
        <aside class="w-[260px] bg-white border-r border-slate-200 shadow-sm flex flex-col py-6 px-4">
            <div class="mb-8 flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-emerald-600 flex items-center justify-center text-white">
                    <span class="material-symbols-outlined">inventory_2</span>
                </div>
                <div>
                    <h1 class="text-xl font-semibold">FreshStock</h1>
                    <p class="text-sm text-slate-500">inventory Pro</p>
                </div>
            </div>
            <nav class="flex flex-col gap-2">
                <a href="{{ url('/dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-900 font-semibold">
                    <span class="material-symbols-outlined">dashboard</span>
                    Dasbor
                </a>
                <a href="{{ url('/products') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700">
                    <span class="material-symbols-outlined">inventory_2</span>
                    Produk
                </a>
                <a href="{{ url('/categories') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700">
                    <span class="material-symbols-outlined">category</span>
                    Kategori
                </a>
                <a href="{{ url('/suppliers') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700">
                    <span class="material-symbols-outlined">local_shipping</span>
                    Supplier
                </a>
                <!-- Stock In/Out intentionally removed for admin menu (handled by staff) -->
                <a href="{{ url('/reports') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700">
                    <span class="material-symbols-outlined">bar_chart</span>
                    Laporan
                </a>
                <a href="{{ url('/users') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700">
                    <span class="material-symbols-outlined">group</span>
                    Manajemen Pengguna
                </a>
            </nav>
            <div class="mt-auto pt-6 border-t border-slate-200">
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50">
                    <div class="w-11 h-11 rounded-full bg-slate-200"></div>
                    <div>
                        <p class="font-semibold">Admin</p>
                        <p class="text-xs text-slate-500">Manajer Inventaris</p>
                    </div>
                </div>
                <a href="{{ url('/logout') }}" class="mt-4 inline-flex items-center justify-center w-full rounded-2xl bg-rose-600 px-4 py-3 text-white font-semibold hover:bg-rose-700 transition">Keluar</a>
            </div>
        </aside>

        <main class="flex-1 bg-[#f8f9ff]">
            <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold">Ringkasan Dasbor</h1>
                    <p class="mt-1 text-slate-500">Metrik inventaris waktu nyata untuk Pusat Utama FreshStock.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">
                        <span class="material-symbols-outlined">refresh</span>
                        Segarkan
                    </button>
                </div>
            </header>

            <div class="p-8 space-y-8">
                <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4">
                    <div class="bento-card xl:col-span-1">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Total Produk</p>
                        <h2 class="text-3xl font-bold">{{ $totalProducts }}</h2>
                    </div>
                    <div class="bento-card xl:col-span-1">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Kategori</p>
                        <h2 class="text-3xl font-bold">{{ $totalCategories }}</h2>
                    </div>
                    <div class="bento-card xl:col-span-1">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Supplier</p>
                        <h2 class="text-3xl font-bold">{{ $totalSuppliers }}</h2>
                    </div>
                    <div class="bento-card xl:col-span-1">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Stok Masuk Hari Ini</p>
                        <div class="flex items-center gap-2">
                            <h2 class="text-3xl font-bold text-emerald-700">{{ $stockInToday }}</h2>
                            <span class="text-sm text-emerald-700">↑</span>
                        </div>
                    </div>
                    <div class="bento-card xl:col-span-1">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Stok Keluar Hari Ini</p>
                        <div class="flex items-center gap-2">
                            <h2 class="text-3xl font-bold text-rose-700">{{ $stockOutToday }}</h2>
                            <span class="text-sm text-rose-700">↓</span>
                        </div>
                    </div>
                    <div class="bento-card xl:col-span-1 bg-amber-100 border border-amber-200">
                        <p class="text-sm uppercase tracking-[0.2em] text-amber-700 mb-4">Peringatan Stok Rendah</p>
                        <h2 class="text-3xl font-bold text-amber-800">{{ $lowStockAlert }}</h2>
                    </div>
                </section>

                <section class="grid grid-cols-1 xl:grid-cols-12 gap-4">
                    <div class="xl:col-span-8 bento-card p-6 flex flex-col gap-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-xl font-semibold">Tren Inventaris Bulanan</h2>
                                <p class="text-sm text-slate-500">Perbandingan Masuk vs. Keluar</p>
                            </div>
                            <div class="flex rounded-2xl bg-slate-100 p-1 gap-1">
                                <button class="rounded-2xl bg-white px-3 py-2 text-sm font-semibold text-slate-900">Garis</button>
                                <button class="rounded-2xl px-3 py-2 text-sm font-semibold text-slate-500">Batang</button>
                            </div>
                        </div>
                        <div class="h-[330px]">
                            <canvas id="stockMovementChart"></canvas>
                        </div>
                    </div>
                    <div class="xl:col-span-4 bento-card p-6">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-xl font-semibold">Aktivitas Terbaru</h2>
                                <p class="text-sm text-slate-500">Perubahan dan pembaruan stok terbaru.</p>
                            </div>
                            <a href="{{ url('/stock') }}" class="text-sm font-semibold text-emerald-600 hover:underline">Lihat Semua</a>
                        </div>
                        <div class="space-y-4">
                            @foreach($recentTransaksis as $transaksi)
                            <div class="rounded-3xl bg-slate-50 p-4 shadow-sm">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $transaksi->jenis_transaksi === 'masuk' ? 'Masuk' : 'Keluar' }}: {{ $transaksi->barang->nama }}</p>
                                        <p class="text-sm text-slate-500">{{ $transaksi->jumlah }} unit • {{ $transaksi->tanggal->format('d M Y H:i') }}</p>
                                    </div>
                                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-700 border border-slate-200">{{ $transaksi->jenis_transaksi === 'masuk' ? 'Masuk' : 'Keluar' }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="xl:col-span-12 bento-card p-6">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-xl font-semibold">Status Inventaris: Item Kritis</h2>
                                <p class="text-sm text-slate-500">Produk yang mencapai batas minimum</p>
                            </div>
                            <a href="{{ url('/reports') }}"
                                class="inline-flex items-center gap-2 rounded-2xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">

                                    <span class="material-symbols-outlined">file_download</span>
                                    Ekspor Laporan
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left divide-y divide-slate-200">
                                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-[0.18em]">
                                    <tr>
                                        <th class="px-6 py-3">Nama Produk</th>
                                        <th class="px-6 py-3">Kode Produk</th>
                                        <th class="px-6 py-3">Stok Saat Ini</th>
                                        <th class="px-6 py-3">Batas Minimum</th>
                                        <th class="px-6 py-3">Kategori</th>
                                        <th class="px-6 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    @foreach($latestBarangs as $barang)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $barang->nama }}</td>
                                        <td class="px-6 py-4 text-slate-500">{{ $barang->kode_barang }}</td>
                                        <td class="px-6 py-4 text-slate-900">{{ $barang->stok }}</td>
                                        <td class="px-6 py-4 text-slate-500">10 unit</td>
                                        <td class="px-6 py-4 text-slate-900">{{ optional($barang->category)->nama ?? 'Tanpa Kategori' }}</td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('barang.edit', $barang) }}" class="inline-flex items-center gap-2 rounded-2xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 transition">Lihat</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($stockMovementLabels);
        const stockInData = @json($stockInData);
        const stockOutData = @json($stockOutData);

        const ctx = document.getElementById('stockMovementChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Stok masuk',
                        data: stockInData,
                        backgroundColor: '#22c55e',
                        borderRadius: 12,
                    },
                    {
                        label: 'Stok keluar',
                        data: stockOutData,
                        backgroundColor: '#ef4444',
                        borderRadius: 12,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                    },
                },
            },
        });
    </script>
</body>
</html>
