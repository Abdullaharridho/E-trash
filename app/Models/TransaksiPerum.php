<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPerum extends Model
{
    protected $table = 'transaksi_perum';

    protected $fillable = [
        'user_id',
        'sumber_dana',
        'tanggal',
        'nama_transaksi',
        'nominal',
        'keterangan',
        'gambar'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}