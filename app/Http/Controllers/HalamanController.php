<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Exports\TransaksiExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
class HalamanController extends Controller
{
    public function index()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') === 'staff') {
            return redirect('/staff-dashboard');
        }

        $totalProducts = Barang::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();
        $stockInToday = Transaksi::where('jenis_transaksi', 'masuk')->whereDate('tanggal', today())->sum('jumlah');
        $stockOutToday = Transaksi::where('jenis_transaksi', 'keluar')->whereDate('tanggal', today())->sum('jumlah');
        $lowStockAlert = Barang::where('stok', '<=', 10)->count();
        $topCategories = Category::withCount('barangs')->orderBy('barangs_count', 'desc')->take(5)->get();
        $latestBarangs = Barang::latest()->take(5)->get();
        $recentTransaksis = Transaksi::with('barang')->latest()->take(5)->take(5)->get();

        $stockMovementLabels = [];
        $stockInData = [];
        $stockOutData = [];

        for ($days = 6; $days >= 0; $days--) {
            $date = today()->subDays($days);
            $stockMovementLabels[] = $date->format('d M');
            $stockInData[] = Transaksi::where('jenis_transaksi', 'masuk')->whereDate('tanggal', $date)->sum('jumlah');
            $stockOutData[] = Transaksi::where('jenis_transaksi', 'keluar')->whereDate('tanggal', $date)->sum('jumlah');
        }

        $categoryLabels = $topCategories->pluck('nama');
        $categoryCounts = $topCategories->pluck('barangs_count');

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalSuppliers',
            'stockInToday',
            'stockOutToday',
            'lowStockAlert',
            'topCategories',
            'latestBarangs',
            'recentTransaksis',
            'stockMovementLabels',
            'stockInData',
            'stockOutData',
            'categoryLabels',
            'categoryCounts'
        ));
    }

    public function staffDashboard()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') !== 'staff') {
            return redirect('/dashboard');
        }

        $barangs = Barang::all();
        $totalItemsProcessed = Transaksi::count();
        $lowStockAlerts = Barang::where('stok', '<=', 10)->count();
        $stockInToday = Transaksi::where('jenis_transaksi', 'masuk')->whereDate('tanggal', today())->sum('jumlah');
        $stockOutToday = Transaksi::where('jenis_transaksi', 'keluar')->whereDate('tanggal', today())->sum('jumlah');
        $recentTransaksis = Transaksi::with('barang')->latest()->take(5)->get();
        $criticalItems = $barangs->where('stok', '<=', 10)->sortBy('stok')->take(3);

        return view('staff', compact(
            'barangs',
            'totalItemsProcessed',
            'lowStockAlerts',
            'stockInToday',
            'stockOutToday',
            'recentTransaksis',
            'criticalItems'
        ));
    }

    public function products(Request $request)
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        $categories = Category::where('status', 'active')->orderBy('nama')->get();
        $suppliers = Supplier::where('status', 'active')->orderBy('nama')->get();

        $query = Barang::with(['category', 'supplier']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($sub) use ($search) {
                $sub->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'in_stock':
                    $query->where('stok', '>', 0);
                    break;
                case 'out_of_stock':
                    $query->where('stok', 0);
                    break;
                case 'low_stock':
                    $query->where('stok', '>', 0)->where('stok', '<=', 10);
                    break;
            }
        }

        $barangs = $query->orderBy('category_id')->orderBy('nama')->get();

        $totalSkus = Barang::count();
        $lowStockAlerts = Barang::where('stok', '<=', 10)->count();
        $outOfStock = Barang::where('stok', 0)->count();
        $inventoryValue = Barang::all()->sum(function ($item) {
            return $item->harga * $item->stok;
        });

        return view('products', compact(
            'barangs',
            'categories',
            'suppliers',
            'totalSkus',
            'lowStockAlerts',
            'outOfStock',
            'inventoryValue'
        ));
    }

    public function categories()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') !== 'admin') {
            return redirect('/staff-dashboard')->with('error', 'Hanya admin yang bisa mengakses halaman kategori.');
        }

        return redirect()->route('categories.index');
    }

    public function suppliers()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') !== 'admin') {
            return redirect('/staff-dashboard')->with('error', 'Hanya admin yang bisa mengakses halaman supplier.');
        }

        return redirect()->route('suppliers.index');
    }

    public function stock()
    {
        return redirect()->route('transaksi.index');
    }

    public function reports(Request $request)
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') !== 'admin') {
            return redirect('/staff-dashboard')->with('error', 'Hanya admin yang bisa melihat laporan.');
        }

        $inventoryValue = Barang::all()->sum(function ($item) {
            return $item->harga * $item->stok;
        });
        $lowStockItems = Barang::where('stok', '<=', 10)->count();
        $stockMovementsToday = Transaksi::whereDate('tanggal', today())->count();
        $lastInventoryReport = now()->subDays(3);
        $lastMovementReport = now()->subDays(1);

        $categories = Category::where('status', 'active')->orderBy('nama')->get();
        $suppliers = Supplier::where('status', 'active')->orderBy('nama')->get();

        $productQuery = Barang::with(['category', 'supplier'])->latest();

        if ($request->filled('category_id')) {
            $productQuery->where('category_id', $request->category_id);
        }

        if ($request->filled('supplier_id')) {
            $productQuery->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'in_stock':
                    $productQuery->where('stok', '>', 0);
                    break;
                case 'out_of_stock':
                    $productQuery->where('stok', 0);
                    break;
                case 'low_stock':
                    $productQuery->where('stok', '>', 0)->where('stok', '<=', 10);
                    break;
            }
        }

        $products = $productQuery->get();

        $query = Transaksi::with('barang')->latest();

        if ($request->filled('tanggal_awal')) {
        $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $transaksis = $query->get();

        return view('reports', compact(
            'inventoryValue',
            'lowStockItems',
            'stockMovementsToday',
            'lastInventoryReport',
            'lastMovementReport',
            'categories',
            'suppliers',
            'products',
            'transaksis'
        ));
    }

    public function exportCsv(Request $request)
{
    if (!session()->has('logged_in') || session('logged_in') !== true) {
        return redirect('/login');
    }

    $query = Transaksi::with('barang')->latest();

    if ($request->filled('tanggal_awal')) {
        $query->whereDate('tanggal', '>=', $request->tanggal_awal);
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
    }

    if ($request->filled('category_id')) {
        $query->whereHas('barang', function ($q) use ($request) {
            $q->where('category_id', $request->category_id);
        });
    }

    if ($request->filled('supplier_id')) {
        $query->whereHas('barang', function ($q) use ($request) {
            $q->where('supplier_id', $request->supplier_id);
        });
    }

    if ($request->filled('stock_status')) {
        $query->whereHas('barang', function ($q) use ($request) {
            switch ($request->stock_status) {
                case 'in_stock':
                    $q->where('stok', '>', 0);
                    break;
                case 'out_of_stock':
                    $q->where('stok', 0);
                    break;
                case 'low_stock':
                    $q->where('stok', '>', 0)->where('stok', '<=', 10);
                    break;
            }
        });
    }

    $transaksis = $query->get();

    $filename = 'laporan_transaksi_' . date('Ymd_His') . '.csv';

    $headers = [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    ];

    return response()->stream(function () use ($transaksis) {

        $file = fopen('php://output', 'w');

        // Supaya Excel membaca UTF-8 dengan benar
        fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header
        fputcsv($file, [
            'No',
            'Tanggal',
            'Nama Barang',
            'Jenis Transaksi',
            'Jumlah',
            'Keterangan'
        ]);

        $no = 1;

        foreach ($transaksis as $transaksi) {

            fputcsv($file, [
                $no++,
                $transaksi->tanggal->format('d-m-Y'),
                $transaksi->barang->nama,
                ucfirst($transaksi->jenis_transaksi),
                $transaksi->jumlah,
                $transaksi->keterangan ?? '-'
            ]);

        }

        fclose($file);

    }, 200, $headers);
}

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new TransaksiExport($request),
            'laporan_transaksi.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $query = Transaksi::with('barang')->latest();

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        if ($request->filled('supplier_id')) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier_id);
            });
        }

        if ($request->filled('stock_status')) {
            $query->whereHas('barang', function ($q) use ($request) {
                switch ($request->stock_status) {
                    case 'in_stock':
                        $q->where('stok', '>', 0);
                        break;
                    case 'out_of_stock':
                        $q->where('stok', 0);
                        break;
                    case 'low_stock':
                        $q->where('stok', '>', 0)->where('stok', '<=', 10);
                        break;
                }
            });
        }

        $transaksis = $query->get();

        $pdf = Pdf::loadView('pdf.report', compact('transaksis'))
                ->setPaper('A4', 'landscape');

        return $pdf->download('laporan_transaksi.pdf');
    }
    public function users()
    {
        if (!session()->has('logged_in') || session('logged_in') !== true) {
            return redirect('/login');
        }

        if (session('role') !== 'admin') {
            return redirect('/staff-dashboard')->with('error', 'Hanya admin yang bisa mengakses manajemen user.');
        }

        return view('users');
    }

    public function login()
    {
        if (session()->has('logged_in') && session('logged_in') === true) {
            if (session('role') === 'staff') {
                return redirect('/staff-dashboard');
            }
            return redirect('/dashboard');
        }

        return view('login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|string',
        ]);

        $identity = trim($request->input('identity'));
        $password = $request->input('password');
        $role = $request->input('role');

        if ($role === 'staff' && $identity === 'staff' && $password === 'staff123') {
            session([
                'logged_in' => true,
                'role' => 'staff',
                'user' => 'staff',
            ]);

            return redirect('/staff-dashboard');
        }

        if ($role === 'admin' && $identity === 'dimas' && $password === 'dimas123') {
            session([
                'logged_in' => true,
                'role' => 'admin',
                'user' => 'dimas',
            ]);

            return redirect('/dashboard');
        }

        if ($role === 'admin' && $identity === 'admin' && $password === 'admin123') {
            session([
                'logged_in' => true,
                'role' => 'admin',
                'user' => 'admin',
            ]);

            return redirect('/dashboard');
        }

        return back()->withInput()->with('error', 'Email atau password salah. Gunakan admin / admin123 atau staff / staff123 untuk login.');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login');
    }
}

