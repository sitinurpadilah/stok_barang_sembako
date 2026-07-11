<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        $transaksis = Transaksi::with('barang')->latest()->get();
        $stockIn = Transaksi::where('jenis_transaksi', 'masuk')->sum('jumlah');
        $stockOut = Transaksi::where('jenis_transaksi', 'keluar')->sum('jumlah');
        $barangs = \App\Models\Barang::all();

        return view('transaksi.index', compact('transaksis', 'stockIn', 'stockOut', 'barangs'));
    }

    public function create()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        $barangs = Barang::all();

        return view('transaksi.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->jenis_transaksi === 'keluar' && $barang->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        Transaksi::create($request->only(['barang_id', 'jenis_transaksi', 'jumlah', 'tanggal', 'keterangan']));

        if ($request->jenis_transaksi === 'masuk') {
            $barang->increment('stok', $request->jumlah);
        } else {
            $barang->decrement('stok', $request->jumlah);
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function show(Transaksi $transaksi)
    {
        return view('transaksi.show', compact('transaksi'));
    }
}
