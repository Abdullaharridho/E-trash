<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenggajianPetugas extends Model
{
    protected $table = 'penggajian_petugas';

    protected $fillable = [
        'petugas_id',
        'pengurus_id',
        'periode',
        'nominal',
        'status',
        'keterangan'
    ];

    public function petugas()
    {
        return $this->belongsTo(
            User::class,
            'petugas_id'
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