<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Sampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengurusPenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with([
            'detail.sampah',
            'warga'
        ])
        ->where('warga_id', Auth::id())
        ->latest()
        ->get();

        return view(
            'admin.penjualan.index',
            compact('penjualan')
        );
    }


    public function create()
    {
        $sampah = Sampah::all();

        return view(
            'admin.penjualan.create',
            compact('sampah')
        );
    }


    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {

            [$totalBerat, $totalHarga] =
                $this->hitungTotal($data['detail']);

            $penjualan = Penjualan::create([

                'warga_id' => Auth::id(),

                'petugas_id' => null,

                'tanggal_jual' => $data['tanggal_jual'],

                'tempat_penjemputan' =>
                    'Diantar Sendiri',

                'tipe_pengiriman' =>
                    'diantar',

                'total_berat' =>
                    $totalBerat,

                'total_harga' =>
                    $totalHarga,

                'status_pengambilan' => 'selesai',
                'metode_pencairan' =>
                    $data['metode_pencairan'],

                'status_pencairan' =>
                    'pending',
            ]);


            $this->simpanDetail(
                $penjualan->id,
                $data['detail']
            );
        });


        return redirect()
            ->route('penjualan_pengurus.index')
            ->with(
                'success',
                'Penjualan berhasil ditambahkan'
            );
    }


    public function edit($id)
    {
        $penjualan = $this->ambilData($id);
        

        $sampah = Sampah::all();

        return view(
            'admin.penjualan.edit',
            compact(
                'penjualan',
                'sampah'
            )
        );
    }


    public function update(Request $request, $id)
    {
        $penjualan = $this->ambilData($id);

        $data = $this->validasi($request);


        DB::transaction(function () use ($penjualan, $data) {

            [$totalBerat, $totalHarga] =
                $this->hitungTotal($data['detail']);


            $penjualan->update([

                'tanggal_jual' =>
                    $data['tanggal_jual'],

                'tempat_penjemputan' =>
                    'Diantar Sendiri',

                'tipe_pengiriman' =>
                    'diantar',

                'total_berat' =>
                    $totalBerat,

                'total_harga' =>
                    $totalHarga,

                'metode_pencairan' =>
                    $data['metode_pencairan'],
            ]);


            DetailPenjualan::where(
                'penjualan_id',
                $penjualan->id
            )->delete();


            $this->simpanDetail(
                $penjualan->id,
                $data['detail']
            );

        });


        return redirect()
            ->route('penjualan_pengurus.index')
            ->with(
                'success',
                'Penjualan berhasil diperbarui'
            );
    }


    public function destroy($id)
    {
        $penjualan = $this->ambilData($id);


        DB::transaction(function () use ($penjualan) {

            DetailPenjualan::where(
                'penjualan_id',
                $penjualan->id
            )->delete();

            $penjualan->delete();

        });


        return redirect()
            ->route('penjualan_pengurus.index')
            ->with(
                'success',
                'Penjualan berhasil dihapus'
            );
    }


    private function ambilData($id)
    {
        return Penjualan::with('detail')
            ->where(
                'warga_id',
                Auth::id()
            )
            ->where(
                'status_pengambilan',
                'selesai'
            )
            ->findOrFail($id);
    }


    private function validasi(Request $request)
{
    return $request->validate(

        [

            'tanggal_jual' =>
                'required|date',

            'metode_pencairan' =>
                'required|in:saldo,cash,hibah',

            'detail' =>
                'required|array|min:1',

            'detail.*.sampah_id' =>
                'required|exists:sampah,id',

            'detail.*.berat' =>
                'required|numeric|min:0.1',

            'detail.*.harga_per_kg' =>
                'required|numeric|min:0',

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

            'detail' =>
                'Detail penjualan',

            'detail.*.sampah_id' =>
                'Jenis sampah',

            'detail.*.berat' =>
                'Berat',

            'detail.*.harga_per_kg' =>
                'Harga per kg',

        ]

    );
}

    private function hitungTotal($detail)
    {
        $totalBerat = 0;
        $totalHarga = 0;


        foreach ($detail as $item) {

            $totalBerat += $item['berat'];

            $totalHarga +=
                $item['berat'] *
                $item['harga_per_kg'];

        }


        return [
            $totalBerat,
            $totalHarga
        ];
    }


    private function simpanDetail($penjualanId, $detail)
    {
        foreach ($detail as $item) {

            DetailPenjualan::create([

                'penjualan_id' =>
                    $penjualanId,

                'sampah_id' =>
                    $item['sampah_id'],

                'berat' =>
                    $item['berat'],

                'harga_per_kg' =>
                    $item['harga_per_kg'],

                'subtotal' =>
                    $item['berat'] *
                    $item['harga_per_kg'],
            ]);

        }
    }
}