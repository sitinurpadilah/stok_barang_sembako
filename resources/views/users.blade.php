<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Manajemen Pengguna</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9ff; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-card { background: #ffffff; border-radius: 1rem; box-shadow: 0px 10px 24px rgba(15, 23, 42, 0.08); }
    </style>
</head>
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
            <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">dashboard</span>
                Dasbor
            </a>
            <a href="{{ url('/products') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">inventory_2</span>
                Produk
            </a>
            <a href="{{ url('/categories') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">category</span>
                Kategori
            </a>
            <a href="{{ url('/suppliers') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">local_shipping</span>
                Supplier
            </a>
            <a href="{{ url('/stock') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">swap_horiz</span>
                Stok Masuk/Keluar
            </a>
            <a href="{{ url('/reports') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-700 hover:bg-slate-100 transition">
                <span class="material-symbols-outlined">assessment</span>
                Laporan
            </a>
            <a href="{{ url('/users') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 text-emerald-700 font-semibold">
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
    <main class="ml-[260px] flex-1 min-h-screen">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Manajemen Pengguna</h1>
                <p class="mt-2 text-slate-500">Kelola akses admin dan staf di dalam sistem inventaris.</p>
            </div>
            <button
                onclick="document.getElementById('addUserModal').classList.remove('hidden')"
                class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3 text-white font-semibold hover:bg-emerald-700 transition">

                <span class="material-symbols-outlined">person_add</span>
                Tambah Pengguna
            </button>
        </header>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Total Pengguna</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $totalUsers }}</h2>
                </div>
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Pengguna Admin</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $adminUsers }}</h2>
                </div>
                <div class="bento-card p-5">
                    <p class="text-sm uppercase tracking-[0.18em] text-slate-500">Pengguna Staf</p>
                    <h2 class="mt-4 text-3xl font-bold text-slate-900">{{ $staffUsers }}</h2>
                </div>
            </div>
            <div class="bento-card p-6 overflow-x-auto">
                <table class="min-w-full text-left divide-y divide-slate-200">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-[0.18em]">
                        <tr>
                            <th class="px-6 py-4">Nama</th>
                            <th class="px-6 py-4">Peran</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">

                    @forelse($users as $user)

                    <tr class="hover:bg-slate-50 transition-colors">

                        <td class="px-6 py-4 font-semibold text-slate-900">
                            {{ $user->name }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="capitalize">
                                {{ $user->role }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-slate-500">
                            {{ $user->email }}
                        </td>

                        <td class="px-6 py-4">
                            @if($user->status)
                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs">
                                    Aktif
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right">

                            <button
                                type="button"
                                onclick="editUser(
                                    {{ $user->id }},
                                    '{{ $user->name }}',
                                    '{{ $user->email }}',
                                    '{{ $user->role }}',
                                    {{ $user->status ? 'true' : 'false' }}
                                )"
                                class="rounded-2xl bg-yellow-500 px-3 py-2 text-white hover:bg-yellow-600">
                                Ubah
                            </button>

                            <form id="delete-form-{{ $user->id }}"
                                action="{{ route('users.destroy', $user) }}"
                                method="POST"
                                class="inline-block">

                                @csrf
                                @method('DELETE')

                            <button
                                type="button"
                                onclick="confirmDelete({{ $user->id }})"
                                class="rounded-2xl bg-red-600 px-3 py-2 text-white hover:bg-red-700 ml-2">

                                Hapus

                            </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center py-6 text-slate-500">
                            Belum ada data user.
                        </td>

                    </tr>

                    @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <div id="addUserModal"
        class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">

        <div class="bg-white rounded-3xl shadow-xl w-full max-w-lg p-8">

            <div class="flex justify-between items-center mb-6">

                <h2 id="modalTitle" class="text-2xl font-bold">
                    Tambah Pengguna
                </h2>

                <button
                    onclick="document.getElementById('addUserModal').classList.add('hidden')"
                    class="text-slate-500 hover:text-red-600 text-3xl">

                    &times;

                </button>

            </div>

            <form id="userForm" action="{{ route('users.store') }}" method="POST">

                @csrf

                <input type="hidden" name="_method" id="method" value="POST">

                <div class="space-y-5">

                    <div>

                        <label class="block mb-2 font-medium">
                            Nama
                        </label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    </div>

                    <div>

                        <label class="block mb-2 font-medium">
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    </div>

                    <div>

                        <label class="block mb-2 font-medium">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                    </div>

                    <div>

                        <label class="block mb-2 font-medium">
                            Role
                        </label>

                        <select
                            id="role"
                            name="role"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>

                        </select>

                    </div>

                    <div>

                        <label class="block mb-2 font-medium">
                            Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3">

                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>

                        </select>

                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8">

                    <button
                        type="button"
                        onclick="document.getElementById('addUserModal').classList.add('hidden')"
                        class="px-5 py-3 rounded-xl bg-slate-200">

                        Batal

                    </button>

                    <button
                        id="submitButton"
                        type="submit"
                        class="px-5 py-3 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    function confirmDelete(id){

        Swal.fire({
            title: 'Hapus User?',
            text: 'Data user yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'

        }).then((result)=>{

            if(result.isConfirmed){

                document.getElementById('delete-form-'+id).submit();

            }

        });

    }
    </script>

    @if(session('success'))
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session("success") }}',
        timer: 1800,
        showConfirmButton: false
    });
    </script>
    @endif

    <script>
        function editUser(id,name,email,role,status){

        document.getElementById('modalTitle').innerHTML="Ubah Pengguna";

        document.getElementById('userForm').action="/users/"+id;

        document.getElementById('method').value = "PUT";

        document.getElementById('name').value=name;
        document.getElementById('email').value=email;
        document.getElementById('role').value=role;
        document.getElementById('status').value=status ? 1 : 0;

        document.getElementById('password').value="";

        document.getElementById('addUserModal').classList.remove('hidden');

        }
    </script>

</body>
</html>
