<?php

namespace App\Http\Controllers;

use App\Models\Hibah;
use App\Models\Kas;
use App\Models\TransaksiPerum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PetugasTransaksiPerumController extends Controller
{

    public function index()
    {
        $transaksi = TransaksiPerum::with('user')
            ->latest()
            ->get();

        return view('petugas.pengeluaran.index', compact('transaksi'));
    }

    public function tambah()
    {
        // =========================
        // SALDO HIBAH
        // =========================
        $totalHibahMasuk = Hibah::where('status', 'diterima')
            ->where('jenis', 'masuk')
            ->sum('nominal');

        $totalHibahKeluar = Hibah::where('status', 'diterima')
            ->where('jenis', 'keluar')
            ->sum('nominal');

        $saldoHibah = $totalHibahMasuk - $totalHibahKeluar;

        // =========================
        // SALDO KAS
        // =========================
        $kasMasuk = Kas::where('jenis', 'masuk')->sum('nominal');
        $kasKeluar = Kas::where('jenis', 'keluar')->sum('nominal');

        $saldoKas = $kasMasuk - $kasKeluar;

        return view('petugas.pengeluaran.tambah', compact(
            'saldoHibah',
            'saldoKas'
        ));
    }

    public function simpan(Request $request)
    {
        $request->validate(

    [

        'sumber_dana' =>
        'required|in:hibah,kas',

        'tanggal' =>
        'required|date',

        'nama_transaksi' =>
        'required|string|max:255',

        'nominal' =>
        'required|numeric|min:1',

        'gambar' =>
        'nullable|image|mimes:jpg,jpeg,png|max:2048',

        'keterangan' =>
        'nullable|string|max:500',

    ],

    [

        'required' =>
        ':attribute wajib diisi.',

        'date' =>
        ':attribute harus berupa tanggal yang valid.',

        'string' =>
        ':attribute harus berupa teks.',

        'numeric' =>
        ':attribute harus berupa angka.',

        'min' =>
        ':attribute minimal :min.',

        'max' =>
        ':attribute maksimal :max karakter.',

        'image' =>
        ':attribute harus berupa gambar.',

        'mimes' =>
        ':attribute harus berformat JPG, JPEG, atau PNG.',

        'in' =>
        ':attribute tidak valid.',

    ],

    [

        'sumber_dana' =>
        'Sumber dana',

        'tanggal' =>
        'Tanggal',

        'nama_transaksi' =>
        'Nama transaksi',

        'nominal' =>
        'Nominal',

        'gambar' =>
        'Gambar',

        'keterangan' =>
        'Keterangan',

    ]

);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')
                ->store('transaksi-perum', 'public');
        }

        // =========================
        // CEK SALDO
        // =========================
        if ($request->sumber_dana == 'hibah') {

            $masuk = Hibah::where('status', 'diterima')
                ->where('jenis', 'masuk')
                ->sum('nominal');

            $keluar = Hibah::where('status', 'diterima')
                ->where('jenis', 'keluar')
                ->sum('nominal');

        } else {

            $masuk = Kas::where('jenis', 'masuk')->sum('nominal');

            $keluar = Kas::where('jenis', 'keluar')->sum('nominal');
        }

        $sisa = $masuk - $keluar;

        if ($request->nominal > $sisa) {
            return back()
                ->withInput()
                ->with('error', 'Saldo ' . $request->sumber_dana . ' tidak mencukupi.');
        }

        // =========================
        // SIMPAN TRANSAKSI UTAMA
        // =========================
        $transaksi = TransaksiPerum::create([
            'user_id' => Auth::id(),
            'sumber_dana' => $request->sumber_dana,
            'tanggal' => $request->tanggal,
            'nama_transaksi' => $request->nama_transaksi,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
            'gambar' => $gambar
        ]);

        // =========================
        // JURNAL HIBAH / KAS
        // =========================
        if ($request->sumber_dana == 'hibah') {

            Hibah::create([
                'penjualan_id' => null,
                'warga_id' => Auth::id(),
                'nominal' => $request->nominal,
                'status' => 'diterima',
                'jenis' => 'keluar',
                'keterangan' => 'Pengeluaran perum: ' . $request->nama_transaksi
            ]);

        } else {

            Kas::create([
                'jenis' => 'keluar',
                'nama' => $request->nama_transaksi,
                'nominal' => $request->nominal,
                'user_id' => Auth::id(),
                'keterangan' => 'Pengeluaran perum: ' . $request->keterangan
            ]);
        }

        return redirect()
            ->route('petugas-pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaksi = TransaksiPerum::findOrFail($id);

        $saldoHibah = Hibah::where('status', 'diterima')
            ->where('jenis', 'masuk')
            ->sum('nominal')
            -
            Hibah::where('status', 'diterima')
            ->where('jenis', 'keluar')
            ->sum('nominal');

        $saldoKas = Kas::where('jenis', 'masuk')->sum('nominal')
            -
            Kas::where('jenis', 'keluar')->sum('nominal');

        return view('petugas.pengeluaran.edit', compact(
            'transaksi',
            'saldoHibah',
            'saldoKas'
        ));
    }

    public function update(Request $request, $id)
    {
        $transaksi = TransaksiPerum::findOrFail($id);

        $request->validate(

    [

        'sumber_dana' =>
        'required|in:hibah,kas',

        'tanggal' =>
        'required|date',

        'nama_transaksi' =>
        'required|string|max:255',

        'nominal' =>
        'required|numeric|min:1',

        'gambar' =>
        'nullable|image|mimes:jpg,jpeg,png|max:2048',

        'keterangan' =>
        'nullable|string|max:500',

    ],

    [

        'required' =>
        ':attribute wajib diisi.',

        'date' =>
        ':attribute harus berupa tanggal yang valid.',

        'string' =>
        ':attribute harus berupa teks.',

        'numeric' =>
        ':attribute harus berupa angka.',

        'min' =>
        ':attribute minimal :min.',

        'max' =>
        ':attribute maksimal :max karakter.',

        'image' =>
        ':attribute harus berupa gambar.',

        'mimes' =>
        ':attribute harus berformat JPG, JPEG, atau PNG.',

        'in' =>
        ':attribute tidak valid.',

    ],

    [

        'sumber_dana' =>
        'Sumber dana',

        'tanggal' =>
        'Tanggal',

        'nama_transaksi' =>
        'Nama transaksi',

        'nominal' =>
        'Nominal',

        'gambar' =>
        'Gambar',

        'keterangan' =>
        'Keterangan',

    ]

);

        // =========================
        // HAPUS JURNAL LAMA
        // =========================
        if ($transaksi->sumber_dana == 'hibah') {

            Hibah::where('jenis', 'keluar')
                ->where('keterangan', 'like', '%'.$transaksi->nama_transaksi.'%')
                ->where('nominal', $transaksi->nominal)
                ->delete();

        } else {

            Kas::where('jenis', 'keluar')
                ->where('nama', $transaksi->nama_transaksi)
                ->where('nominal', $transaksi->nominal)
                ->delete();
        }

        // =========================
        // UPDATE DATA UTAMA
        // =========================
        $data = [
            'sumber_dana' => $request->sumber_dana,
            'tanggal' => $request->tanggal,
            'nama_transaksi' => $request->nama_transaksi,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan
        ];

        if ($request->hasFile('gambar')) {

            if ($transaksi->gambar && Storage::disk('public')->exists($transaksi->gambar)) {
                Storage::disk('public')->delete($transaksi->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('transaksi-perum', 'public');
        }

        $transaksi->update($data);

        // =========================
        // JURNAL BARU
        // =========================
        if ($request->sumber_dana == 'hibah') {

            Hibah::create([
                'penjualan_id' => null,
                'warga_id' => null,
                'nominal' => $request->nominal,
                'status' => 'diterima',
                'jenis' => 'keluar',
                'keterangan' => 'Update pengeluaran perum: ' . $request->nama_transaksi
            ]);

        } else {

            Kas::create([
                'jenis' => 'keluar',
                'nama' => $request->nama_transaksi,
                'nominal' => $request->nominal,
                'user_id' => Auth::id(),
                'keterangan' => 'Update pengeluaran perum'
            ]);
        }

        return redirect()
            ->route('petugas-pengeluaran.index')
            ->with('success', 'Data berhasil diupdate.');
    }

    public function hapus($id)
    {
        $transaksi = TransaksiPerum::findOrFail($id);

        // =========================
        // HAPUS JURNAL
        // =========================
        if ($transaksi->sumber_dana == 'hibah') {

            Hibah::where('jenis', 'keluar')
                ->where('keterangan', 'like', '%'.$transaksi->nama_transaksi.'%')
                ->where('nominal', $transaksi->nominal)
                ->delete();

        } else {

            Kas::where('jenis', 'keluar')
                ->where('nama', $transaksi->nama_transaksi)
                ->where('nominal', $transaksi->nominal)
                ->delete();
        }

        // hapus file
        if ($transaksi->gambar && Storage::disk('public')->exists($transaksi->gambar)) {
            Storage::disk('public')->delete($transaksi->gambar);
        }

        $transaksi->delete();

        return redirect()
            ->route('petugas-pengeluaran.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function print()
    {
        $transaksi = TransaksiPerum::with('user')
            ->latest()
            ->get();

        return view('petugas.pengeluaran.print', compact('transaksi'));
    }
}