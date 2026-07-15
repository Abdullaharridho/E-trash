<?php

namespace App\Http\Controllers;

use App\Models\Hibah;
use App\Models\Penjualan;
use App\Models\Saldo;
use App\Models\TransaksiPerum;
use App\Models\PenggajianPetugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengurusPencairanController extends Controller
{


    public function index()
    {
        $penjualan = Penjualan::with([
            'warga',
            'petugas'
        ])

        ->where(function ($q) {

            // dijemput → harus selesai pengambilan
            $q->where(function ($a) {

                $a
                    ->where('tipe_pengiriman', 'dijemput')
                    ->where('status_pengambilan', 'selesai');
            })

            // diantar → langsung muncul
            ->orWhere(function ($a) {

                $a
                    ->where('tipe_pengiriman', 'diantar');
            });

        })

        ->latest()
        ->get();

        return view(
            'admin.pencairan.index',
            compact('penjualan')
        );
    }



    /*
    ======================
    DETAIL
    ======================
    */

    public function detail($id)
    {
        $penjualan = Penjualan::with([
            'warga',
            'petugas',
            'detail.sampah'
        ])
        ->findOrFail($id);

        return view(
            'admin.pencairan.detail',
            compact('penjualan')
        );
    }



    /*
    ======================
    FORM EDIT
    ======================
    */

    public function edit($id)
    {
        $penjualan = Penjualan::with([
            'warga',
            'petugas',
            'detail.sampah'
        ])
        ->findOrFail($id);


        if ($penjualan->status_pencairan == 'selesai') {

            return redirect()
                ->route('pencairan.index')
                ->with(
                    'error',
                    'Pencairan sudah selesai.'
                );
        }

        return view(
            'admin.pencairan.edit',
            compact('penjualan')
        );
    }



    /*
    ======================
    UPDATE METODE
    ======================
    */

    public function update(
        Request $request,
        $id
    ) {

        $request->validate(
    [

        'metode_pencairan' =>
            'required|in:cash,saldo,hibah'

    ],
    [

        'required' =>
            ':attribute wajib dipilih.',

        'in' =>
            ':attribute tidak valid.'

    ],
    [

        'metode_pencairan' =>
            'Metode pencairan'

    ]
);

        $penjualan =
            Penjualan::findOrFail($id);


        if (
            $penjualan->status_pencairan
            ==
            'selesai'
        ) {

            return back()
                ->with(
                    'error',
                    'Pencairan sudah selesai.'
                );
        }


        $penjualan->update([

            'metode_pencairan' =>
                $request->metode_pencairan,

            'status_pencairan' =>
                'pending'

        ]);


        return redirect()
            ->route('pencairan.index')
            ->with(
                'success',
                'Metode pencairan berhasil diperbarui.'
            );
    }



    /*
    ======================
    SETUJUI
    ======================
    */

    public function setujui($id)
    {
        try {

            DB::transaction(function ()
            use ($id) {

                $penjualan =
                    Penjualan::with(
                        'warga'
                    )
                    ->lockForUpdate()
                    ->findOrFail($id);



                /*
                REVISI:
                hanya dijemput yg wajib selesai
                */

                if (

                    $penjualan->tipe_pengiriman
                    ==
                    'dijemput'

                    &&

                    $penjualan->status_pengambilan
                    !=
                    'selesai'

                ) {

                    throw new \Exception(
                        'Pengambilan belum selesai.'
                    );
                }



                if (
                    $penjualan->status_pencairan
                    !=
                    'pending'
                ) {

                    throw new \Exception(
                        'Pencairan sudah diverifikasi.'
                    );
                }



                if (
                    !$penjualan->metode_pencairan
                ) {

                    throw new \Exception(
                        'Metode pencairan belum dipilih.'
                    );
                }



                /*
                SALDO
                */

                if (
                    $penjualan->metode_pencairan
                    ==
                    'saldo'
                ) {

                    $saldo =
                        Saldo::firstOrCreate(

                            [
                                'warga_id' =>
                                $penjualan->warga_id
                            ],

                            [
                                'saldo' => 0
                            ]

                        );


                    $saldo->increment(

                        'saldo',

                        $penjualan->total_harga

                    );
                }



                /*
                CASH
                */

                elseif (

                    $penjualan->metode_pencairan
                    ==
                    'cash'

                ) {

                    $totalHibah =
                        Hibah::where(
                            'status',
                            'diterima'
                        )->sum('nominal');


                    $pengeluaran =
                        TransaksiPerum::sum(
                            'nominal'
                        );


                    $gaji =
                        PenggajianPetugas::where(
                            'status',
                            'dibayar'
                        )->sum('nominal');


                    $sisaDana =
                        $totalHibah
                        -
                        $pengeluaran
                        -
                        $gaji;


                    if (

                        $penjualan->total_harga
                        >
                        $sisaDana

                    ) {

                        throw new \Exception(
                            'Dana kas tidak mencukupi.'
                        );
                    }



                    TransaksiPerum::create([

                        'user_id' =>
                        Auth::id(),

                        'tanggal' =>
                        now(),

                        'nama_transaksi' =>
                        'Pencairan tunai - '
                        .
                        $penjualan->warga->nama,

                        'nominal' =>
                        $penjualan->total_harga,

                        'keterangan' =>
                        'Pencairan hasil penjualan sampah',

                        'gambar' =>
                        null

                    ]);
                }



                /*
                HIBAH
                */

                elseif (

                    $penjualan->metode_pencairan
                    ==
                    'hibah'

                ) {

   Hibah::create([
    'warga_id' => $penjualan->warga_id,
    'penjualan_id' => $penjualan->id,
    'nominal' => $penjualan->total_harga,
    'jenis' => 'masuk',
    'status' => 'diterima',
    'keterangan' => 'Hasil penjualan sampah dari ' . $penjualan->warga->nama
]);
                }



                $penjualan->update([

                    'status_pencairan'
                    =>
                    'selesai'

                ]);

            });


            return redirect()
                ->route('pencairan.index')
                ->with(
                    'success',
                    'Pencairan berhasil disetujui.'
                );

        }

        catch (\Exception $e) {

            return redirect()
                ->route('pencairan.index')
                ->with(
                    'error',
                    $e->getMessage()
                );

        }

    }



    /*
    ======================
    TOLAK
    ======================
    */

    public function tolak($id)
    {
        $penjualan =
            Penjualan::findOrFail($id);


        if (

            $penjualan->status_pencairan
            !=
            'pending'

        ) {

            return back()

                ->with(

                    'error',

                    'Pencairan sudah diverifikasi.'

                );
        }


        $penjualan->update([

            'status_pencairan'
            =>
            'ditolak'

        ]);


        return redirect()

            ->route(
                'pencairan.index'
            )

            ->with(

                'success',

                'Pencairan berhasil ditolak.'

            );
    }

}