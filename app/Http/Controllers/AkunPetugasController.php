<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Penjualan;
use App\Models\Sampah;
use App\Models\TransaksiPerum;

class AkunPetugasController extends Controller
{
    public function index()
{
    $totalWarga = User::where('role', 'warga')->count();

    $totalSampah = Sampah::count();

    $totalPenjualan = Penjualan::count();

    // Total berat sampah yang sudah dikelola
    $totalBerat = DetailPenjualan::sum('berat');

    // ==========================
    // Grafik Penjualan per Bulan
    // ==========================

    $grafik = Penjualan::selectRaw('MONTH(created_at) as bulan')
        ->selectRaw('COUNT(*) as total')
        ->whereYear('created_at', now()->year)
        ->groupByRaw('MONTH(created_at)')
        ->orderByRaw('MONTH(created_at)')
        ->get();

    $labelBulan = [
        'Jan',
        'Feb',
        'Mar',
        'Apr',
        'Mei',
        'Jun',
        'Jul',
        'Agu',
        'Sep',
        'Okt',
        'Nov',
        'Des'
    ];

    $dataGrafik = [];

    for ($i = 1; $i <= 12; $i++) {

        $bulan = $grafik->firstWhere('bulan', $i);

        $dataGrafik[] = $bulan
            ? $bulan->total
            : 0;
    }

    return view(
        'petugas.index',
        compact(
            'totalWarga',
            'totalSampah',
            'totalPenjualan',
            'totalBerat',
            'labelBulan',
            'dataGrafik'
        )
    );
}
}