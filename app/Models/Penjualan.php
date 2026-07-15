<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [

        'warga_id',

        'petugas_id',

        'tanggal_jual',

        'tempat_penjemputan',

        'tipe_pengiriman',

        'total_berat',

        'total_harga',

        'status_pengambilan',

        'metode_pencairan',

        'status_pencairan',
    ];

    protected function casts(): array
    {
        return [

            'tanggal_jual' => 'date',

            'total_berat' => 'decimal:2',

            'total_harga' => 'decimal:2',

        ];
    }


    public function warga()
    {
        return $this->belongsTo(
            User::class,
            'warga_id'
        );
    }


    public function petugas()
    {
        return $this->belongsTo(
            User::class,
            'petugas_id'
        );
    }


    public function detail()
    {
        return $this->hasMany(
            DetailPenjualan::class,
            'penjualan_id'
        );
    }


    public function hibah()
    {
        return $this->hasOne(
            Hibah::class,
            'penjualan_id'
        );
    }
}
