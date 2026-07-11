<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    protected function authorizeAdmin()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') !== 'admin') {
            return redirect('/staff-dashboard')->with('error', 'Hanya admin yang bisa mengakses halaman supplier.');
        }

        return null;
    }

    public function index()
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $suppliers = Supplier::all();
        $totalSuppliers = $suppliers->count();
        $activeSuppliers = $suppliers->where('status', 'active')->count();
        $pendingSuppliers = $suppliers->where('status', 'inactive')->count();

        return view('suppliers.index', compact('suppliers', 'totalSuppliers', 'activeSuppliers', 'pendingSuppliers'));
    }

    public function create()
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        Supplier::create($request->only(['nama', 'kontak', 'lokasi', 'status']));

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan');
    }

    public function edit(Supplier $supplier)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'kontak' => 'nullable|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $supplier->update($request->only(['nama', 'kontak', 'lokasi', 'status']));

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil diperbarui');
    }

    public function destroy(Supplier $supplier)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus');
    }
}
