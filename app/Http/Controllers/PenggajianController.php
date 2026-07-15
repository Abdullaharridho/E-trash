<?php

namespace App\Http\Controllers;

use App\Models\Saldo;
use App\Models\User;
use App\Models\Kas;
use App\Models\PenggajianPetugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenggajianController extends Controller
{

    public function index()
    {
        $penggajian = PenggajianPetugas::with([
            'petugas',
            'pengurus'
        ])
        ->latest()
        ->get();


        return view(
            'admin.penggajian.index',
            compact('penggajian')
        );
    }


    public function tambah()
{
    $petugas = User::where(
        'role',
        'petugas'
    )
    ->where(
        'status',
        'aktif'
    )
    ->get();


    // Hitung total kas masuk
    $kasMasuk = Kas::where(
        'jenis',
        'masuk'
    )->sum('nominal');


    // Hitung total kas keluar
    $kasKeluar = Kas::where(
        'jenis',
        'keluar'
    )->sum('nominal');


    // Saldo kas saat ini
    $saldoKas = $kasMasuk - $kasKeluar;


    return view(
        'admin.penggajian.tambah',
        compact(
            'petugas',
            'saldoKas'
        )
    );
}

    public function simpan(Request $request)
    {
        $request->validate([

            'petugas_id' => [
                'required',
                'array'
            ],

            'petugas_id.*' => [
                'required',
                'exists:users,id'
            ],

            'periode' => [
                'required',
                'date'
            ],

            'nominal' => [
                'required',
                'array'
            ],

            'nominal.*' => [
                'required',
                'numeric',
                'min:1'
            ]

        ], [

            'petugas_id.required' =>
                'Petugas wajib dipilih.',

            'petugas_id.*.exists' =>
                'Data petugas tidak valid.',

            'periode.required' =>
                'Tanggal penggajian wajib diisi.',

            'nominal.required' =>
                'Nominal gaji wajib diisi.',

            'nominal.*.numeric' =>
                'Nominal harus berupa angka.',

            'nominal.*.min' =>
                'Nominal minimal Rp 1.'
        ]);


        /*
        |---------------------------------
        | Hitung saldo kas
        |---------------------------------
        */

        $kasMasuk = Kas::where(
            'jenis',
            'masuk'
        )->sum('nominal');


        $kasKeluar = Kas::where(
            'jenis',
            'keluar'
        )->sum('nominal');


        $saldoKas = $kasMasuk - $kasKeluar;


        /*
        |---------------------------------
        | Total pengajuan gaji
        |---------------------------------
        */

        $totalGaji = array_sum(
            $request->nominal
        );


        if ($totalGaji > $saldoKas) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Saldo kas tidak mencukupi untuk penggajian.'
                );
        }


        try {

            DB::transaction(function () use ($request) {


                foreach (
                    $request->petugas_id
                    as $index => $petugasId
                ) {


                    PenggajianPetugas::create([

                        'petugas_id' =>
                            $petugasId,

                        'periode' =>
                            $request->periode,

                        'nominal' =>
                            $request->nominal[$index],

                        'status' =>
                            'pending',

                        'keterangan' =>
                            'Penggajian Petugas'

                    ]);

                }

            });


            return redirect()
                ->route('penggajian.index')
                ->with(
                    'success',
                    'Data penggajian berhasil ditambahkan.'
                );


        } catch (\Exception $e) {


            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi kesalahan saat menyimpan penggajian.'
                );
        }
    }
        public function edit($id)
    {
        $penggajian = PenggajianPetugas::findOrFail($id);


        $petugas = User::where(
            'role',
            'petugas'
        )
        ->where(
            'status',
            'aktif'
        )
        ->get();


        return view(
            'admin.penggajian.edit',
            compact(
                'penggajian',
                'petugas'
            )
        );
    }


    public function update(Request $request, $id)
    {
        $penggajian = PenggajianPetugas::findOrFail($id);


        if ($penggajian->status == 'dibayar') {

            return redirect()
                ->route('penggajian.index')
                ->with(
                    'error',
                    'Data yang sudah dibayar tidak dapat diubah.'
                );

        }


        $request->validate([

            'petugas_id' => 'required|exists:users,id',

            'periode' => 'required|date',

            'nominal' => 'required|numeric|min:1'

        ], [

            'petugas_id.required' =>
                'Petugas wajib dipilih.',

            'periode.required' =>
                'Tanggal penggajian wajib diisi.',

            'nominal.required' =>
                'Nominal gaji wajib diisi.',

            'nominal.numeric' =>
                'Nominal harus berupa angka.',

            'nominal.min' =>
                'Nominal minimal Rp 1.'

        ]);


        $penggajian->update([

            'petugas_id' => $request->petugas_id,

            'periode' => $request->periode,

            'nominal' => $request->nominal,

            'keterangan' => 'Penggajian Petugas'

        ]);


        return redirect()
            ->route('penggajian.index')
            ->with(
                'success',
                'Data penggajian berhasil diperbarui.'
            );
    }


    public function bayar($id)
    {
        try {

            DB::transaction(function () use ($id) {


                $penggajian = PenggajianPetugas::with('petugas')
                    ->lockForUpdate()
                    ->findOrFail($id);


                /*
                |---------------------------------
                | Cek apakah sudah dibayar
                |---------------------------------
                */

                if ($penggajian->status == 'dibayar') {

                    throw new \Exception(
                        'Gaji sudah dibayarkan.'
                    );

                }


                /*
                |---------------------------------
                | Hitung saldo kas
                |---------------------------------
                */

                $kasMasuk = Kas::where(
                    'jenis',
                    'masuk'
                )->sum('nominal');


                $kasKeluar = Kas::where(
                    'jenis',
                    'keluar'
                )->sum('nominal');


                $saldoKas = $kasMasuk - $kasKeluar;


                /*
                |---------------------------------
                | Cek kecukupan kas
                |---------------------------------
                */

                if ($penggajian->nominal > $saldoKas) {

                    throw new \Exception(
                        'Saldo kas tidak mencukupi.'
                    );

                }


                /*
                |---------------------------------
                | Tambahkan saldo petugas
                |---------------------------------
                */

                $saldo = Saldo::firstOrCreate(

                    [
                        'warga_id' =>
                            $penggajian->petugas_id
                    ],

                    [
                        'saldo' => 0
                    ]

                );


                $saldo->increment(
                    'saldo',
                    $penggajian->nominal
                );


                /*
                |---------------------------------
                | Catat kas keluar
                |---------------------------------
                */

                Kas::create([

                    'jenis' => 'keluar',

                    'nama' =>
                        'Pembayaran Gaji Petugas',

                    'nominal' =>
                        $penggajian->nominal,

                    'user_id' =>
                        Auth::id(),

                    'keterangan' =>
                        'Pembayaran gaji petugas ' .
                        $penggajian->petugas->nama .
                        ' periode ' .
                        $penggajian->periode

                ]);


                /*
                |---------------------------------
                | Update status penggajian
                |---------------------------------
                */

                $penggajian->update([

                    'pengurus_id' =>
                        Auth::id(),

                    'status' =>
                        'dibayar'

                ]);

            });


            return redirect()
                ->route('penggajian.index')
                ->with(
                    'success',
                    'Gaji petugas berhasil dibayarkan.'
                );


        } catch (\Exception $e) {


            return redirect()
                ->route('penggajian.index')
                ->with(
                    'error',
                    $e->getMessage()
                );

        }
    }


    public function hapus($id)
    {
        $penggajian = PenggajianPetugas::findOrFail($id);


        if ($penggajian->status == 'dibayar') {

            return redirect()
                ->route('penggajian.index')
                ->with(
                    'error',
                    'Data yang sudah dibayar tidak dapat dihapus.'
                );

        }


        $penggajian->delete();


        return redirect()
            ->route('penggajian.index')
            ->with(
                'success',
                'Data penggajian berhasil dihapus.'
            );
    }

}