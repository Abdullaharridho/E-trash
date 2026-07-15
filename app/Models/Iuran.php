<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Iuran extends Model
{
    protected $table = 'iuran';

    protected $fillable = [
        'pengurus_id',
        'nama_iuran',
        'nominal',
        'tanggal_mulai',
        'tanggal_jatuh_tempo',
        'keterangan',
        'status'
    ];

    public function pengurus()
    {
        return $this->belongsTo(
            User::class,
            'pengurus_id'
        );
    }

    public function pembayaran()
    {
        return $this->hasMany(
            PembayaranIuran::class,
            'iuran_id'
        );
    }
    
}