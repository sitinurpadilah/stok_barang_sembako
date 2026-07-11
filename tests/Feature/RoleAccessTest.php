<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_cannot_access_admin_pages(): void
    {
        session(['logged_in' => true, 'role' => 'staff', 'user' => 'staff']);

        $response = $this->get('/categories');

        $response->assertRedirect('/staff-dashboard');
    }

    public function test_admin_can_access_dashboard(): void
    {
        session(['logged_in' => true, 'role' => 'admin', 'user' => 'admin']);

        $response = $this->get('/dashboard');

        $response->assertStatus(200);
    }

    public function test_staff_dashboard_uses_real_inventory_data(): void
    {
        $barang = Barang::create([
            'kode_barang' => 'BRG-0001',
            'nama' => 'Beras',
            'deskripsi' => 'Beras premium',
            'harga' => 15000,
            'stok' => 5,
        ]);

        Transaksi::create([
            'barang_id' => $barang->id,
            'jenis_transaksi' => 'masuk',
            'jumlah' => 20,
            'tanggal' => now(),
            'keterangan' => 'Restock',
        ]);

        Transaksi::create([
            'barang_id' => $barang->id,
            'jenis_transaksi' => 'keluar',
            'jumlah' => 3,
            'tanggal' => now(),
            'keterangan' => 'Penjualan',
        ]);

        session(['logged_in' => true, 'role' => 'staff', 'user' => 'staff']);

        $response = $this->get('/staff-dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('totalItemsProcessed', 2);
        $response->assertViewHas('lowStockAlerts', 1);
        $response->assertViewHas('stockInToday', 20);
        $response->assertViewHas('stockOutToday', 3);
    }
}
