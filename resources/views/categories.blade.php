<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Categories</title>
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
            <a href="{{ url('/categories') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 text-emerald-700 font-semibold">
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
                <h1 class="text-3xl font-bold text-slate-900">Categories</h1>
                <p class="mt-2 text-slate-500">Manage product categories for the toko sembako inventory.</p>
            </div>
            <button class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">
                <span class="material-symbols-outlined">add</span>
                Add Category
            </button>
        </header>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Total Categories</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">42</h2>
                </div>
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Active Categories</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">36</h2>
                </div>
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Pending Review</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">06</h2>
                </div>
            </div>
            <div class="bento-card p-6 overflow-x-auto">
                <table class="min-w-full text-left divide-y divide-slate-200">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-[0.18em]">
                        <tr>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Description</th>
                            <th class="px-6 py-4">Product Count</th>
                            <th class="px-6 py-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-slate-900">Beverages</td>
                            <td class="px-6 py-4 text-slate-500">Cold drinks and bottled juices.</td>
                            <td class="px-6 py-4 text-slate-900">124</td>
                            <td class="px-6 py-4 text-right"><span class="rounded-full bg-emerald-100 px-3 py-1 text-emerald-700 text-xs">Active</span></td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-slate-900">Dairy & Eggs</td>
                            <td class="px-6 py-4 text-slate-500">Milk, cheese, eggs, and related goods.</td>
                            <td class="px-6 py-4 text-slate-900">86</td>
                            <td class="px-6 py-4 text-right"><span class="rounded-full bg-emerald-100 px-3 py-1 text-emerald-700 text-xs">Active</span></td>
                        </tr>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-slate-900">Bakery</td>
                            <td class="px-6 py-4 text-slate-500">Bread, pastries, and baked goods.</td>
                            <td class="px-6 py-4 text-slate-900">44</td>
                            <td class="px-6 py-4 text-right"><span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700 text-xs">Inactive</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
