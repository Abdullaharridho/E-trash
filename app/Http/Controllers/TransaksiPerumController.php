<?php

namespace App\Http\Controllers;

use App\Models\Hibah;
use App\Models\Kas;
use App\Models\TransaksiPerum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransaksiPerumController extends Controller
{
    public function index()
    {
        $transaksi = TransaksiPerum::with('user')
            ->latest()
            ->get();

        $totalHibahMasuk = Hibah::where('jenis', 'masuk')->sum('nominal');
        $totalHibahKeluar = Hibah::where('jenis', 'keluar')->sum('nominal');

        $sisaDanaHibah = $totalHibahMasuk - $totalHibahKeluar;

        $kasMasuk = Kas::where('jenis', 'masuk')->sum('nominal');
        $kasKeluar = Kas::where('jenis', 'keluar')->sum('nominal');

        $sisaKas = $kasMasuk - $kasKeluar;

        return view('admin.pengeluaran.index', compact(
            'transaksi',
            'totalHibahMasuk',
            'totalHibahKeluar',
            'sisaDanaHibah',
            'sisaKas'
        ));
    }

    public function tambah()
    {
        return view('admin.pengeluaran.tambah');
    }

    public function simpan(Request $request)
{
    $request->validate([
    'sumber_dana'      => 'required|in:hibah,kas',

    'tanggal'          => 'required|array|min:1',
    'tanggal.*'        => 'required|date',

    'nama_transaksi'   => 'required|array|min:1',
    'nama_transaksi.*' => 'required|string',

    'nominal'          => 'required|array|min:1',
    'nominal.*'        => 'required|numeric|min:1',

    'gambar'           => 'nullable|image|mimes:jpg,jpeg,png|max:20480',

    'keterangan'       => 'nullable|string',

], [

    'sumber_dana.required' => 'Sumber dana wajib dipilih.',
    'sumber_dana.in'       => 'Sumber dana harus berupa Hibah atau Kas.',

    'tanggal.required'     => 'Tanggal wajib diisi.',
    'tanggal.array'        => 'Data tanggal tidak valid.',
    'tanggal.min'          => 'Minimal harus ada satu tanggal.',
    'tanggal.*.required'   => 'Tanggal wajib diisi.',
    'tanggal.*.date'       => 'Format tanggal tidak valid.',

    'nama_transaksi.required'   => 'Nama transaksi wajib diisi.',
    'nama_transaksi.array'      => 'Data nama transaksi tidak valid.',
    'nama_transaksi.min'        => 'Minimal harus ada satu transaksi.',
    'nama_transaksi.*.required' => 'Nama transaksi wajib diisi.',
    'nama_transaksi.*.string'   => 'Nama transaksi harus berupa teks.',

    'nominal.required'     => 'Nominal wajib diisi.',
    'nominal.array'        => 'Data nominal tidak valid.',
    'nominal.min'          => 'Minimal harus ada satu nominal.',
    'nominal.*.required'   => 'Nominal wajib diisi.',
    'nominal.*.numeric'    => 'Nominal harus berupa angka.',
    'nominal.*.min'        => 'Nominal minimal Rp1.',

    'gambar.image'         => 'File yang diunggah harus berupa gambar.',
    'gambar.mimes'         => 'Format gambar harus JPG, JPEG, atau PNG.',
    'gambar.max'           => 'Ukuran gambar maksimal 20 MB.',

    'keterangan.string'    => 'Keterangan harus berupa teks.',
]);
    $gambar = null;

    if ($request->hasFile('gambar')) {
        $gambar = $request->file('gambar')
            ->store('transaksi-perum', 'public');
    }

    DB::beginTransaction();

    try {



        $totalNominal = array_sum($request->nominal);


        if ($request->sumber_dana == 'hibah') {

            $masuk = Hibah::where('status', 'diterima')
                ->where('jenis', 'masuk')
                ->sum('nominal');

            $keluar = Hibah::where('status', 'diterima')
                ->where('jenis', 'keluar')
                ->sum('nominal');

            $sisa = $masuk - $keluar;

            if ($totalNominal > $sisa) {
                DB::rollBack();

                return back()
                    ->withInput()
                    ->with('error', 'Saldo hibah tidak cukup.');
            }

        } else {

            $masuk = Kas::where('jenis', 'masuk')->sum('nominal');
            $keluar = Kas::where('jenis', 'keluar')->sum('nominal');

            $sisa = $masuk - $keluar;

            if ($totalNominal > $sisa) {
                DB::rollBack();

                return back()
                    ->withInput()
                    ->with('error', 'Saldo kas tidak cukup.');
            }
        }


        foreach ($request->tanggal as $i => $tanggal) {

            $transaksi = TransaksiPerum::create([
                'user_id'         => Auth::id(),
                'tanggal'         => $tanggal,
                'nama_transaksi'  => $request->nama_transaksi[$i],
                'nominal'         => $request->nominal[$i],
                'keterangan'      => $request->keterangan,
                'gambar'          => $gambar,
                'sumber_dana'     => $request->sumber_dana,
            ]);

            if ($request->sumber_dana == 'hibah') {

                Hibah::create([
                    'penjualan_id' => null,
                    'warga_id'     => Auth::id(),
                    'nominal'      => $request->nominal[$i],
                    'status'       => 'diterima',
                    'jenis'        => 'keluar',
                    'keterangan'   => 'Pengeluaran: ' . $request->nama_transaksi[$i],
                ]);

            } else {

                Kas::create([
                    'jenis'       => 'keluar',
                    'nama'        => $request->nama_transaksi[$i],
                    'nominal'     => $request->nominal[$i],
                    'user_id'     => Auth::id(),
                    'keterangan'  => 'Pengeluaran: ' . $request->keterangan,
                ]);
            }
        }

        DB::commit();

        return redirect()
            ->route('transaksi-perum.index')
            ->with('success', 'Seluruh transaksi berhasil disimpan.');

    } catch (\Exception $e) {

        DB::rollBack();

        if ($gambar && Storage::disk('public')->exists($gambar)) {
            Storage::disk('public')->delete($gambar);
        }

        return back()
            ->withInput()
            ->with('error', 'Terjadi kesalahan sistem.');
    }
}
    public function edit($id)
    {
        $transaksi = TransaksiPerum::findOrFail($id);

        return view('admin.pengeluaran.edit', compact('transaksi'));
    }

    public function update(Request $request, $id)
{
    $transaksi = TransaksiPerum::findOrFail($id);

    $request->validate([
    'sumber_dana'    => 'required|in:hibah,kas',
    'tanggal'        => 'required',
    'nama_transaksi' => 'required',
    'nominal'        => 'required|numeric|min:1',
    'gambar'         => 'nullable|image|mimes:jpg,jpeg,png|max:10000',
], [

    'sumber_dana.required' => 'Sumber dana wajib dipilih.',
    'sumber_dana.in'       => 'Sumber dana harus Hibah atau Kas.',

    'tanggal.required'     => 'Tanggal wajib diisi.',

    'nama_transaksi.required' => 'Nama transaksi wajib diisi.',

    'nominal.required' => 'Nominal wajib diisi.',
    'nominal.numeric'  => 'Nominal harus berupa angka.',
    'nominal.min'      => 'Nominal minimal Rp1.',

    'gambar.image' => 'File yang diunggah harus berupa gambar.',
    'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
    'gambar.max'   => 'Ukuran gambar maksimal 10 MB.',
]);

    DB::beginTransaction();

    try {

        // ==========================
        // HITUNG SALDO SETELAH MENGEMBALIKAN TRANSAKSI LAMA
        // ==========================

        if ($request->sumber_dana == 'hibah') {

            $masuk = Hibah::where('status', 'diterima')
                ->where('jenis', 'masuk')
                ->sum('nominal');

            $keluar = Hibah::where('status', 'diterima')
                ->where('jenis', 'keluar')
                ->sum('nominal');

            // Jika sebelumnya hibah, saldo dikembalikan dulu
            if ($transaksi->sumber_dana == 'hibah') {
                $keluar -= $transaksi->nominal;
            }

            $sisa = $masuk - $keluar;

            if ($request->nominal > $sisa) {
                DB::rollBack();
                return back()->with('error', 'Saldo hibah tidak cukup');
            }

        } else {

            $masuk = Kas::where('jenis', 'masuk')->sum('nominal');
            $keluar = Kas::where('jenis', 'keluar')->sum('nominal');

            // Jika sebelumnya kas, saldo dikembalikan dulu
            if ($transaksi->sumber_dana == 'kas') {
                $keluar -= $transaksi->nominal;
            }

            $sisa = $masuk - $keluar;

            if ($request->nominal > $sisa) {
                DB::rollBack();
                return back()->with('error', 'Saldo kas tidak cukup');
            }
        }

        // ==========================
        // UPDATE GAMBAR
        // ==========================

        $gambar = $transaksi->gambar;

        if ($request->hasFile('gambar')) {

            if ($gambar && Storage::disk('public')->exists($gambar)) {
                Storage::disk('public')->delete($gambar);
            }

            $gambar = $request->file('gambar')
                ->store('transaksi-perum', 'public');
        }

        // ==========================
        // HAPUS HISTORI LAMA
        // ==========================

        if ($transaksi->sumber_dana == 'hibah') {

            Hibah::where('jenis', 'keluar')
                ->where('nominal', $transaksi->nominal)
                ->where('keterangan', 'Pengeluaran: ' . $transaksi->nama_transaksi)
                ->delete();

        } else {

            Kas::where('jenis', 'keluar')
                ->where('nama', $transaksi->nama_transaksi)
                ->where('nominal', $transaksi->nominal)
                ->delete();
        }

        // ==========================
        // UPDATE TRANSAKSI
        // ==========================

        $transaksi->update([
            'tanggal'        => $request->tanggal,
            'nama_transaksi' => $request->nama_transaksi,
            'nominal'        => $request->nominal,
            'keterangan'     => $request->keterangan,
            'gambar'         => $gambar,
            'sumber_dana'    => $request->sumber_dana,
        ]);

        // ==========================
        // SIMPAN HISTORI BARU
        // ==========================

        if ($request->sumber_dana == 'hibah') {

            Hibah::create([
                'penjualan_id' => null,
                'warga_id'     => Auth::id(),
                'nominal'      => $request->nominal,
                'status'       => 'diterima',
                'jenis'        => 'keluar',
                'keterangan'   => 'Pengeluaran: ' . $request->nama_transaksi,
            ]);

        } else {

            Kas::create([
                'jenis'       => 'keluar',
                'nama'        => $request->nama_transaksi,
                'nominal'     => $request->nominal,
                'user_id'     => Auth::id(),
                'keterangan'  => 'Pengeluaran: ' . $request->keterangan,
            ]);
        }

        DB::commit();

        return redirect()
            ->route('transaksi-perum.index')
            ->with('success', 'Data berhasil diupdate');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', 'Terjadi kesalahan sistem');
    }
}
    public function hapus($id)
    {
        $transaksi = TransaksiPerum::findOrFail($id);

        DB::transaction(function () use ($transaksi) {

            if ($transaksi->sumber_dana == 'hibah') {

                Hibah::where('jenis', 'keluar')
                    ->where('nominal', $transaksi->nominal)
                    ->where('keterangan', 'like', '%' . $transaksi->nama_transaksi . '%')
                    ->delete();
            } else {

                Kas::where('jenis', 'keluar')
                    ->where('nominal', $transaksi->nominal)
                    ->where('nama', $transaksi->nama_transaksi)
                    ->delete();
            }

            if ($transaksi->gambar && Storage::disk('public')->exists($transaksi->gambar)) {
                Storage::disk('public')->delete($transaksi->gambar);
            }

            $transaksi->delete();
        });

        return redirect()
            ->route('transaksi-perum.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function cetak()
    {
        $transaksi = TransaksiPerum::with('user')
            ->latest()
            ->get();

        return view('admin.pengeluaran.print', compact('transaksi'));
    }
}
