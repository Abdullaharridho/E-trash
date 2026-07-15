<?php

namespace App\Http\Controllers;

use App\Models\Hibah;
use App\Models\Iuran;
use App\Models\User;
use App\Models\PembayaranIuran;
use App\Models\Saldo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IuranController extends Controller
{

    public function index()
    {
        $iuran = Iuran::with('pengurus')
            ->latest()
            ->get();

        return view(
            'admin.iuran.index',
            compact('iuran')
        );
    }


    public function tambah()
    {
        return view(
            'admin.iuran.tambah'
        );
    }


    public function simpan(Request $request)
    {
        $request->validate([
            'nama_iuran' => 'required',
            'nominal' => 'required|numeric|min:1',
            'tanggal_mulai' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date',
            'keterangan' => 'nullable'
        ], [
            'nama_iuran.required' =>
            'Nama iuran wajib diisi.',

            'nominal.required' =>
            'Nominal iuran wajib diisi.',

            'nominal.numeric' =>
            'Nominal harus berupa angka.',

            'nominal.min' =>
            'Nominal minimal Rp 1.',

            'tanggal_mulai.required' =>
            'Tanggal mulai wajib diisi.',

            'tanggal_jatuh_tempo.required' =>
            'Tanggal jatuh tempo wajib diisi.',
        ]);

        DB::transaction(function () use ($request) {

            $iuran = Iuran::create([
                'pengurus_id' => Auth::id(),
                'nama_iuran' => $request->nama_iuran,
                'nominal' => $request->nominal,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                'keterangan' => $request->keterangan,
                'status' => 'aktif'
            ]);



            $users = User::whereIn(
                'role',
                ['warga', 'petugas']
            )->get();

            foreach ($users as $user) {

                PembayaranIuran::create([
                    'iuran_id' => $iuran->id,
                    'user_id' => $user->id,
                    'nominal' => $iuran->nominal,
                    'status' => 'pending'
                ]);
            }
        });

        return redirect()
            ->route('iuran.index')
            ->with(
                'success',
                'Iuran berhasil ditambahkan.'
            );
    }


    public function edit($id)
    {
        $iuran = Iuran::findOrFail($id);

        return view(
            'admin.iuran.edit',
            compact('iuran')
        );
    }


    public function update(Request $request, $id)
    {
        $iuran = Iuran::findOrFail($id);

        $request->validate([
            'nama_iuran' => 'required',
            'nominal' => 'required|numeric|min:1',
            'tanggal_mulai' => 'required',
            'tanggal_jatuh_tempo' => 'required',
            'status' => 'required'
        ]);

        $iuran->update([
            'nama_iuran' => $request->nama_iuran,
            'nominal' => $request->nominal,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
        ]);



        PembayaranIuran::where(
            'iuran_id',
            $iuran->id
        )
            ->where(
                'status',
                'pending'
            )
            ->update([
                'nominal' => $request->nominal
            ]);

        return redirect()
            ->route('iuran.index')
            ->with(
                'success',
                'Iuran berhasil diperbarui.'
            );
    }


    public function detail($id)
    {
        $iuran = Iuran::with([
            'pengurus',
            'pembayaran.user'
        ])->findOrFail($id);

        return view(
            'admin.iuran.detail',
            compact('iuran')
        );
    }


    public function hapus($id)
    {
        $iuran = Iuran::findOrFail($id);

        if (
            $iuran->pembayaran()
            ->where('status', 'lunas')
            ->exists()
        ) {

            return redirect()
                ->route('iuran.index')
                ->with(
                    'error',
                    'Iuran sudah memiliki pembayaran.'
                );
        }

        $iuran->delete();

        return redirect()
            ->route('iuran.index')
            ->with(
                'success',
                'Iuran berhasil dihapus.'
            );
    }


    public function tagihanPetugas()
    {
        $tagihan = PembayaranIuran::with('iuran')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view(
            'petugas.iuran.index',
            compact('tagihan')
        );
    }
    public function bayar($id)
    {
        try {

            DB::transaction(function () use ($id) {

                $pembayaran = PembayaranIuran::with([
                    'user',
                    'iuran'
                ])
                    ->where('id', $id)
                    ->where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->firstOrFail();


                if ($pembayaran->status == 'lunas') {

                    throw new \Exception(
                        'Iuran sudah dibayar.'
                    );
                }


                $saldo = Saldo::where(
                    'warga_id',
                    Auth::id()
                )
                    ->lockForUpdate()
                    ->first();


                if (!$saldo) {

                    throw new \Exception(
                        'Saldo tidak ditemukan.'
                    );
                }


                if ($saldo->saldo < $pembayaran->nominal) {

                    throw new \Exception(
                        'Saldo tidak mencukupi.'
                    );
                }


                $saldo->decrement(
                    'saldo',
                    $pembayaran->nominal
                );


                $pembayaran->update([

                    'status' => 'lunas',

                    'tanggal_bayar' => now(),

                ]);


                Hibah::create([

                    'warga_id' => $pembayaran->user_id,

                    'nominal' => $pembayaran->nominal,
                    'status' => 'diterima',
                    'keterangan' =>
                    'Dana iuran untuk ' .
                        $pembayaran->iuran->nama_iuran .
                        ' sebesar Rp ' .
                        number_format(
                            $pembayaran->nominal,
                            0,
                            ',',
                            '.'
                        ) .
                        ' dari ' .
                        $pembayaran->user->nama,

                ]);
            });


            return back()->with(
                'success',
                'Iuran berhasil dibayar.'
            );
        } catch (\Exception $e) {


            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
    public function tagihanWarga()
    {
        $tagihan = PembayaranIuran::with('iuran')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view(
            'warga.iuran.index',
            compact('tagihan')
        );
    }
    public function bayarWarga($id)
    {
        try {

            DB::transaction(function () use ($id) {


                $pembayaran = PembayaranIuran::with([
                    'user',
                    'iuran'
                ])
                    ->where('id', $id)
                    ->where('user_id', Auth::id())
                    ->lockForUpdate()
                    ->firstOrFail();


                if ($pembayaran->status == 'lunas') {

                    throw new \Exception(
                        'Iuran sudah dibayar.'
                    );
                }


                $saldo = Saldo::where(
                    'warga_id',
                    Auth::id()
                )
                    ->lockForUpdate()
                    ->first();


                if (!$saldo) {

                    throw new \Exception(
                        'Saldo tidak ditemukan.'
                    );
                }


                if ($saldo->saldo < $pembayaran->nominal) {

                    throw new \Exception(
                        'Saldo tidak mencukupi.'
                    );
                }


                $saldo->decrement(
                    'saldo',
                    $pembayaran->nominal
                );


                $pembayaran->update([

                    'status' => 'lunas',

                    'tanggal_bayar' => now(),

                ]);


                Hibah::create([

                    'warga_id' => $pembayaran->user_id,

                    'nominal' => $pembayaran->nominal,
                    'status' => 'diterima',

                    'keterangan' =>
                    'Dana iuran untuk ' .
                        $pembayaran->iuran->nama_iuran .
                        ' sebesar Rp ' .
                        number_format(
                            $pembayaran->nominal,
                            0,
                            ',',
                            '.'
                        ) .
                        ' dari ' .
                        $pembayaran->user->nama,

                ]);
            });


            return redirect()
                ->route('warga.iuran')
                ->with(
                    'success',
                    'Iuran berhasil dibayar.'
                );
        } catch (\Exception $e) {


            return redirect()
                ->route('warga.iuran')
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }
}
