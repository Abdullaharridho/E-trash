<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sampah;
use App\Models\Hibah;
use App\Models\Kegiatan;
use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        /*
    |--------------------------------------------------------------------------
    | Grafik Sampah Bulan Ini (per hari)
    |--------------------------------------------------------------------------
    */

        $grafikBulanIni = Penjualan::select(
            DB::raw('DAY(created_at) as hari'),
            DB::raw('SUM(total_berat) as total')
        )
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->where('status_pengambilan', 'selesai')
            ->groupBy('hari')
            ->orderBy('hari')
            ->get();

        $hari = [];
        $dataBulanIni = [];

        for ($i = 1; $i <= $now->daysInMonth; $i++) {

            $hari[] = $i;

            $dataBulanIni[] =
                $grafikBulanIni
                ->firstWhere('hari', $i)
                ->total ?? 0;
        }

        /*
    |--------------------------------------------------------------------------
    | Perbandingan Bulan Ini vs Bulan Lalu
    |--------------------------------------------------------------------------
    */

        $bulanIni = Penjualan::whereMonth(
            'created_at',
            $now->month
        )
            ->whereYear(
                'created_at',
                $now->year
            )
            ->where(
                'status_pengambilan',
                'selesai'
            )
            ->sum('total_berat');

        $bulanLalu = Penjualan::whereMonth(
            'created_at',
            $now->copy()->subMonth()->month
        )
            ->whereYear(
                'created_at',
                $now->copy()->subMonth()->year
            )
            ->where(
                'status_pengambilan',
                'selesai'
            )
            ->sum('total_berat');

        return view(
            'admin.index',
            compact(
                'hari',
                'dataBulanIni',
                'bulanIni',
                'bulanLalu'
            )
        );
    }
}
