<?php

namespace App\Http\Controllers;

use App\Models\PembayaranIuran;
use Illuminate\Http\Request;
use App\Models\Pencairan;
use App\Models\PenggajianPetugas;
use App\Models\Penjualan;
use App\Models\Saldo;
use Illuminate\Support\Facades\Auth;

class PetugasSaldoController extends Controller
{
    public function index()
{
    $saldo = Saldo::where(
        'warga_id',
        Auth::id()
    )->first();


    $totalSaldo = $saldo
        ? $saldo->saldo
        : 0;


    // Riwayat pencairan
$pencairan = Pencairan::with(
    'pengurus'
)
->where(
    'warga_id',
    Auth::id()
)
->get();


// Riwayat pembayaran iuran
$iuran = PembayaranIuran::with(
    'iuran'
)
->where(
    'user_id',
    Auth::id()
)
->where(
    'status',
    'lunas'
)
->get();


// Gabungkan pengeluaran saldo
$riwayatPencairan = collect();


// Data pencairan
foreach ($pencairan as $item) {

    $riwayatPencairan->push([

        'tanggal' =>
        $item->created_at,

        'jenis' =>
        'Pencairan',

        'keterangan' =>
        'Pencairan metode ' .
        $item->metode,

        'nominal' =>
        $item->nominal,

        'status' =>
        $item->status,

        'pengurus' =>
        $item->pengurus->nama ?? '-',

    ]);
}


// Data pembayaran iuran
foreach ($iuran as $item) {

    $riwayatPencairan->push([

        'tanggal' =>
        $item->tanggal_bayar,

        'jenis' =>
        'Pembayaran Iuran',

        'keterangan' =>
        'Pembayaran ' .
        $item->iuran->nama_iuran,

        'nominal' =>
        $item->nominal,

        'status' =>
        'lunas',

        'pengurus' =>
        '-',

    ]);
}


// Urutkan terbaru
$riwayatPencairan = $riwayatPencairan
    ->sortByDesc('tanggal')
    ->values();


    // Riwayat penggajian
    $penggajian = PenggajianPetugas::where(
        'petugas_id',
        Auth::id()
    )
    ->where(
        'status',
        'selesai'
    )
    ->get();


    // Riwayat penjualan yang masuk saldo
    $penjualan = Penjualan::with(
        'detail.sampah'
    )
    ->where(
        'warga_id',
        Auth::id()
    )
    ->where(
        'metode_pencairan',
        'saldo'
    )
    ->where(
        'status_pencairan',
        'selesai'
    )
    ->get();


    // Gabungkan menjadi satu riwayat saldo
    $riwayatSaldo = collect();


    foreach ($penggajian as $item) {

        $riwayatSaldo->push([

            'tanggal' =>
            $item->created_at,

            'sumber' =>
            'Penggajian',

            'keterangan' =>
            'Gaji periode ' . $item->periode,

            'nominal' =>
            $item->nominal,

        ]);

    }


    foreach ($penjualan as $item) {

        $detail = $item->detail
            ->pluck('sampah.nama_sampah')
            ->join(', ');


        $riwayatSaldo->push([

            'tanggal' =>
            $item->tanggal_jual,

            'sumber' =>
            'Penjualan Sampah',

            'keterangan' =>
            $detail,

            'nominal' =>
            $item->total_harga,

        ]);

    }


    $riwayatSaldo = $riwayatSaldo
        ->sortByDesc('tanggal')
        ->values();


    return view(
        'petugas.saldo.index',
        compact(
            'totalSaldo',
            'riwayatSaldo',
            'riwayatPencairan'
        )
    );
}
    public function create()
    {
        return view('petugas.saldo.create');
    }


    public function store(Request $request)
    {
       $request->validate(

    [

        'nominal' =>
        'required|numeric|min:1',

        'metode' =>
        'required',

        'catatan' =>
        'nullable|string|max:500',

    ],

    [

        'required' =>
        ':attribute wajib diisi.',

        'numeric' =>
        ':attribute harus berupa angka.',

        'min' =>
        ':attribute minimal :min.',

        'string' =>
        ':attribute harus berupa teks.',

        'max' =>
        ':attribute maksimal :max karakter.',

    ],

    [

        'nominal' =>
        'Nominal pencairan',

        'metode' =>
        'Metode pencairan',

        'catatan' =>
        'Catatan',

    ]

);

        $saldo = Saldo::where(
            'warga_id',
            Auth::id()
        )->first();


        if(!$saldo || $request->nominal > $saldo->saldo)
        {
            return back()
            ->with('error',
            'Saldo tidak mencukupi');
        }


        Pencairan::create([
            'warga_id' => Auth::id(),
            'nominal' => $request->nominal,
            'metode' => $request->metode,
            'status' => 'pending',
            'catatan' => $request->catatan
        ]);


        return redirect()
        ->route('petugas.saldo')
        ->with('success',
        'Pengajuan pencairan berhasil dikirim');
    }

}