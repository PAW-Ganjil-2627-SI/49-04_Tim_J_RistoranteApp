<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';

    protected $fillable = [
        'nama_supplier',
        'jenis_pasokan',
        'alamat_toko',
        'kontak',
        'kategori_produk',
    ];
}