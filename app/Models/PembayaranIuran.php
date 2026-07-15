<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranIuran extends Model
{
    protected $table = 'pembayaran_iuran';

    protected $fillable = [
        'iuran_id',
        'user_id',
        'nominal',
        'status',
        'tanggal_bayar'
    ];

    public function iuran()
    {
        return $this->belongsTo(
            Iuran::class,
            'iuran_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}