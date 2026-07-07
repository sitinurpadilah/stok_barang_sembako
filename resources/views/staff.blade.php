<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Staff Dashboard</title>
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
            <a href="{{ url('/reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">assessment</span>
                Reports
            </a>
        </nav>
        <div class="mt-auto pt-6 border-t border-slate-200">
            <div class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50">
                <div class="w-11 h-11 rounded-full bg-slate-200"></div>
                <div>
                    <p class="font-semibold">Staff</p>
                    <p class="text-xs text-slate-500">Warehouse Team</p>
                </div>
            </div>
            <a href="{{ url('/logout') }}" class="mt-4 inline-flex items-center justify-center w-full rounded-2xl bg-rose-600 px-4 py-3 text-white font-semibold hover:bg-rose-700 transition">Logout</a>
        </div>
    </aside>
    <main class="ml-[260px] flex-1 min-h-screen">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
            <div class="relative w-full max-w-xl">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                <input class="w-full rounded-full border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm text-slate-700 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none" placeholder="Product lookup (Name, SKU, or Barcode)..." />
            </div>
            <div class="flex items-center gap-3">
                <button class="w-11 h-11 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <button class="w-11 h-11 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    <span class="material-symbols-outlined">settings</span>
                </button>
            </div>
        </header>
        <div class="px-8 py-8 space-y-8">
            <section class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Staff Dashboard</h1>
                    <p class="mt-2 text-slate-500">Welcome back, Alex. Here's the stock status for today.</p>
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
                    <h2 class="font-semibold text-slate-900">Stock In</h2>
                    <p class="mt-2 text-sm text-slate-500">Receive new items into inventory</p>
                </div>
                <div class="bento-card xl:col-span-2 p-6 flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined">remove_circle</span>
                    </div>
                    <h2 class="font-semibold text-slate-900">Stock Out</h2>
                    <p class="mt-2 text-sm text-slate-500">Fulfill orders or mark shrinkage</p>
                </div>
                <div class="bento-card xl:col-span-2 p-6 bg-emerald-950 text-white">
                    <div class="flex items-center gap-3">
                        <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-white">
                            <span class="material-symbols-outlined">person</span>
                        </div>
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-slate-200">Alex Rivera</p>
                            <p class="mt-1 font-semibold text-xl">Staff ID: #STR-4429</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="grid gap-4 lg:grid-cols-3">
                <div class="bento-card p-6">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Total Items Processed</p>
                    <h2 class="mt-4 text-3xl font-semibold text-slate-900">1,248</h2>
                    <p class="mt-2 text-sm text-emerald-600">+12% vs yesterday</p>
                </div>
                <div class="bento-card p-6">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Low Stock Alerts</p>
                    <h2 class="mt-4 text-3xl font-semibold text-slate-900">24</h2>
                    <p class="mt-2 text-sm text-rose-600">8 urgent</p>
                </div>
                <div class="bento-card p-6">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Avg. Processing Time</p>
                    <h2 class="mt-4 text-3xl font-semibold text-slate-900">4.2m</h2>
                    <p class="mt-2 text-sm text-slate-500">On target</p>
                </div>
            </section>
            <section class="grid gap-4 lg:grid-cols-12">
                <div class="lg:col-span-8 bento-card p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="font-semibold text-slate-900">Today's Activity</h2>
                        <a href="#" class="text-emerald-700 text-sm font-semibold hover:underline">View History</a>
                    </div>
                    <div class="space-y-4 overflow-y-auto custom-scrollbar max-h-[360px] pr-2">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 flex items-center gap-4">
                            <div class="w-14 h-14 rounded-3xl bg-white border border-slate-200 flex items-center justify-center">
                                <span class="material-symbols-outlined text-emerald-700">spa</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-slate-900">Organic Romaine Lettuce</p>
                                <p class="text-sm text-slate-500">SKU: FS-0091</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-emerald-700 text-xs">Stock In</span>
                                <p class="mt-2 font-semibold text-slate-900">+45 Units</p>
                                <p class="text-[11px] text-slate-500">10:45 AM</p>
                            </div>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 flex items-center gap-4">
                            <div class="w-14 h-14 rounded-3xl bg-white border border-slate-200 flex items-center justify-center">
                                <span class="material-symbols-outlined text-amber-700">local_shipping</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-slate-900">Cold Pressed Olive Oil</p>
                                <p class="text-sm text-slate-500">SKU: FS-1240</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-amber-700 text-xs">Stock Out</span>
                                <p class="mt-2 font-semibold text-slate-900">-12 Units</p>
                                <p class="text-[11px] text-slate-500">09:32 AM</p>
                            </div>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 flex items-center gap-4">
                            <div class="w-14 h-14 rounded-3xl bg-white border border-slate-200 flex items-center justify-center">
                                <span class="material-symbols-outlined text-emerald-700">egg</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-slate-900">Farm Fresh Eggs (Doz)</p>
                                <p class="text-sm text-slate-500">SKU: FS-0432</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-emerald-700 text-xs">Stock In</span>
                                <p class="mt-2 font-semibold text-slate-900">+100 Units</p>
                                <p class="text-[11px] text-slate-500">08:15 AM</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <div class="bento-card p-6">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-error">error</span>
                            <h2 class="font-semibold text-slate-900">Critical Stock Alerts</h2>
                        </div>
                        <div class="space-y-3">
                            <div class="rounded-3xl border border-rose-100 bg-rose-50 p-4">
                                <p class="font-semibold text-slate-900">Whole Milk (1L)</p>
                                <p class="text-sm text-rose-700 mt-1">Below safety threshold (15)</p>
                                <p class="text-[11px] text-slate-500 mt-2">2 left</p>
                                <a href="#" class="mt-3 inline-flex items-center gap-1 text-rose-700 text-sm font-semibold hover:underline">Log Inventory <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                            </div>
                            <div class="rounded-3xl border border-amber-100 bg-amber-50 p-4">
                                <p class="font-semibold text-slate-900">Bananas (KG)</p>
                                <p class="text-sm text-slate-700 mt-1">Batch #449 expiring in 24h</p>
                                <a href="#" class="mt-3 inline-flex items-center gap-1 text-amber-700 text-sm font-semibold hover:underline">Check Batch <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                            </div>
                            <div class="rounded-3xl border border-rose-100 bg-white p-4">
                                <p class="font-semibold text-slate-900">Chicken Breast</p>
                                <p class="text-sm text-rose-700 mt-1">Stock level reached zero</p>
                                <a href="#" class="mt-3 inline-flex items-center gap-1 text-rose-700 text-sm font-semibold hover:underline">Review Stock <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
