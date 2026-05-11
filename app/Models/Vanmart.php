<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vanmart extends Model
{
    protected $fillable = [
        'nama_barang',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'jenis_pembayaran',
    ];
}
