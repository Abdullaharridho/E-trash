<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Saldo;
use App\Models\Pencairan;
use App\Models\PencairanSembako;
use App\Models\Sembako;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaldoPengurusController extends Controller
{
    public function index()
    {
        $saldo = Saldo::where(
            'warga_id',
            Auth::id()
        )->first();

        $totalSaldo = $saldo?->saldo ?? 0;


        // Riwayat saldo masuk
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
        $pengeluaran = Pencairan::with([
            'pengurus'
        ])
        ->where(
            'warga_id',
            Auth::id()
        )
        ->latest()
        ->get();


        return view(
            'admin.saldo.pengurus.index',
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

        $totalSaldo = $saldo?->saldo ?? 0;

        return view(
            'admin.saldo.pengurus.tambah',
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
                'Nominal harus berupa angka.',

            'nominal.min' =>
                'Minimal pencairan Rp1.000.',

            'metode.required' =>
                'Metode pencairan wajib dipilih.',

        ]);


        $saldo = Saldo::where(
            'warga_id',
            Auth::id()
        )->first();


        if (!$saldo || $saldo->saldo <= 0) {

            return back()->with(
                'error',
                'Saldo belum tersedia.'
            );

        }


        if (
            $request->nominal >
            $saldo->saldo
        ) {

            return back()->with(
                'error',
                'Saldo tidak mencukupi.'
            );

        }


        $masihPending = Pencairan::where(
            'warga_id',
            Auth::id()
        )
        ->where(
            'status',
            'pending'
        )
        ->exists();


        if ($masihPending) {

            return back()->with(
                'error',
                'Masih ada pengajuan pencairan yang belum diproses.'
            );

        }


        Pencairan::create([

            'warga_id' => Auth::id(),

            'nominal' => $request->nominal,

            'metode' => $request->metode,

            'status' => 'pending',

            'catatan' => $request->catatan,

        ]);


        return redirect()
            ->route('saldo_pengurus.index')
            ->with(
                'success',
                'Pengajuan pencairan berhasil dikirim.'
            );
    }
    public function sembako()
{
    $saldo = Saldo::where(
        'warga_id',
        Auth::id()
    )->first();

    $totalSaldo = $saldo?->saldo ?? 0;

    $data = PencairanSembako::with([
        'sembako',
        'pengurus'
    ])
    ->where('warga_id', Auth::id())
    ->latest()
    ->get();

    return view(
        'admin.saldo.pengurus.sembako.index',
        compact(
            'data',
            'totalSaldo'
        )
    );
}
public function createSembako()
{
    $saldo = Saldo::where(
        'warga_id',
        Auth::id()
    )->first();

    $totalSaldo = $saldo?->saldo ?? 0;

    $sembako = Sembako::with('stok')
        ->latest()
        ->get();

    return view(
        'admin.saldo.pengurus.sembako.create',
        compact(
            'totalSaldo',
            'sembako'
        )
    );
}
public function storeSembako(Request $request)
{
    $request->validate([

        'items' => 'required|array|min:1',

        'items.*.sembako_id' => 'required|exists:sembako,id',

        'items.*.jumlah' => 'required|integer|min:1',

        'items.*.catatan' => 'nullable|string|max:500',

    ]);

    $saldo = Saldo::where(
        'warga_id',
        Auth::id()
    )->first();

    if (!$saldo) {

        return back()->with(
            'error',
            'Saldo tidak ditemukan.'
        );

    }

    $masihPending = PencairanSembako::where(
        'warga_id',
        Auth::id()
    )
    ->where(
        'status',
        'pending'
    )
    ->exists();

    if ($masihPending) {

        return back()->with(
            'error',
            'Masih ada pengajuan penukaran yang belum diproses.'
        );

    }

    $totalKeseluruhan = 0;

    /*
    |--------------------------------------------------------------------------
    | Hitung Total Keseluruhan
    |--------------------------------------------------------------------------
    */

    foreach ($request->items as $item) {

        $sembako = Sembako::findOrFail(
            $item['sembako_id']
        );

        $subtotal =
            $sembako->harga *
            $item['jumlah'];

        $totalKeseluruhan += $subtotal;

    }

    /*
    |--------------------------------------------------------------------------
    | Cek Saldo
    |--------------------------------------------------------------------------
    */

    if ($saldo->saldo < $totalKeseluruhan) {

        return back()->with(
            'error',
            'Saldo tidak mencukupi.'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | Cek Stok
    |--------------------------------------------------------------------------
    */

    foreach ($request->items as $item) {

        $sembako = Sembako::findOrFail(
            $item['sembako_id']
        );

        if (
            $sembako->stok_tersedia <
            $item['jumlah']
        ) {

            return back()->with(
                'error',
                'Stok ' .
                $sembako->nama .
                ' hanya tersedia ' .
                $sembako->stok_tersedia .
                ' ' .
                $sembako->volume .
                '.'
            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Semua Item
    |--------------------------------------------------------------------------
    */

    DB::transaction(function () use ($request) {

        foreach ($request->items as $item) {

            $sembako = Sembako::findOrFail(
                $item['sembako_id']
            );

            $subtotal =
                $sembako->harga *
                $item['jumlah'];

            PencairanSembako::create([

                'warga_id' => Auth::id(),

                'sembako_id' => $sembako->id,

                'jumlah' => $item['jumlah'],

                'total_harga' => $subtotal,

                'status' => 'pending',

                'catatan' => $item['catatan'] ?? null,

            ]);

        }

    });

    return redirect()
        ->route('saldo_pengurus.sembako')
        ->with(
            'success',
            'Pengajuan penukaran sembako berhasil dikirim.'
        );
}

}