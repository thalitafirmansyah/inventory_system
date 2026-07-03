<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_barang',
        'stok',
        'satuan',
        'harga_jual',
        'gambar'
    ];
}