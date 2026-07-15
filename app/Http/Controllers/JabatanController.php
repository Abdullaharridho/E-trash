<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JabatanController extends Controller
{
    /**
     * Menampilkan daftar jabatan.
     */
    public function index()
    {
        $jabatans = Jabatan::latest()->get();

        return view('admin.jabatan.index', compact('jabatans'));
    }

    /**
     * Menyimpan data jabatan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => [
                'required',
                Rule::unique('jabatan', 'nama_jabatan'),
            ],
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.unique' => 'Nama jabatan sudah ada.',
        ]);

        Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan,
        ]);

        return redirect()->back()->with('success', 'Jabatan berhasil ditambahkan.');
    }

    /**
     * Memperbarui data jabatan.
     */
    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $request->validate([
            'nama_jabatan' => [
                'required',
                Rule::unique('jabatan', 'nama_jabatan')->ignore($jabatan->id),
            ],
        ], [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.unique' => 'Nama jabatan sudah ada.',
        ]);

        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
        ]);

        return redirect()->back()->with('success', 'Jabatan berhasil diperbarui.');
    }

    /**
     * Menghapus data jabatan.
     */
    public function destroy($id)
    {
        $jabatan = Jabatan::findOrFail($id);

        $jabatan->delete();

        return redirect()->back()->with('success', 'Jabatan berhasil dihapus.');
    }
}