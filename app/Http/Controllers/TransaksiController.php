<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Sampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with([
            'warga',
            'petugas',
            'detail.sampah'
        ])
        ->latest()
        ->get();

        return view(
            'petugas.transaksi.index',
            compact('penjualan')
        );
    }

    public function detail($id)
    {
        $penjualan = Penjualan::with([
            'warga',
            'petugas',
            'detail.sampah'
        ])->findOrFail($id);

        return view(
            'petugas.transaksi.detail',
            compact('penjualan')
        );
    }

    public function proses($id)
    {
        $penjualan = Penjualan::with([
            'warga',
            'detail.sampah'
        ])->findOrFail($id);

        if ($penjualan->status_pengambilan !== 'pending') {

            return redirect()
                ->route('transaksi.index')
                ->with(
                    'error',
                    'Penjualan sudah diproses.'
                );
        }

        $sampah = Sampah::orderBy('nama_sampah')->get();

        return view(
            'petugas.transaksi.proses',
            compact(
                'penjualan',
                'sampah'
            )
        );
    }

    public function simpanProses(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);

        if ($penjualan->status_pengambilan !== 'pending') {

            return redirect()
                ->route('transaksi.index')
                ->with(
                    'error',
                    'Penjualan sudah diproses.'
                );
        }

        $request->validate([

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

], [

    'metode_pencairan.required' =>
        'Metode pencairan wajib dipilih.',

    'metode_pencairan.in' =>
        'Metode pencairan tidak valid.',

    'sampah_id.required' =>
        'Minimal satu jenis sampah harus dipilih.',

    'sampah_id.array' =>
        'Data sampah tidak valid.',

    'sampah_id.min' =>
        'Minimal satu jenis sampah harus dipilih.',

    'sampah_id.*.required' =>
        'Jenis sampah wajib dipilih.',

    'sampah_id.*.exists' =>
        'Data sampah tidak ditemukan.',

    'berat.required' =>
        'Berat sampah wajib diisi.',

    'berat.array' =>
        'Data berat tidak valid.',

    'berat.min' =>
        'Minimal satu data berat harus diisi.',

    'berat.*.required' =>
        'Berat sampah wajib diisi.',

    'berat.*.numeric' =>
        'Berat sampah harus berupa angka.',

    'berat.*.min' =>
        'Berat sampah minimal 0,1 kg.',

]);
        DB::transaction(function () use ($request, $penjualan) {

            $penjualan->detail()->delete();

            $totalBerat = 0;
            $totalHarga = 0;

            foreach ($request->sampah_id as $i => $sampahId) {

                $sampah = Sampah::findOrFail($sampahId);

                $berat = $request->berat[$i];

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

                'petugas_id' =>
                    Auth::id(),

                'metode_pencairan' =>
                    $request->metode_pencairan,

                'status_pengambilan' =>
                    'selesai',

                'status_pencairan' =>
                    'pending',

                'total_berat' =>
                    $totalBerat,

                'total_harga' =>
                    $totalHarga,

            ]);

        });

        return redirect()
            ->route('transaksi.index')
            ->with(
                'success',
                'Penjualan berhasil diproses.'
            );
    }
}