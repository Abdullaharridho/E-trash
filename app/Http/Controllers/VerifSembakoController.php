<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\PencairanSembako;
use App\Models\Saldo;
use App\Models\StokSembako;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifSembakoController extends Controller
{
    /**
     * Menampilkan daftar pengajuan yang masih pending
     */
    public function index()
    {
        $data = PencairanSembako::with([
            'warga',
            'sembako'
        ])
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.verifsembako.index', compact('data'));
    }

    /**
     * Approve penukaran sembako
     */
    public function approve($id)
    {
        try {

            DB::transaction(function () use ($id) {

                $data = PencairanSembako::with([
                    'warga',
                    'sembako'
                ])->findOrFail($id);

                if ($data->status != 'pending') {
                    throw new \Exception('Pengajuan sudah diproses.');
                }


                $saldo = Saldo::where(
                    'warga_id',
                    $data->warga_id
                )->first();

                if (!$saldo) {
                    throw new \Exception('Saldo warga tidak ditemukan.');
                }

                if ($saldo->saldo < $data->total_harga) {
                    throw new \Exception('Saldo warga tidak mencukupi.');
                }

                $stokMasuk = StokSembako::where(
                    'sembako_id',
                    $data->sembako_id
                )
                    ->where('jenis', 'masuk')
                    ->sum('jumlah');

                $stokKeluar = StokSembako::where(
                    'sembako_id',
                    $data->sembako_id
                )
                    ->where('jenis', 'keluar')
                    ->sum('jumlah');

                $stokTersedia = $stokMasuk - $stokKeluar;

                if ($stokTersedia < $data->jumlah) {
                    throw new \Exception(
                        'Stok ' .
                            $data->sembako->nama .
                            ' tidak mencukupi. Sisa stok hanya ' .
                            $stokTersedia . ' ' .
                            $data->sembako->volume
                    );
                }

                $data->update([
                    'status' => 'approved',
                    'pengurus_id' => Auth::id(),
                    'tanggal_verifikasi' => now(),
                    'tanggal_pencairan' => now(),
                ]);

                $saldo->decrement(
                    'saldo',
                    $data->total_harga
                );

         
                StokSembako::create([
                    'sembako_id' => $data->sembako_id,

                    'pengurus_id' => Auth::id(),

                    'jenis' => 'keluar',

                    'jumlah' => $data->jumlah,

                    'harga_beli' => $data->sembako->harga,

                   
                    'total' => $data->total_harga,

                    'keterangan' =>
                    'Penukaran sembako oleh ' .
                        $data->warga->nama .
                        ' berupa ' .
                        $data->sembako->nama .
                        ' sebanyak ' .
                        $data->jumlah . ' ' .
                        $data->sembako->volume,
                ]);

                // ==========================
                // Tambah kas
                // ==========================
                Kas::create([
                    'jenis' => 'masuk',
                    'nama' => 'Penukaran Sembako',
                    'nominal' => $data->total_harga,
                    'gambar' => null,
                    'user_id' => Auth::id(),
                    'keterangan' =>
                    'Penukaran sembako oleh ' .
                        $data->warga->nama .
                        ' berupa ' .
                        $data->sembako->nama .
                        ' sebanyak ' .
                        $data->jumlah . ' ' .
                        $data->sembako->volume .
                        ' senilai Rp ' .
                        number_format($data->total_harga, 0, ',', '.'),
                ]);
            });

            return back()->with(
                'success',
                'Pengajuan berhasil disetujui.'
            );
        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
    /**
     * Reject penukaran sembako
     */
    public function reject($id)
    {
        $data = PencairanSembako::findOrFail($id);

        if ($data->status != 'pending') {
            return back()->with(
                'error',
                'Pengajuan sudah diproses.'
            );
        }

        $data->update([
            'status' => 'rejected',
            'pengurus_id' => Auth::id(),
            'tanggal_verifikasi' => now(),
        ]);

        return back()->with(
            'success',
            'Pengajuan berhasil ditolak.'
        );
    }
}
