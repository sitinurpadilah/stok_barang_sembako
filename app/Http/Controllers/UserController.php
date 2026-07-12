<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function index()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        $users = User::latest()->get();

        $totalUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        $staffUsers = User::where('role', 'staff')->count();

        return view('users', compact(
            'users',
            'totalUsers',
            'adminUsers',
            'staffUsers'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,staff',
            'status' => 'required|boolean',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $request->status,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required',
            'status' => 'required'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = $request->status;

        if ($request->password != '') {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')
            ->with('success','User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(
            new UserExport(),
            'laporan_pengguna_' . date('Ymd_His') . '.xlsx'
        );
    }

    public function exportPdf()
    {
        $users = User::latest()->get();

        $pdf = Pdf::loadView('pdf.users_report', compact('users'))
                ->setPaper('A4', 'landscape');

        return $pdf->download('laporan_pengguna_' . date('Ymd_His') . '.pdf');
    }
}