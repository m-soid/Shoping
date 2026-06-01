<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'jenis_pembayaran',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}