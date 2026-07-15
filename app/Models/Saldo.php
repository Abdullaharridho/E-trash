<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    protected $table = 'saldo';

    protected $fillable = [
        'warga_id',
        'saldo'
    ];

    public function warga()
    {
        return $this->belongsTo(
            User::class,
            'warga_id'
        );
    }
}