<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Stok Barang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .bento-card {
            background: #ffffff;
            border-radius: 1.25rem;
            padding: 1.5rem;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .bento-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
    </style>
</head>
<body class="bg-[#f8f9ff] text-slate-900 min-h-screen">
    <aside class="fixed inset-y-0 left-0 w-[260px] bg-white shadow-sm flex flex-col py-6 px-4 gap-6">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 bg-emerald-600 rounded-2xl flex items-center justify-center text-white">
                <span class="material-symbols-outlined">inventory_2</span>
            </div>
            <div>
                <h1 class="text-xl font-semibold text-slate-900">FreshStock</h1>
                <p class="text-sm text-slate-500">Inventory Pro</p>
            </div>
        </div>

        <nav class="flex flex-col gap-2">
            <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 rounded-2xl bg-emerald-50 text-emerald-700 px-4 py-3 font-semibold shadow-sm">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a href="{{ url('/products') }}" class="flex items-center gap-3 rounded-2xl text-slate-600 px-4 py-3 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">inventory_2</span>
                Products
            </a>
            <a href="{{ url('/categories') }}" class="flex items-center gap-3 rounded-2xl text-slate-600 px-4 py-3 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">category</span>
                Categories
            </a>
            <a href="{{ url('/suppliers') }}" class="flex items-center gap-3 rounded-2xl text-slate-600 px-4 py-3 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">local_shipping</span>
                Suppliers
            </a>
            <a href="{{ url('/stock') }}" class="flex items-center gap-3 rounded-2xl text-slate-600 px-4 py-3 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">swap_horiz</span>
                Stock In/Out
            </a>
            <a href="{{ url('/reports') }}" class="flex items-center gap-3 rounded-2xl text-slate-600 px-4 py-3 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">assessment</span>
                Reports
            </a>
            <a href="{{ url('/users') }}" class="flex items-center gap-3 rounded-2xl text-slate-600 px-4 py-3 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">group</span>
                User Management
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-slate-200">
            <div class="flex items-center gap-3">
                <img class="w-11 h-11 rounded-2xl object-cover border border-slate-200" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=80&q=80" alt="Profile" />
                <div>
                    <p class="font-semibold">Alex Rivera</p>
                    <p class="text-xs text-slate-500">Inventory Manager</p>
                </div>
            </div>
        </div>
    </aside>

    <main class="ml-[260px] min-h-screen">
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-sm border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
            <div class="w-full max-w-md relative">
                <span class="material-symbols-outlined text-slate-400 absolute left-3 top-1/2 -translate-y-1/2">search</span>
                <input type="text" placeholder="Search inventory, SKU, or suppliers..." class="w-full rounded-full border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm text-slate-700 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-200 outline-none" />
            </div>
            <div class="flex items-center gap-3">
                <button class="w-11 h-11 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition relative">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute right-1 top-1 w-2.5 h-2.5 rounded-full bg-rose-500 border border-white"></span>
                </button>
                <button class="w-11 h-11 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    <span class="material-symbols-outlined">settings</span>
                </button>
                <button class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-4 py-3 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                    <span class="material-symbols-outlined">add_circle</span>
                    New Entry
                </button>
            </div>
        </header>

        <div class="px-8 py-8 space-y-8">
            <section class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Dashboard Overview</h1>
                    <p class="mt-2 text-slate-500">Real-time inventory metrics for FreshStock Main Hub.</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 inline-flex items-center gap-2 text-sm text-slate-600">
                        <span class="material-symbols-outlined text-emerald-600">calendar_today</span>
                        Oct 24, 2023
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 xl:grid-cols-6">
                <div class="bento-card xl:col-span-1">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Total Products</p>
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="text-3xl font-semibold">1,284</h2>
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-700">+12%</span>
                    </div>
                </div>
                <div class="bento-card xl:col-span-1">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Categories</p>
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="text-3xl font-semibold">42</h2>
                        <span class="material-symbols-outlined text-slate-400">category</span>
                    </div>
                </div>
                <div class="bento-card xl:col-span-1">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Suppliers</p>
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="text-3xl font-semibold">18</h2>
                        <span class="material-symbols-outlined text-slate-400">local_shipping</span>
                    </div>
                </div>
                <div class="bento-card xl:col-span-1">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Stock In Today</p>
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="text-3xl font-semibold text-emerald-700">450</h2>
                        <span class="material-symbols-outlined text-emerald-700">arrow_upward</span>
                    </div>
                </div>
                <div class="bento-card xl:col-span-1">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-500 mb-4">Stock Out Today</p>
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="text-3xl font-semibold text-slate-700">312</h2>
                        <span class="material-symbols-outlined text-slate-700">arrow_downward</span>
                    </div>
                </div>
                <div class="bento-card xl:col-span-1 bg-amber-100 border border-amber-200">
                    <p class="text-sm uppercase tracking-[0.2em] text-slate-700 mb-4">Low Stock Alert</p>
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="text-3xl font-semibold text-amber-800">08</h2>
                        <span class="material-symbols-outlined text-amber-800 animate-pulse">warning</span>
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 lg:grid-cols-12">
                <div class="lg:col-span-8 bento-card flex flex-col min-h-[420px]">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">Monthly Inventory Trends</h2>
                            <p class="text-sm text-slate-500">Inflow vs. outflow comparison</p>
                        </div>
                        <div class="inline-flex rounded-2xl border border-slate-200 bg-slate-50 p-1">
                            <button class="rounded-2xl bg-white px-4 py-2 text-sm font-semibold text-emerald-700">Line</button>
                            <button class="rounded-2xl px-4 py-2 text-sm text-slate-600 hover:bg-white transition">Bar</button>
                        </div>
                    </div>
                    <div class="flex flex-1 items-end gap-3 px-2">
                        <div class="flex-1 rounded-3xl bg-emerald-100 h-24 relative group hover:bg-emerald-200 transition">
                            <div class="absolute inset-x-0 bottom-0 bg-emerald-600/15 h-4/6 rounded-t-3xl"></div>
                            <span class="absolute -top-8 left-1/2 -translate-x-1/2 rounded-full bg-slate-900 px-2 py-1 text-[10px] text-white opacity-0 group-hover:opacity-100">Jun</span>
                        </div>
                        <div class="flex-1 rounded-3xl bg-emerald-100 h-32 relative group hover:bg-emerald-200 transition">
                            <div class="absolute inset-x-0 bottom-0 bg-emerald-600/15 h-5/6 rounded-t-3xl"></div>
                            <span class="absolute -top-8 left-1/2 -translate-x-1/2 rounded-full bg-slate-900 px-2 py-1 text-[10px] text-white opacity-0 group-hover:opacity-100">Jul</span>
                        </div>
                        <div class="flex-1 rounded-3xl bg-emerald-100 h-40 relative group hover:bg-emerald-200 transition">
                            <div class="absolute inset-x-0 bottom-0 bg-emerald-600/15 h-4/6 rounded-t-3xl"></div>
                            <span class="absolute -top-8 left-1/2 -translate-x-1/2 rounded-full bg-slate-900 px-2 py-1 text-[10px] text-white opacity-0 group-hover:opacity-100">Aug</span>
                        </div>
                        <div class="flex-1 rounded-3xl bg-emerald-100 h-36 relative group hover:bg-emerald-200 transition">
                            <div class="absolute inset-x-0 bottom-0 bg-emerald-600/15 h-5/6 rounded-t-3xl"></div>
                            <span class="absolute -top-8 left-1/2 -translate-x-1/2 rounded-full bg-slate-900 px-2 py-1 text-[10px] text-white opacity-0 group-hover:opacity-100">Sep</span>
                        </div>
                        <div class="flex-1 rounded-3xl bg-emerald-100 h-52 relative group hover:bg-emerald-200 transition border border-dashed border-emerald-300">
                            <div class="absolute inset-x-0 bottom-0 bg-emerald-700/20 h-3/4 rounded-t-3xl"></div>
                            <span class="absolute -top-8 left-1/2 -translate-x-1/2 rounded-full bg-emerald-700 px-2 py-1 text-[10px] text-white">Oct</span>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-4 bento-card flex flex-col">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-slate-900">Recent Activity</h2>
                        <a href="#" class="text-emerald-700 text-sm font-semibold hover:underline">View All</a>
                    </div>
                    <div class="space-y-5 overflow-y-auto max-h-[350px] pr-2">
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center"> <span class="material-symbols-outlined">add</span> </div>
                            <div>
                                <p class="font-semibold text-slate-900">Stock In: Fresh Avocados</p>
                                <p class="text-sm text-slate-500">+200 units • Supplier: GreenFarms</p>
                                <p class="mt-1 text-[11px] text-slate-400">10 mins ago</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center"> <span class="material-symbols-outlined">remove</span> </div>
                            <div>
                                <p class="font-semibold text-slate-900">Stock Out: Almond Milk</p>
                                <p class="text-sm text-slate-500">-50 units • Order #8821</p>
                                <p class="mt-1 text-[11px] text-slate-400">45 mins ago</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center"> <span class="material-symbols-outlined">edit</span> </div>
                            <div>
                                <p class="font-semibold text-slate-900">Price Update: Whole Grain Bread</p>
                                <p class="text-sm text-slate-500">Update by Manager Alex</p>
                                <p class="mt-1 text-[11px] text-slate-400">2 hours ago</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-11 h-11 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center"> <span class="material-symbols-outlined">add</span> </div>
                            <div>
                                <p class="font-semibold text-slate-900">Stock In: Organic Lemons</p>
                                <p class="text-sm text-slate-500">+150 units • Supplier: Citrus Valley</p>
                                <p class="mt-1 text-[11px] text-slate-400">3 hours ago</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-12 bento-card">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-5">
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">Inventory Status: Critical Items</h2>
                            <p class="text-sm text-slate-500">Products reaching minimum threshold levels</p>
                        </div>
                        <button class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                            <span class="material-symbols-outlined text-slate-700">file_download</span>
                            Export Report
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-2">
                            <thead>
                                <tr class="text-slate-500 text-[12px] uppercase tracking-[0.16em]">
                                    <th class="px-4 py-3 font-semibold">Product Name</th>
                                    <th class="px-4 py-3 font-semibold">SKU</th>
                                    <th class="px-4 py-3 font-semibold">Current Stock</th>
                                    <th class="px-4 py-3 font-semibold">Threshold</th>
                                    <th class="px-4 py-3 font-semibold">Category</th>
                                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="group bg-slate-50 hover:bg-slate-100 transition rounded-3xl">
                                    <td class="px-4 py-5 rounded-l-3xl">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-2xl bg-slate-100 flex items-center justify-center text-emerald-600">
                                                <span class="material-symbols-outlined">grocery</span>
                                            </div>
                                            <span class="font-semibold text-slate-900">Organic Honey (500g)</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-5 text-slate-500">HON-092-23</td>
                                    <td class="px-4 py-5">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                            <span class="font-semibold text-rose-600">12 units</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-5 text-slate-500">25 units</td>
                                    <td class="px-4 py-5"><span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">Pantry</span></td>
                                    <td class="px-4 py-5 rounded-r-3xl text-right">
                                        <div class="inline-flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button class="p-2 rounded-2xl text-emerald-700 hover:bg-emerald-50"><span class="material-symbols-outlined">add_shopping_cart</span></button>
                                            <button class="p-2 rounded-2xl text-slate-500 hover:bg-slate-100"><span class="material-symbols-outlined">visibility</span></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="group bg-slate-50 hover:bg-slate-100 transition rounded-3xl">
                                    <td class="px-4 py-5 rounded-l-3xl">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-2xl bg-slate-100 flex items-center justify-center text-emerald-600">
                                                <span class="material-symbols-outlined">egg</span>
                                            </div>
                                            <span class="font-semibold text-slate-900">Free Range Eggs (Dozen)</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-5 text-slate-500">EGG-114-01</td>
                                    <td class="px-4 py-5">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                                            <span class="font-semibold text-orange-600">45 units</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-5 text-slate-500">50 units</td>
                                    <td class="px-4 py-5"><span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">Dairy</span></td>
                                    <td class="px-4 py-5 rounded-r-3xl text-right">
                                        <div class="inline-flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button class="p-2 rounded-2xl text-emerald-700 hover:bg-emerald-50"><span class="material-symbols-outlined">add_shopping_cart</span></button>
                                            <button class="p-2 rounded-2xl text-slate-500 hover:bg-slate-100"><span class="material-symbols-outlined">visibility</span></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="group bg-slate-50 hover:bg-slate-100 transition rounded-3xl">
                                    <td class="px-4 py-5 rounded-l-3xl">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-2xl bg-slate-100 flex items-center justify-center text-emerald-600">
                                                <span class="material-symbols-outlined">restaurant</span>
                                            </div>
                                            <span class="font-semibold text-slate-900">Unsalted Butter (250g)</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-5 text-slate-500">BTR-402-99</td>
                                    <td class="px-4 py-5">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                            <span class="font-semibold text-rose-600">08 units</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-5 text-slate-500">30 units</td>
                                    <td class="px-4 py-5"><span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">Dairy</span></td>
                                    <td class="px-4 py-5 rounded-r-3xl text-right">
                                        <div class="inline-flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button class="p-2 rounded-2xl text-emerald-700 hover:bg-emerald-50"><span class="material-symbols-outlined">add_shopping_cart</span></button>
                                            <button class="p-2 rounded-2xl text-slate-500 hover:bg-slate-100"><span class="material-symbols-outlined">visibility</span></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <footer class="px-8 py-8 text-center text-slate-500 text-sm">
            FreshStock Inventory Management System v4.2.0 • Last sync: 2 mins ago
        </footer>
    </main>
</body>
</html>
