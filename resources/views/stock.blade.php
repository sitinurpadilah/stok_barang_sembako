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
            <a href="{{ url('/stock') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 text-emerald-700 font-semibold">
                <span class="material-symbols-outlined">swap_horiz</span>
                Stock In/Out
            </a>
            <a href="{{ url('/reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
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
                <h1 class="text-3xl font-bold text-slate-900">Stock In / Stock Out</h1>
                <p class="mt-2 text-slate-500">Record incoming and outgoing stock movements for the store.</p>
            </div>
            <div class="flex gap-3">
                <button class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">
                    <span class="material-symbols-outlined">add</span>
                    Stock In
                </button>
                <button class="inline-flex items-center gap-2 rounded-2xl bg-slate-100 px-6 py-3 text-slate-700 font-semibold hover:bg-slate-200 transition">
                    <span class="material-symbols-outlined">remove</span>
                    Stock Out
                </button>
            </div>
        </header>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Today In</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">450</h2>
                </div>
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Today Out</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">312</h2>
                </div>
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Net Change</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">+138</h2>
                </div>
            </div>
            <div class="bento-card p-6 overflow-x-auto">
                <table class="min-w-full text-left divide-y divide-slate-200">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-[0.18em]">
                        <tr>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Quantity</th>
                            <th class="px-6 py-4">Warehouse</th>
                            <th class="px-6 py-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 text-slate-900">07 Jul 2026</td>
                            <td class="px-6 py-4 text-emerald-700">Stock In</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">Organic Honey (500g)</td>
                            <td class="px-6 py-4 text-slate-900">120 units</td>
                            <td class="px-6 py-4 text-slate-500">Main Store</td>
                            <td class="px-6 py-4 text-right"><span class="rounded-full bg-emerald-100 px-3 py-1 text-emerald-700 text-xs">Completed</span></td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 text-slate-900">07 Jul 2026</td>
                            <td class="px-6 py-4 text-rose-700">Stock Out</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">Free Range Eggs (Dozen)</td>
                            <td class="px-6 py-4 text-slate-900">50 units</td>
                            <td class="px-6 py-4 text-slate-500">Branch B</td>
                            <td class="px-6 py-4 text-right"><span class="rounded-full bg-rose-100 px-3 py-1 text-rose-700 text-xs">Completed</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
