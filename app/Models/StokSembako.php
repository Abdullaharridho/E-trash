<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokSembako extends Model
{
    protected $table = 'stok_sembako';

    protected $fillable = [
        'sembako_id',
        'pengurus_id',
        'tanggal_pembelian',
        'jumlah',
        'harga_beli',
        'total',
        'keterangan',
        'gambar',
        'jenis'
    ];

    public function sembako()
    {
        return $this->belongsTo(
            Sembako::class,
            'sembako_id'
        );
    }

    public function pengurus()
    {
        return $this->belongsTo(
            User::class,
            'pengurus_id'
        );
    }
}