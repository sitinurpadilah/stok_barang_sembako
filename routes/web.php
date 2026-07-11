<?php
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::resource('barang', BarangController::class);
Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('suppliers', SupplierController::class)->except(['show']);
Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store']);
Route::get('/stock', [TransaksiController::class, 'index']);
Route::get('/reports/export/csv', [HalamanController::class, 'exportCsv']);
Route::get('/reports/export/excel', [HalamanController::class, 'exportExcel']);
Route::get('/reports/export/pdf', [HalamanController::class, 'exportPdf']);

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [HalamanController::class, 'login']);
Route::post('/login', [HalamanController::class, 'authenticate']);
Route::get('/logout', [HalamanController::class, 'logout']);
Route::get('/dashboard', [HalamanController::class, 'index']);
Route::get('/staff-dashboard', [HalamanController::class, 'staffDashboard']);
Route::get('/products', [HalamanController::class, 'products']);
Route::get('/reports', [HalamanController::class, 'reports']);
Route::resource('users', UserController::class);
Route::get('/halaman', [HalamanController::class, 'index']);
Route::get('/reports', [HalamanController::class, 'reports']);
 