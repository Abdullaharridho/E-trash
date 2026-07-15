<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class PengangkatanController extends Controller
{
    /**
     * Menampilkan daftar warga yang dapat diangkat.
     */
    public function index()
    {
        $warga = User::with('jabatan')
            ->orderBy('nama', 'asc')
            ->get();

        $totalWarga = User::where('role', 'warga')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalPengurus = User::where('role', 'pengurus')->count();
        $totalUser = User::count();

        return view('admin.pengangkatan.index', compact(
            'warga',
            'totalWarga',
            'totalPetugas',
            'totalPengurus',
            'totalUser'
        ));
    }

    /**
     * Menampilkan form pengangkatan warga.
     */
    public function create($id)
    {
        $warga = User::findOrFail($id);

        $jabatan = Jabatan::all();

        return view(
            'admin.pengangkatan.create',
            compact(
                'warga',
                'jabatan'
            )
        );
    }

    /**
     * Proses menyimpan pengangkatan warga.
     */
    public function store(Request $request, $id)
    {
        $request->validate(
            [
                'role' => 'required|in:petugas,pengurus',
                'jabatan_id' => 'required|exists:jabatan,id',
            ],
            [
                'required' => ':attribute wajib dipilih.',
                'in' => ':attribute tidak valid.',
                'exists' => ':attribute yang dipilih tidak ditemukan.',
            ],
            [
                'role' => 'Role',
                'jabatan_id' => 'Jabatan',
            ]
        );

        $warga = User::findOrFail($id);

        $warga->update([
            'role'       => $request->role,
            'jabatan_id' => $request->jabatan_id,
        ]);

        return redirect()
            ->route('pengangkatan.index')
            ->with(
                'success',
                'Warga ' . $warga->nama . ' berhasil diangkat menjadi ' . $request->role
            );
    }
}