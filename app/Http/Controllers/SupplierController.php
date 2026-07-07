<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        $suppliers = Supplier::all();
        $totalSuppliers = $suppliers->count();
        $activeSuppliers = $suppliers->where('status', 'active')->count();
        $pendingSuppliers = $suppliers->where('status', 'inactive')->count();

        return view('suppliers.index', compact('suppliers', 'totalSuppliers', 'activeSuppliers', 'pendingSuppliers'));
    }

    public function create()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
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
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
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
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus');
    }
}
