<?php

namespace App\Http\Controllers;

use App\Models\PembayaranIuran;
use App\Models\Saldo;
use App\Models\Penjualan;
use App\Models\Pencairan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WargaSaldoController extends Controller
{
    public function index()
{
    
    $saldo = Saldo::where(
        'warga_id',
        Auth::id()
    )->first();


    $totalSaldo = $saldo
        ? $saldo->saldo
        : 0;


    // Riwayat saldo masuk dari penjualan sampah
    $riwayat = Penjualan::with([
        'detail.sampah'
    ])
        ->where(
            'warga_id',
            Auth::id()
        )
        ->where(
            'metode_pencairan',
            'saldo'
        )
        ->where(
            'status_pencairan',
            'selesai'
        )
        ->latest()
        ->get();


    // Riwayat pencairan
    $pencairan = Pencairan::with([
        'pengurus'
    ])
        ->where(
            'warga_id',
            Auth::id()
        )
        ->get();
  


    // Riwayat pembayaran iuran yang sudah lunas
    $iuran = PembayaranIuran::with([
        'iuran.pengurus'
    ])
        ->where(
            'user_id',
            Auth::id()
        )
        ->where(
            'status',
            'lunas'
        )
        ->get();


    // Gabungkan seluruh pengeluaran saldo
    $pengeluaran = collect();
    


    foreach ($pencairan as $item) {
        

        $pengeluaran->push([

            'tanggal' =>
            $item->created_at,

            'jenis' =>
            'Pencairan',

            'keterangan' =>
            'Pencairan metode ' .
            $item->metode,

            'nominal' =>
            $item->nominal,

            'status' =>
            $item->status,

            'pengurus' =>
            $item->pengurus->nama ?? '-',

        ]);

    }


    foreach ($iuran as $item) {

        $pengeluaran->push([

            'tanggal' =>
            $item->tanggal_bayar,

            'jenis' =>
            'Pembayaran Iuran',

            'keterangan' =>
            'Pembayaran ' .
            $item->iuran->nama_iuran,

            'nominal' =>
            $item->nominal,

            'status' =>
            'lunas',

            'pengurus' =>
optional($item->iuran->pengurus)->nama ?? '-',
        ]);

    }


    $pengeluaran = $pengeluaran
        ->sortByDesc('tanggal')
        ->values();


    return view(
        'warga.saldo.index',
        compact(
            'totalSaldo',
            'riwayat',
            'pengeluaran'
        )
    );
}

    public function formPencairan()
    {
        $saldo = Saldo::where(
            'warga_id',
            Auth::id()
        )->first();

        $totalSaldo =
            $saldo?->saldo ?? 0;

        return view(
            'warga.saldo.pencairan',
            compact(
                'totalSaldo'
            )
        );
    }

    public function ajukanPencairan(
        Request $request
    ) {
        $request->validate([

            'nominal' => [
                'required',
                'numeric',
                'min:1000'
            ],

            'metode' => [
                'required',
                'in:cash,hibah'
            ],

            'catatan' => [
                'nullable',
                'max:500'
            ],

        ], [

            'nominal.required' =>
            'Nominal wajib diisi.',

            'nominal.numeric' =>
            'Nominal harus angka.',

            'nominal.min' =>
            'Minimal pencairan Rp 1.000.',

            'metode.required' =>
            'Metode pencairan wajib dipilih.',
        ]);


        $saldo = Saldo::where(
            'warga_id',
            Auth::id()
        )->first();


        if (!$saldo || $saldo->saldo <= 0) {

            return back()
                ->with(
                    'error',
                    'Saldo belum tersedia.'
                );
        }


        if (
            $request->nominal >
            $saldo->saldo
        ) {

            return back()
                ->with(
                    'error',
                    'Saldo tidak mencukupi.'
                );
        }


        $masihPending =
            Pencairan::where(
                'warga_id',
                Auth::id()
            )
            ->where(
                'status',
                'pending'
            )
            ->exists();


        if ($masihPending) {

            return back()
                ->with(
                    'error',
                    'Masih ada pengajuan yang belum diproses.'
                );
        }


        Pencairan::create([

            'warga_id' =>
            Auth::id(),

            'nominal' =>
            $request->nominal,

            'metode' =>
            $request->metode,

            'status' =>
            'pending',

            'catatan' =>
            $request->catatan,

        ]);


        return redirect()
            ->route('warga.saldo')
            ->with(
                'success',
                'Pengajuan pencairan berhasil dikirim.'
            );
    }
}
