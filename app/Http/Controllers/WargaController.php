<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\Hibah;

class WargaController extends Controller
{
    public function index()
{
    $pengurus = User::with('jabatan')
        ->where('role', 'pengurus')
        ->whereHas('jabatan', function ($q) {
            $q->where('nama_jabatan', '!=', 'Super Admin');
        })
        ->orderBy('jabatan_id')
        ->get();


    $petugas = User::with('jabatan')
        ->where('role', 'petugas')
        ->orderBy('nama')
        ->get();

   $totalWarga = User::where('role', 'warga')->count();
    $kegiatan = Kegiatan::latest()->get();


    $hibah = Hibah::latest()->get();

    $hibahChart = Hibah::selectRaw('MONTH(created_at) as bulan, SUM(nominal) as total')
        ->groupByRaw('MONTH(created_at)')
        ->orderByRaw('MONTH(created_at)')
        ->get();

    $labelHibah = [];
    $dataHibah = [];

    for ($bulan = 1; $bulan <= 12; $bulan++) {

        $labelHibah[] = date('M', mktime(0, 0, 0, $bulan, 1));

        $dataHibah[] = optional(
            $hibahChart->firstWhere('bulan', $bulan)
        )->total ?? 0;
    }

    return view('warga.index', [
        'pengurus'   => $pengurus,
        'petugas'    => $petugas,
        'kegiatan'   => $kegiatan,
        'hibah'      => $hibah,
        'labelHibah' => $labelHibah,
        'dataHibah'  => $dataHibah,
        'totalWarga' => $totalWarga,
    ]);
}
}
