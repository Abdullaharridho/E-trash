<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Kas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PemasukanController extends Controller
{
    /**
     * TAMPILKAN DATA
     */
    public function index()
    {
        $data = Pemasukan::with('user')->latest()->get();
        return view('admin.pemasukan.index', compact('data'));
    }

    /**
     * FORM TAMBAH
     */
    public function create()
    {
        return view('admin.pemasukan.tambah');
    }

    /**
     * SIMPAN DATA
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'nama' => 'required',
                'nominal' => 'required|numeric|min:1',
                'gambar' => 'nullable|image|max:10000',
                'keterangan' => 'nullable'
            ],
            [
                'required' => ':attribute wajib diisi.',
                'numeric' => ':attribute harus berupa angka.',
                'min' => ':attribute minimal :min.',
                'image' => ':attribute harus berupa gambar.',
                'max' => ':attribute maksimal :max KB.',
            ],
            [
                'nama' => 'Nama pemasukan',
                'nominal' => 'Nominal',
                'gambar' => 'Gambar',
                'keterangan' => 'Keterangan',
            ]
        );

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('pemasukan', 'public');
        }

        // 1. SIMPAN KE TABEL PEMASUKAN
        $pemasukan = Pemasukan::create([
            'nama' => $request->nama,
            'nominal' => $request->nominal,
            'gambar' => $gambar,
            'user_id' => Auth::id(),
            'keterangan' => $request->keterangan
        ]);

        // 2. SIMPAN KE TABEL KAS
        Kas::create([
            'jenis' => 'masuk',
            'nama' => $request->nama,
            'nominal' => $request->nominal,
            'gambar' => $gambar,
            'user_id' => Auth::id(),
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil ditambahkan & tercatat di kas');
    }

    /**
     * FORM EDIT
     */
    public function edit($id)
    {
        $data = Pemasukan::findOrFail($id);
        return view('admin.pemasukan.edit', compact('data'));
    }

    /**
     * UPDATE DATA
     */
    public function update(Request $request, $id)
    {
        $data = Pemasukan::findOrFail($id);

        $request->validate(
            [
                'nama' => 'required',
                'nominal' => 'required|numeric|min:1',
                'gambar' => 'nullable|image|max:2048',
                'keterangan' => 'nullable'
            ],
            [
                'required' => ':attribute wajib diisi.',
                'numeric' => ':attribute harus berupa angka.',
                'min' => ':attribute minimal :min.',
                'image' => ':attribute harus berupa gambar.',
                'max' => ':attribute maksimal :max KB.',
            ],
            [
                'nama' => 'Nama pemasukan',
                'nominal' => 'Nominal',
                'gambar' => 'Gambar',
                'keterangan' => 'Keterangan',
            ]
        );

        // cek gambar baru
        if ($request->hasFile('gambar')) {

            if ($data->gambar) {
                Storage::disk('public')->delete($data->gambar);
            }

            $data->gambar = $request->file('gambar')->store('pemasukan', 'public');
        }

        $data->update([
            'nama' => $request->nama,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
            'gambar' => $data->gambar,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('pemasukan.index')
            ->with('success', 'Data pemasukan berhasil diupdate');
    }

    /**
     * HAPUS DATA
     */
    public function destroy($id)
    {
        $data = Pemasukan::findOrFail($id);

        // hapus gambar jika ada
        if ($data->gambar) {
            Storage::disk('public')->delete($data->gambar);
        }

        $data->delete();

        return back()->with('success', 'Data berhasil dihapus');
    }
}