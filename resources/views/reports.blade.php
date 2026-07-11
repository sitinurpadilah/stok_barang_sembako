<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Reports</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9ff; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background: #ffffff; border-radius: 1rem; box-shadow: 0px 10px 24px rgba(15, 23, 42, 0.08); }
    </style>
</head>

<script>
function toggleExportMenu() {
    document.getElementById('exportMenu').classList.toggle('hidden');
}

document.addEventListener('click', function(e) {
    const button = document.getElementById('exportButton');
    const menu = document.getElementById('exportMenu');

    if (!button.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add('hidden');
    }
});
</script>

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
            <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a href="{{ url('/products') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">inventory_2</span>
                Products
            </a>
            <a href="{{ url('/categories') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">category</span>
                Categories
            </a>
            <a href="{{ url('/suppliers') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">local_shipping</span>
                Suppliers
            </a>
            <a href="{{ url('/stock') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">swap_horiz</span>
                Stock In/Out
            </a>
            <a href="{{ url('/reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 text-emerald-700 font-semibold">
                <span class="material-symbols-outlined">assessment</span>
                Reports
            </a>
            <a href="{{ url('/users') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">group</span>
                User Management
            </a>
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
                <h1 class="text-3xl font-bold text-slate-900">Reports</h1>
                <p class="mt-2 text-slate-500">Overview of inventory, sales, and stock movement metrics.</p>
            </div>

            <div class="relative inline-block text-left">
                <button
                    type="button"
                    id="exportButton"
                    onclick="toggleExportMenu()"
                    class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">

                    <span class="material-symbols-outlined">download</span>
                    Export
                    <span class="material-symbols-outlined text-base">expand_more</span>

                </button>

            <div
                id="exportMenu"
                class="hidden absolute right-0 mt-2 w-56 rounded-2xl bg-white shadow-xl border border-slate-200 overflow-hidden z-50">

                <a href="{{ url('/reports/export/excel?tanggal_awal='.request('tanggal_awal').'&tanggal_akhir='.request('tanggal_akhir')) }}"
                    class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50 transition">

                    <span class="material-symbols-outlined text-green-600">table_view</span>
                    Export Excel
                </a>

                <a href="{{ url('/reports/export/csv?tanggal_awal='.request('tanggal_awal').'&tanggal_akhir='.request('tanggal_akhir')) }}"
                    class="flex items-center gap-3 px-4 py-3 hover:bg-slate-100 transition">

                    <span class="material-symbols-outlined text-blue-600">description</span>
                    Export CSV
                </a>

                <a href="{{ url('/reports/export/pdf?tanggal_awal='.request('tanggal_awal').'&tanggal_akhir='.request('tanggal_akhir')) }}"
                    class="flex items-center gap-3 px-4 py-3 hover:bg-red-50 transition">

                    <span class="material-symbols-outlined text-red-600">picture_as_pdf</span>
                    Export PDF
                </a>
            </div>
        </div>
    </header>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Daily Movements</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $stockMovementsToday }}</h2>
                </div>
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Inventory Value</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">Rp {{ number_format($inventoryValue, 0, ',', '.') }}</h2>
                </div>
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Low Stock Items</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $lowStockItems }}</h2>
                </div>
            </div>


            <div class="bento-card p-6">
                <form method="GET" action="{{ url('/reports') }}" class="flex flex-wrap gap-4 items-end">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Tanggal Awal
                        </label>

                        <input
                            type="date"
                            name="tanggal_awal"
                            value="{{ request('tanggal_awal') }}"
                            class="rounded-xl border-slate-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Tanggal Akhir
                        </label>

                        <input
                            type="date"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                            class="rounded-xl border-slate-300">
                    </div>

                    <button
                        type="submit"
                        class="bg-emerald-600 text-white px-5 py-2 rounded-xl hover:bg-emerald-700">

                        Filter

                    </button>

                    <a
                        href="{{ url('/reports') }}"
                        class="bg-slate-300 px-5 py-2 rounded-xl">

                        Reset
                    </a>

                </form>
            </div>

            <div class="bento-card p-6 overflow-x-auto">
    <table class="min-w-full text-left divide-y divide-slate-200">
        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-[0.18em]">
            <tr>
                <th class="px-6 py-4">Tanggal</th>
                <th class="px-6 py-4">Barang</th>
                <th class="px-6 py-4">Jenis</th>
                <th class="px-6 py-4">Jumlah</th>
                <th class="px-6 py-4">Keterangan</th>
            </tr>
        </thead>

        <tbody class="bg-white">
            @forelse($transaksis as $transaksi)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        {{ $transaksi->tanggal->format('d M Y') }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $transaksi->barang->nama }}
                    </td>

                    <td class="px-6 py-4">
                        @if($transaksi->jenis_transaksi == 'masuk')
                            <span class="text-green-600 font-semibold">
                                Barang Masuk
                            </span>
                        @else
                            <span class="text-red-600 font-semibold">
                                Barang Keluar
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4">
                        {{ $transaksi->jumlah }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $transaksi->keterangan }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-slate-500">
                        Belum ada data transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>`