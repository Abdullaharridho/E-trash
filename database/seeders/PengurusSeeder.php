<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PengurusSeeder extends Seeder
{
    
    public function run(): void
    {
        $super = Jabatan::where('nama_jabatan', 'Super Admin')->first();
        User::updateOrCreate(
            ['email' => 'ichu123'],
            [
                'nama'     => 'Diah Wahdini',
                'nik'      => '3513133454450001',
                'email'    => 'ichu123',
                'password' => Hash::make('12345678'),
                'role'     => 'pengurus',
                'status'   => 'aktif',
                'jabatan_id' => $super?->id,
                'alamat'   => 'Kalbar',
                'nomor_hp'   => '087465736738',
            ]
        );
    }
}