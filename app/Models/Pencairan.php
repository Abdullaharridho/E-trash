<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pencairan extends Model
{
    protected $table =
        'pencairan';

    protected $fillable = [

        'warga_id',

        'pengurus_id',

        'nominal',

        'metode',

        'status',

        'tanggal_verifikasi',

        'tanggal_pencairan',

        'catatan'
    ];

    public function warga()
    {
        return $this->belongsTo(
            User::class,
            'warga_id'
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