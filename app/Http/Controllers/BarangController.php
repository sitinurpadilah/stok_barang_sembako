<?php

namespace App\Http\Controllers; 
 
use App\Models\Barang;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
 
class BarangController extends Controller 
{ 
    protected function authorizeAdmin()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') !== 'admin') {
            return redirect('/staff-dashboard')->with('error', 'Hanya admin yang bisa mengelola data barang.');
        }

        return null;
    }

    public function index() 
    { 
        $barangs = Barang::with(['category', 'supplier'])->get(); 
        return view('barang.index', compact('barangs')); 
    } 
 
    public function create() 
    { 
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        return view('barang.create', [
            'kodeBarang' => $this->generateKodeBarang(),
            'categories' => Category::where('status', 'active')->get(),
            'suppliers' => Supplier::where('status', 'active')->get(),
        ]);
    }

    protected function generateKodeBarang()
    {
        $lastBarang = Barang::orderBy('id', 'desc')->first();
        $lastNumber = 0;

        if ($lastBarang && preg_match('/(\d+)$/', $lastBarang->kode_barang, $matches)) {
            $lastNumber = intval($matches[1]);
        }

        return 'BRG-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'gambar' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('gambar');

        $data['category_id'] = $request->input('category_id');
        $data['supplier_id'] = $request->input('supplier_id');

        if (empty($data['kode_barang'])) {
            $data['kode_barang'] = $this->generateKodeBarang();
        }

        if ($request->hasFile('gambar')) {
            $imageName = time() . '.' . $request->gambar->extension();
            Storage::disk('public')->putFileAs('barang', $request->file('gambar'), $imageName);
            $data['gambar'] = $imageName;
        }

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function show(Barang $barang)
    {
        return view('barang.show', compact('barang'));
    } 
 
    public function edit(Barang $barang) 
    { 
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        return view('barang.edit', [
            'barang' => $barang,
            'categories' => Category::where('status', 'active')->get(),
            'suppliers' => Supplier::where('status', 'active')->get(),
        ]); 
    } 
 
    public function update(Request $request, Barang $barang) 
    { 
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        $request->validate([ 
            'kode_barang' => 'required|unique:barangs,kode_barang,'.$barang->id, 
            'nama' => 'required', 
            'harga' => 'required|numeric', 
            'stok' => 'required|integer', 
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'gambar' => 'image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]); 
 
$data = $request->except('gambar');
        $data['category_id'] = $request->input('category_id');
        $data['supplier_id'] = $request->input('supplier_id'); 
 
        if ($request->hasFile('gambar')) { 
            // Hapus gambar lama jika ada 
            if ($barang->gambar) { 
                Storage::disk('public')->delete('barang/'.$barang->gambar); 
            } 
             
            $imageName = time().'.'.$request->gambar->extension();   
            Storage::disk('public')->putFileAs('barang', $request->file('gambar'), $imageName); 
            $data['gambar'] = $imageName; 
        } 
 
        $barang->update($data); 
 
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui'); 
    } 
 
    public function destroy(Barang $barang) 
    { 
        $redirect = $this->authorizeAdmin();
        if ($redirect) {
            return $redirect;
        }

        if ($barang->gambar) { 
            Storage::delete('public/barang/'.$barang->gambar); 
        } 
         
        $barang->delete(); 
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus'); 
    } 
} 
