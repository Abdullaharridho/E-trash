<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use App\Models\Sembako;
use App\Models\StokSembako;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class StokController extends Controller
{
    /**
     * Riwayat stok masuk
     */
    public function index()
{
    // Riwayat mutasi stok
    $data = StokSembako::with([
        'sembako',
        'pengurus'
    ])
    ->latest()
    ->get();

    // Ringkasan stok setiap sembako
    $stok = Sembako::with('stok')
        ->get()
        ->map(function ($item) {

            $stokMasuk = $item->stok
                ->where('jenis', 'masuk')
                ->sum('jumlah');

            $stokKeluar = $item->stok
                ->where('jenis', 'keluar')
                ->sum('jumlah');

            return (object) [
                'id' => $item->id,
                'nama' => $item->nama,
                'volume' => $item->volume,
                'stok_masuk' => $stokMasuk,
                'stok_keluar' => $stokKeluar,
                'stok_tersedia' => $stokMasuk - $stokKeluar,
            ];
        });

    return view(
        'admin.stok.index',
        compact(
            'data',
            'stok'
        )
    );
}

    /**
     * Form tambah stok
     */
    public function create()
    {
        $sembako = Sembako::orderBy('nama')->get();
        $totalMasuk = Kas::where('jenis', 'masuk')->sum('nominal');
        $totalKeluar = Kas::where('jenis', 'keluar')->sum('nominal');
        $saldoKas = $totalMasuk - $totalKeluar;

        return view('admin.stok.tambah', compact('sembako', 'saldoKas'));
    }

    /**
     * Simpan stok baru
     */
    public function store(Request $request)
{
    $request->validate([
        'sembako_id' => 'required|exists:sembako,id',
        'jumlah' => 'required|numeric|min:0.01',
        'harga_beli' => 'required|numeric|min:1',
        'keterangan' => 'nullable|string|max:500',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10000',
    ], [
        'sembako_id.required' => 'Sembako wajib dipilih.',
        'sembako_id.exists' => 'Data sembako tidak ditemukan.',

        'jumlah.required' => 'Jumlah pembelian wajib diisi.',
        'jumlah.numeric' => 'Jumlah pembelian harus berupa angka.',
        'jumlah.min' => 'Jumlah pembelian minimal 0,01.',

        'harga_beli.required' => 'Harga beli wajib diisi.',
        'harga_beli.numeric' => 'Harga beli harus berupa angka.',
        'harga_beli.min' => 'Harga beli minimal Rp 1.',

        'keterangan.string' => 'Keterangan harus berupa teks.',
        'keterangan.max' => 'Keterangan maksimal 500 karakter.',

        'gambar.image' => 'File yang dipilih harus berupa gambar.',
        'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
        'gambar.max' => 'Ukuran gambar maksimal 10 MB.',
    ]);

    $sembako = Sembako::findOrFail($request->sembako_id);

    $total = $request->jumlah * $request->harga_beli;

    // ============================
    // CEK SALDO KAS
    // ============================
    $totalMasuk = Kas::where('jenis', 'masuk')->sum('nominal');
    $totalKeluar = Kas::where('jenis', 'keluar')->sum('nominal');
    $saldoKas = $totalMasuk - $totalKeluar;

    if ($saldoKas < $total) {
        return back()
            ->withInput()
            ->withErrors([
                'harga_beli' => 'Saldo kas tidak mencukupi untuk melakukan pembelian ini.'
            ]);
    }

    // Upload gambar
    $gambar = null;

    if ($request->hasFile('gambar')) {
        $gambar = $request->file('gambar')->store('stok_sembako', 'public');
    }

    DB::transaction(function () use ($request, $sembako, $total, $gambar) {

        // Simpan riwayat stok
        StokSembako::create([
            'sembako_id'  => $sembako->id,
            'pengurus_id' => Auth::id(),
            'jumlah'      => $request->jumlah,
            'harga_beli'  => $request->harga_beli,
            'total'       => $total,
            'keterangan'  => $request->keterangan,
            'gambar'      => $gambar,
        ]);

        // Catat pengeluaran kas
        Kas::create([
            'jenis'      => 'keluar',
            'nama'       => 'Pembelian Stok Sembako',
            'nominal'    => $total,
            'gambar'     => null,
            'user_id'    => Auth::id(),
            'keterangan' => 'Stok ' . $sembako->nama .
                ' oleh ' . Auth::user()->nama .
                ' sebesar Rp ' . number_format($total, 0, ',', '.') .
                ' jumlah ' . $request->jumlah . ' ' . $sembako->volume,
        ]);
    });

    return redirect()
        ->route('stok.index')
        ->with('success', 'Stok berhasil ditambahkan.');
}
    public function show($id)
    {
        $data = StokSembako::with([
            'sembako',
            'pengurus'
        ])->findOrFail($id);

        return view('admin.stok.show', compact('data'));
    }

    /**
     * Hapus riwayat stok
     */
    public function destroy($id)
{
    $stok = StokSembako::with([
        'sembako',
        'pengurus'
    ])->findOrFail($id);

    DB::transaction(function () use ($stok) {

        // Hapus transaksi kas
        Kas::where('jenis', 'keluar')
            ->where('nama', 'Pembelian Stok Sembako')
            ->where('user_id', $stok->pengurus_id)
            ->where('nominal', $stok->total)
            ->where('keterangan', 'Stok ' . $stok->sembako->nama .
                ' oleh ' . $stok->pengurus->nama .
                ' sebesar Rp ' . number_format($stok->total, 0, ',', '.') .
                ' jumlah ' . $stok->jumlah . ' ' . $stok->sembako->volume)
            ->delete();

        // Hapus file gambar jika ada
        if ($stok->gambar && Storage::disk('public')->exists($stok->gambar)) {
            Storage::disk('public')->delete($stok->gambar);
        }

        // Hapus data stok
        $stok->delete();
    });

    return back()->with(
        'success',
        'Riwayat stok berhasil dihapus beserta transaksi kasnya.'
    );
}
}
