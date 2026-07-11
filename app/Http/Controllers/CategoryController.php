<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected function authorizeAdmin()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') !== 'admin') {
            return redirect('/staff-dashboard')->with('error', 'Hanya admin yang bisa mengakses halaman kategori.');
        }

        return null;
    }

    public function index()
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $categories = Category::withCount('barangs')->get();
        $totalCategories = Category::count();
        $activeCategories = Category::where('status', 'active')->count();
        $inactiveCategories = Category::where('status', 'inactive')->count();

        return view('categories.index', compact('categories', 'totalCategories', 'activeCategories', 'inactiveCategories'));
    }

    public function create()
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        return view('categories.create');
    }

    public function store(Request $request)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        Category::create($request->only(['nama', 'deskripsi', 'status']));

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Category $category)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $category->update($request->only(['nama', 'deskripsi', 'status']));

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy(Category $category)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus');
    }
}
