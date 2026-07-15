<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hibah extends Model
{
    protected $table = 'hibah';

    protected $fillable = [
        'penjualan_id',
        'warga_id',
        'nominal',
        'status',
        'keterangan',
        'jenis'
    ];

    public function penjualan()
    {
        return $this->belongsTo(
            Penjualan::class,
            'penjualan_id'
        );
    }

    public function warga()
    {
        return $this->belongsTo(
            User::class,
            'warga_id'
        );
    }
}