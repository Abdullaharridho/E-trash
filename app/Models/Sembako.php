<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sembako extends Model
{
    protected $table = 'sembako';

    protected $fillable = [
        'nama',
        'gambar',
        'harga',
        'volume',
        'pengurus_id',
    ];

    public function pengurus()
    {
        return $this->belongsTo(
            User::class,
            'pengurus_id'
        );
    }

    public function stok()
    {
        return $this->hasMany(
            StokSembako::class,
            'sembako_id'
        );
    }

    public function pencairan()
    {
        return $this->hasMany(
            PencairanSembako::class,
            'sembako_id'
        );
    }
    public function getStokTersediaAttribute()
{
    $stokMasuk = $this->stok()
        ->where('jenis', 'masuk')
        ->sum('jumlah');

    $stokKeluar = $this->stok()
        ->where('jenis', 'keluar')
        ->sum('jumlah');

    return $stokMasuk - $stokKeluar;
}
}