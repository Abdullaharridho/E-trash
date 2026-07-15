<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    protected $table = 'pemasukan';

    protected $fillable = [
        'nama',
        'nominal',
        'gambar',
        'user_id',
        'keterangan'
    ];

     public function user()
    {
        return $this->belongsTo(User::class);
    }
}