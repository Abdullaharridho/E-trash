<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Sampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanPetugasController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with([
            'warga',
            'detail.sampah'
        ])
            ->where('warga_id', Auth::id())
            ->latest()
            ->get();

        return view(
            'petugas.penjualan.index',
            compact('penjualan')
        );
    }


    public function tambah()
    {
        $sampah = Sampah::orderBy('nama_sampah')
            ->get();

        return view(
            'petugas.penjualan.tambah',
            compact('sampah')
        );
    }


    public function simpan(Request $request)
    {
       $request->validate(

    [

        'tanggal_jual' =>
        'required|date',

        'metode_pencairan' =>
        'required|in:cash,saldo,hibah',

        'sampah_id' =>
        'required|array|min:1',

        'sampah_id.*' =>
        'required|exists:sampah,id',

        'berat' =>
        'required|array|min:1',

        'berat.*' =>
        'required|numeric|min:0.1',

    ],

    [

        'required' =>
        ':attribute wajib diisi.',

        'date' =>
        ':attribute harus berupa tanggal yang valid.',

        'array' =>
        ':attribute tidak valid.',

        'exists' =>
        ':attribute yang dipilih tidak valid.',

        'numeric' =>
        ':attribute harus berupa angka.',

        'min' =>
        ':attribute minimal :min.',

        'in' =>
        ':attribute tidak valid.',

    ],

    [

        'tanggal_jual' =>
        'Tanggal penjualan',

        'metode_pencairan' =>
        'Metode pencairan',

        'sampah_id' =>
        'Daftar sampah',

        'sampah_id.*' =>
        'Jenis sampah',

        'berat' =>
        'Berat sampah',

        'berat.*' =>
        'Berat sampah',

    ]

);


        DB::transaction(function () use ($request) {

            $penjualan = Penjualan::create([

                'warga_id' =>
                Auth::id(),

                'tanggal_jual' =>
                $request->tanggal_jual,

                'tipe_pengiriman' =>
                'diantar',

                'tempat_penjemputan' =>
                null,

                'metode_pencairan' =>
                $request->metode_pencairan,

                'status_pengambilan' =>
                'selesai',

                'status_pencairan' =>
                'pending',

                'total_berat' =>
                0,

                'total_harga' =>
                0,

            ]);


            $totalBerat = 0;
            $totalHarga = 0;


            foreach ($request->sampah_id as $index => $sampahId) {

                $sampah = Sampah::findOrFail($sampahId);

                $berat = $request->berat[$index];

                $subtotal = $berat * $sampah->harga_per_kg;


                DetailPenjualan::create([

                    'penjualan_id' =>
                    $penjualan->id,

                    'sampah_id' =>
                    $sampahId,

                    'berat' =>
                    $berat,

                    'harga_per_kg' =>
                    $sampah->harga_per_kg,

                    'subtotal' =>
                    $subtotal,

                ]);


                $totalBerat += $berat;
                $totalHarga += $subtotal;
            }


            $penjualan->update([

                'total_berat' =>
                $totalBerat,

                'total_harga' =>
                $totalHarga,

            ]);
        });


        return redirect()
            ->route('petugas.penjualan.index')
            ->with(
                'success',
                'Pengajuan penjualan sampah berhasil dibuat.'
            );
    }


    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::with('detail')
            ->where('warga_id', Auth::id())
            ->findOrFail($id);


       $request->validate(

    [

        'tanggal_jual' =>
        'required|date',

        'metode_pencairan' =>
        'required|in:cash,saldo,hibah',

        'sampah_id' =>
        'required|array|min:1',

        'sampah_id.*' =>
        'required|exists:sampah,id',

        'berat' =>
        'required|array|min:1',

        'berat.*' =>
        'required|numeric|min:0.1',

    ],

    [

        'required' =>
        ':attribute wajib diisi.',

        'date' =>
        ':attribute harus berupa tanggal yang valid.',

        'array' =>
        ':attribute tidak valid.',

        'exists' =>
        ':attribute yang dipilih tidak valid.',

        'numeric' =>
        ':attribute harus berupa angka.',

        'min' =>
        ':attribute minimal :min.',

        'in' =>
        ':attribute tidak valid.',

    ],

    [

        'tanggal_jual' =>
        'Tanggal penjualan',

        'metode_pencairan' =>
        'Metode pencairan',

        'sampah_id' =>
        'Daftar sampah',

        'sampah_id.*' =>
        'Jenis sampah',

        'berat' =>
        'Berat sampah',

        'berat.*' =>
        'Berat sampah',

    ]

);


        DB::transaction(function () use (
            $request,
            $penjualan
        ) {

            $penjualan
                ->detail()
                ->delete();


            $totalBerat = 0;
            $totalHarga = 0;


            foreach ($request->sampah_id as $index => $sampahId) {

                $sampah = Sampah::findOrFail($sampahId);

                $berat = $request->berat[$index];

                $subtotal = $berat * $sampah->harga_per_kg;


                DetailPenjualan::create([

                    'penjualan_id' =>
                    $penjualan->id,

                    'sampah_id' =>
                    $sampahId,

                    'berat' =>
                    $berat,

                    'harga_per_kg' =>
                    $sampah->harga_per_kg,

                    'subtotal' =>
                    $subtotal,

                ]);


                $totalBerat += $berat;
                $totalHarga += $subtotal;
            }


            $penjualan->update([

                'tanggal_jual' =>
                $request->tanggal_jual,

                'tipe_pengiriman' =>
                'diantar',

                'tempat_penjemputan' =>
                null,

                'metode_pencairan' =>
                $request->metode_pencairan,

                'total_berat' =>
                $totalBerat,

                'total_harga' =>
                $totalHarga,

                'status_pengambilan' =>
                'selesai',

                'status_pencairan' =>
                'pending',

            ]);
        });


        return redirect()
            ->route('petugas.penjualan.index')
            ->with(
                'success',
                'Data penjualan berhasil diperbarui.'
            );
    }
    public function edit($id)
    {
        $penjualan = Penjualan::with(
            'detail.sampah'
        )
            ->where(
                'warga_id',
                Auth::id()
            )
            ->findOrFail($id);


        // Cek apakah pencairan sudah selesai
        if ($penjualan->status_pencairan === 'selesai') {

            return redirect()
                ->route('petugas.penjualan.index')
                ->with(
                    'error',
                    'Penjualan tidak dapat diedit karena proses pencairan sudah selesai.'
                );
        }


        $sampah = Sampah::orderBy(
            'nama_sampah'
        )->get();


        return view(
            'petugas.penjualan.edit',
            compact(
                'penjualan',
                'sampah'
            )
        );
    }
}
