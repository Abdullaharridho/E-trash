<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Sampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with([
            'warga',
            'petugas.jabatan',
            'detail.sampah'
        ])
            ->where('warga_id', Auth::id())
            ->latest()
            ->get();

        return view(
            'warga.penjualan.index',
            compact('penjualan')
        );
    }

    public function tambah()
    {
        $sampah = Sampah::orderBy('nama_sampah')->get();

        return view(
            'warga.penjualan.tambah',
            compact('sampah')
        );
    }

        public function simpan(Request $request)
{
    $request->validate(

    [

        'tanggal_jual' =>
        'required|date',

        'tipe_pengiriman' =>
        'required|in:dijemput,diantar',

        'tempat_penjemputan' =>
        'required_if:tipe_pengiriman,dijemput|max:255',

        'metode_pencairan' =>
        'required_if:tipe_pengiriman,diantar|nullable|in:cash,saldo,hibah',

    ],

    [

        'required' =>
        ':attribute wajib diisi.',

        'required_if' =>
        ':attribute wajib diisi.',

        'date' =>
        ':attribute harus berupa tanggal yang valid.',

        'in' =>
        ':attribute tidak valid.',

        'max' =>
        ':attribute maksimal :max karakter.',

    ],

    [

        'tanggal_jual' =>
        'Tanggal penjualan',

        'tipe_pengiriman' =>
        'Tipe pengiriman',

        'tempat_penjemputan' =>
        'Tempat penjemputan',

        'metode_pencairan' =>
        'Metode pencairan',

    ]

);

    Penjualan::create([

        'warga_id' =>
        Auth::id(),

        'tanggal_jual' =>
        $request->tanggal_jual,

        'tipe_pengiriman' =>
        $request->tipe_pengiriman,

        'tempat_penjemputan' =>
        $request->tipe_pengiriman === 'dijemput'
            ? $request->tempat_penjemputan
            : null,

        'metode_pencairan' =>
        $request->tipe_pengiriman === 'diantar'
            ? $request->metode_pencairan
            : null,

        'petugas_id' =>
        null,

        'status_pengambilan' =>
        'pending',

        'status_pencairan' =>
        'pending',

        'total_berat' =>
        0,

        'total_harga' =>
        0,

    ]);

    return redirect()
        ->route('penjualan.index')
        ->with(
            'success',
            'Pengajuan penjualan berhasil dibuat dan menunggu diproses oleh petugas.'
        );
}

    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::with(
            'detail'
        )
            ->where(
                'warga_id',
                Auth::id()
            )
            ->findOrFail($id);

        $request->validate(

    [

        'tanggal_jual' =>
        'required|date',

        'tipe_pengiriman' =>
        'required|in:dijemput,diantar',

        'tempat_penjemputan' =>
        'required_if:tipe_pengiriman,dijemput|max:255',

        'metode_pencairan' =>
        'required_if:tipe_pengiriman,diantar|nullable|in:cash,saldo,hibah',

        'sampah_id' =>
        'required|array',

        'berat' =>
        'required|array',

    ],

    [

        'required' =>
        ':attribute wajib diisi.',

        'required_if' =>
        ':attribute wajib diisi.',

        'date' =>
        ':attribute harus berupa tanggal yang valid.',

        'array' =>
        ':attribute tidak valid.',

        'in' =>
        ':attribute tidak valid.',

        'max' =>
        ':attribute maksimal :max karakter.',

    ],

    [

        'tanggal_jual' =>
        'Tanggal penjualan',

        'tipe_pengiriman' =>
        'Tipe pengiriman',

        'tempat_penjemputan' =>
        'Tempat penjemputan',

        'metode_pencairan' =>
        'Metode pencairan',

        'sampah_id' =>
        'Jenis sampah',

        'berat' =>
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

            foreach (
                $request->sampah_id
                as $i => $id
            ) {

                $sampah =
                    Sampah::findOrFail($id);

                $subtotal =
                    $request->berat[$i]
                    *
                    $sampah->harga_per_kg;

                DetailPenjualan::create([

                    'penjualan_id' =>
                    $penjualan->id,

                    'sampah_id' =>
                    $id,

                    'berat' =>
                    $request->berat[$i],

                    'harga_per_kg' =>
                    $sampah->harga_per_kg,

                    'subtotal' =>
                    $subtotal,

                ]);

                $totalBerat +=
                    $request->berat[$i];

                $totalHarga +=
                    $subtotal;
            }

            $penjualan->update([

                'tanggal_jual' =>
                $request->tanggal_jual,

                'tipe_pengiriman' =>
                $request->tipe_pengiriman,

                'tempat_penjemputan' =>
                $request->tipe_pengiriman === 'dijemput'
                    ? $request->tempat_penjemputan
                    : null,

                'metode_pencairan' =>
                $request->tipe_pengiriman === 'diantar'
                    ? $request->metode_pencairan
                    : null,

                'total_berat' =>
                $totalBerat,

                'total_harga' =>
                $totalHarga,

                'status_pengambilan' =>
                $request->tipe_pengiriman === 'diantar'
                    ? 'selesai'
                    : 'pending',

                'status_pencairan' =>
                'pending',

            ]);
        });

        return redirect()
            ->route('penjualan.index')
            ->with(
                'success',
                'Data berhasil diperbarui.'
            );
    }
    public function edit($id)
{
    $penjualan = Penjualan::with([
        'detail.sampah'
    ])
        ->where('warga_id', Auth::id())
        ->findOrFail($id);

    $sampah = Sampah::orderBy('nama_sampah')->get();

    return view(
        'warga.penjualan.edit',
        compact('penjualan', 'sampah')
    );
}
}
