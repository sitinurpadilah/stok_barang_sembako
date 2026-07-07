<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshStock | Barang</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9ff; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background: #ffffff; border-radius: 1rem; box-shadow: 0px 10px 24px rgba(15, 23, 42, 0.08); }
    </style>
</head>
<body class="min-h-screen text-slate-900">
    <div class="mx-auto max-w-[1300px] px-4 py-8">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold">Daftar Barang</h1>
                <p class="mt-2 text-slate-500">CRUD barang siap dipakai untuk manajemen stok.</p>
            </div>
            <a href="{{ route('barang.create') }}" class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-5 py-3 text-white font-semibold hover:bg-emerald-700 transition"> 
                <span class="material-symbols-outlined">add</span>
                Tambah Barang
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 px-5 py-4 text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-3xl bg-white shadow-sm">
            <table class="w-full min-w-[900px] border-separate border-spacing-y-3">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-sm uppercase tracking-[0.18em]">
                        <th class="px-6 py-4 text-left">Kode Barang</th>
                        <th class="px-6 py-4 text-left">Nama</th>
                        <th class="px-6 py-4 text-left">Harga</th>
                        <th class="px-6 py-4 text-left">Stok</th>
                        <th class="px-6 py-4 text-left">Gambar</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse($barangs as $barang)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $barang->kode_barang }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $barang->nama }}</td>
                            <td class="px-6 py-4 text-slate-700">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $barang->stok }}</td>
                            <td class="px-6 py-4 text-slate-700">
                                @if($barang->gambar)
                                    <img src="{{ asset('storage/barang/' . $barang->gambar) }}" alt="{{ $barang->nama }}" class="h-12 w-12 rounded-xl object-cover">
                                @else
                                    <span class="text-slate-400 text-sm">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('barang.edit', $barang) }}" class="mr-2 inline-flex rounded-2xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-700 hover:bg-slate-200 transition">Edit</a>
                                <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus barang ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-2xl bg-rose-600 px-3 py-2 text-sm text-white hover:bg-rose-700 transition">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
