<?php

namespace App\Http\Controllers;

use App\Models\PencairanSembako;
use App\Models\Sembako;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PencairanSembakoPetugasController extends Controller
{
    /**
     * LIST DATA PETUGAS
     */
    public function index()
    {
        $pencairan = PencairanSembako::with([
                'warga',
                'sembako',
                'pengurus'
            ])
            ->where('warga_id', Auth::id())
            ->latest()
            ->get();

        return view(
            'petugas.pencairan_sembako.index',
            compact('pencairan')
        );
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        $sembako = Sembako::orderBy('nama')->get();

        $saldo = Auth::user()->saldo->saldo ?? 0;

        return view(
            'petugas.pencairan_sembako.create',
            compact('sembako', 'saldo')
        );
    }

    /**
     * SIMPAN PENGAJUAN
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'items' => 'required|array|min:1',

                'items.*.sembako_id' => 'required|exists:sembako,id',

                'items.*.jumlah' => 'required|integer|min:1',

                'items.*.catatan' => 'nullable|string|max:500',
            ],
            [
                'required' => ':attribute wajib diisi.',
                'array' => ':attribute tidak valid.',
                'exists' => ':attribute yang dipilih tidak valid.',
                'integer' => ':attribute harus berupa angka.',
                'string' => ':attribute harus berupa teks.',
                'min' => ':attribute minimal :min.',
                'max' => ':attribute maksimal :max karakter.',
            ],
            [
                'items' => 'Daftar sembako',
                'items.*.sembako_id' => 'Sembako',
                'items.*.jumlah' => 'Jumlah',
                'items.*.catatan' => 'Catatan',
            ]
        );

        DB::transaction(function () use ($request) {

            $saldo = Auth::user()->saldo;

            if (!$saldo) {
                throw ValidationException::withMessages([
                    'saldo' => 'Saldo tidak ditemukan.'
                ]);
            }

            $totalKeseluruhan = 0;

            /*
            |--------------------------------------------------------------------------
            | Hitung Total Keseluruhan
            |--------------------------------------------------------------------------
            */

            foreach ($request->items as $item) {

                $sembako = Sembako::findOrFail(
                    $item['sembako_id']
                );

                $subtotal = $sembako->harga * $item['jumlah'];

                $totalKeseluruhan += $subtotal;
            }

            /*
            |--------------------------------------------------------------------------
            | Cek Saldo
            |--------------------------------------------------------------------------
            */

            if ($saldo->saldo < $totalKeseluruhan) {

                throw ValidationException::withMessages([
                    'saldo' => 'Saldo Anda tidak mencukupi.'
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Cek Stok
            |--------------------------------------------------------------------------
            */

            foreach ($request->items as $item) {

                $sembako = Sembako::findOrFail(
                    $item['sembako_id']
                );

                if ($sembako->stok_tersedia < $item['jumlah']) {

                    throw ValidationException::withMessages([
                        'items' =>
                            'Stok ' .
                            $sembako->nama .
                            ' hanya tersedia ' .
                            $sembako->stok_tersedia .
                            ' ' .
                            $sembako->volume .
                            '.'
                    ]);

                }

            }

            /*
            |--------------------------------------------------------------------------
            | Simpan Semua Item
            |--------------------------------------------------------------------------
            */

            foreach ($request->items as $item) {

                $sembako = Sembako::findOrFail(
                    $item['sembako_id']
                );

                $subtotal = $sembako->harga * $item['jumlah'];

                PencairanSembako::create([

                    'warga_id' => Auth::id(),

                    'sembako_id' => $sembako->id(),

                    'jumlah' => $item['jumlah'],

                    'total_harga' => $subtotal,

                    'status' => 'pending',

                    'catatan' => $item['catatan'] ?? null,

                ]);

            }

        });

        return redirect()
            ->route('petugassembako.index')
            ->with(
                'success',
                'Pengajuan berhasil dikirim dan menunggu persetujuan pengurus.'
            );
    }
}