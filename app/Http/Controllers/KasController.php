<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use Illuminate\Http\Request;

class KasController extends Controller
{
    /**
     * TAMPILKAN DATA + SUMMARY CARD
     */
    public function index()
    {
        $kas = Kas::latest()->get();

        // TOTAL PEMASUKAN
        $totalMasuk = Kas::where('jenis', 'masuk')->sum('nominal');

        // TOTAL PENGELUARAN
        $totalKeluar = Kas::where('jenis', 'keluar')->sum('nominal');

        // SALDO
        $saldo = $totalMasuk - $totalKeluar;

        return view('admin.kas.index', compact(
            'kas',
            'totalMasuk',
            'totalKeluar',
            'saldo'
        ));
    }
}