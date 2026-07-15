<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Kas extends Model
{
    protected $table = 'kas';

    protected $fillable = [
        'jenis',
        'nama',
        'nominal',
        'gambar',
        'user_id',
        'keterangan'
    ];

    /**
     * Relasi ke users
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}