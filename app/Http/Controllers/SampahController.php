<?php

namespace App\Http\Controllers;

use App\Models\Sampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SampahController extends Controller
{
    public function index()
    {
        $sampah = Sampah::latest()->get();

        return view('admin.sampah.index', compact('sampah'));
    }

    public function tambah()
    {
        return view('admin.sampah.tambah');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_sampah' => 'required',
            'harga_per_kg' => 'required|numeric',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:10000'
        ], [
            'nama_sampah.required' => 'Kolom nama sampah tidak boleh kosong.',
            'harga_per_kg.required' => 'Kolom harga per kg tidak boleh kosong.',
            'harga_per_kg.numeric' => 'Harga harus berupa angka.',
            'gambar.required' => 'Gambar wajib diupload.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus jpg, jpeg, png atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2MB.'
        ]);

        $namaFile = null;

        if ($request->hasFile('gambar')) {

            $file = $request->file('gambar');

            $namaFile = time() . '_' . $file->getClientOriginalName();

            $file->storeAs(
                'sampah',
                $namaFile,
                'public'
            );
        }

        Sampah::create([
            'nama_sampah' => $request->nama_sampah,
            'harga_per_kg' => $request->harga_per_kg,
            'gambar' => $namaFile,
        ]);

        return redirect()
            ->route('sampah.index')
            ->with('success', 'Data sampah berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $sampah = Sampah::findOrFail($id);

        return view('admin.sampah.edit', compact('sampah'));
    }

    public function update(Request $request, $id)
    {
        $sampah = Sampah::findOrFail($id);

        $request->validate([
            'nama_sampah' => 'required',
            'harga_per_kg' => 'required|numeric',
        ], [
            'nama_sampah.required' => 'Kolom nama sampah tidak boleh kosong.',
            'harga_per_kg.required' => 'Kolom harga per kg tidak boleh kosong.',
            'harga_per_kg.numeric' => 'Harga harus berupa angka.'
        ]);

        $data = [
            'nama_sampah' => $request->nama_sampah,
            'harga_per_kg' => $request->harga_per_kg,
        ];

        if ($request->hasFile('gambar')) {

            if (
                $sampah->gambar &&
                Storage::disk('public')->exists('sampah/' . $sampah->gambar)
            ) {
                Storage::disk('public')->delete('sampah/' . $sampah->gambar);
            }

            $file = $request->file('gambar');

            $namaFile = time() . '_' . $file->getClientOriginalName();

            $file->storeAs(
                'sampah',
                $namaFile,
                'public'
            );

            $data['gambar'] = $namaFile;
        }

        $sampah->update($data);

        return redirect()
            ->route('sampah.index')
            ->with('success', 'Data sampah berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $sampah = Sampah::findOrFail($id);

        if (
            $sampah->gambar &&
            Storage::disk('public')->exists('sampah/' . $sampah->gambar)
        ) {
            Storage::disk('public')->delete('sampah/' . $sampah->gambar);
        }

        $sampah->delete();

        return redirect()
            ->route('sampah.index')
            ->with('success', 'Data sampah berhasil dihapus.');
    }
}