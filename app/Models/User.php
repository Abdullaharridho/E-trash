<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'nik',
        'email',
        'password',
        'role',
        'status',
        'alamat',
        'nomor_hp',
         'jabatan_id', 
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function penjualanWarga()
    {
        return $this->hasMany(Penjualan::class, 'warga_id');
    }

    public function penjualanPetugas()
    {
        return $this->hasMany(Penjualan::class, 'petugas_id');
    }
    public function saldo()
    {
        return $this->hasOne(
            Saldo::class,
            'warga_id'
        );
    }
    public function hibah()
    {
        return $this->hasMany(
            Hibah::class,
            'warga_id'
        );
    }
    public function gajiPetugas()
    {
        return $this->hasMany(
            PenggajianPetugas::class,
            'petugas_id'
        );
    }
    public function penggajianDiproses()
    {
        return $this->hasMany(
            PenggajianPetugas::class,
            'pengurus_id'
        );
    }
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }
    public function sembako()
{
    return $this->hasMany(
        Sembako::class,
        'pengurus_id'
    );
}
}
