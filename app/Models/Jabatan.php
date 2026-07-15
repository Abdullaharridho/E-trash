<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $fillable = [
        'nama_jabatan',
    ];

    /**
     * Relasi: 1 jabatan bisa dipakai banyak user
     */
    public function users()
    {
        return $this->hasMany(User::class, 'jabatan_id');
    }
}