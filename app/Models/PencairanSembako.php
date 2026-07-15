<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PencairanSembako extends Model
{
    protected $table = 'pencairan_sembako';

    protected $fillable = [
        'warga_id',
        'pengurus_id',
        'sembako_id',
        'jumlah',
        'total_harga',
        'status',
        'tanggal_verifikasi',
        'tanggal_pencairan',
        'catatan'
    ];

    public function warga()
    {
        return $this->belongsTo(User::class, 'warga_id');
    }

    public function pengurus()
    {
        return $this->belongsTo(User::class, 'pengurus_id');
    }

    public function sembako()
    {
        return $this->belongsTo(Sembako::class);
    }
}