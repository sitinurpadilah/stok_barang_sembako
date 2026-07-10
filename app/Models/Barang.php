<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory; 

    protected $fillable = [
        'kode_barang',
        'nama',
        'deskripsi',
        'gambar',
        'harga',
        'stok',
        'category_id',
        'supplier_id',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
