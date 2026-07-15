<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Pencairan;
use App\Models\Saldo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifPencairanController extends Controller
{
    public function index()
    {
        $pencairan = Pencairan::with([
            'warga',
            'pengurus'
        ])
        ->latest()
        ->get();

        return view(
            'admin.verifsaldo.index',
            compact('pencairan')
        );
    }


 public function setujui($id)
{
    $pencairan = Pencairan::findOrFail($id);

    if ($pencairan->status != 'pending') {
        return back()->with('error', 'Pencairan sudah diverifikasi.');
    }

    try {

        DB::transaction(function () use ($pencairan) {

            $saldo = Saldo::where('warga_id', $pencairan->warga_id)->first();

            if (!$saldo || $saldo->saldo < $pencairan->nominal) {
                throw new \Exception('Saldo warga tidak mencukupi.');
            }

            // 1. Kurangi saldo warga
            $saldo->update([
                'saldo' => $saldo->saldo - $pencairan->nominal
            ]);

            // 2. Catat sebagai HIBAH MASUK
            Kas::create([
    'jenis'      => 'keluar',
    'nama'       => 'Pencairan Saldo',
    'nominal'    => $pencairan->nominal,
    'gambar'     => null,
    'user_id'    => Auth::id(),
    'keterangan' => 'Pencairan saldo oleh ' .
        $pencairan->warga->nama .
        ' sebesar Rp ' .
        number_format($pencairan->nominal, 0, ',', '.') .
        ' telah disetujui dan dibayarkan secara tunai.',
]);

            // 3. Update pencairan
            $pencairan->update([
                'pengurus_id' => Auth::id(),
                'status' => 'disetujui',
                'tanggal_verifikasi' => now(),
                'tanggal_pencairan' => now()
            ]);

        });

        return back()->with('success', 'Pencairan berhasil disetujui.');

    } catch (\Exception $e) {

        return back()->with('error', $e->getMessage());
    }
}


    public function tolak(Request $request, $id)
    {
        $pencairan = Pencairan::findOrFail($id);


        if ($pencairan->status != 'pending') {

            return back()
                ->with(
                    'error',
                    'Pencairan sudah diverifikasi.'
                );
        }


        $pencairan->update([
            'pengurus_id' => Auth::id(),
            'status' => 'ditolak',
            'tanggal_verifikasi' => now(),
            'catatan' => $request->catatan
        ]);


        return back()
            ->with(
                'success',
                'Pengajuan pencairan ditolak.'
            );
    }
}