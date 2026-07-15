<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampah extends Model
{
    protected $table = 'sampah';

    protected $fillable = [
       'nama_sampah',
        'harga_per_kg',
        'gambar'
    ];
    public function detailPenjualan()
{
    return $this->hasMany(DetailPenjualan::class);
}
}
