<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use Illuminate\Database\Seeder;

class JabatanSeeder extends Seeder
{
    public function run(): void
    {
        $jabatan = [
            'Ketua',
            'Super Admin',
            'Bendahara',
            'Sekretaris',
            'Anggota',
        ];

        foreach ($jabatan as $jabatan) {
            Jabatan::firstOrCreate([
                'nama_jabatan' => $jabatan
            ]);
        }
    }
}