<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::latest()->get();

        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    public function tambah()
    {
        return view('admin.kegiatan.tambah');
    }

    public function simpan(Request $request)
    {
        $request->validate(
            [
                'nama_kegiatan' => 'required|max:255',
                'tanggal' => 'required|date',
                'platform' => 'required',
                'link' => 'required|url',
                'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:10000'
            ],
            [
                'nama_kegiatan.required' => 'Nama kegiatan tidak boleh kosong.',
                'tanggal.required' => 'Tanggal kegiatan tidak boleh kosong.',
                'tanggal.date' => 'Tanggal kegiatan tidak valid.',
                'platform.required' => 'Platform tidak boleh kosong.',
                'link.required' => 'Link kegiatan tidak boleh kosong.',
                'link.url' => 'Link kegiatan harus berupa URL yang valid.',
                'gambar.required' => 'Gambar kegiatan tidak boleh kosong.',
                'gambar.image' => 'File harus berupa gambar.',
                'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'gambar.max' => 'Ukuran gambar maksimal 2 MB.'
            ]
        );

        $gambar = $request->file('gambar')
            ->store('kegiatan', 'public');

        Kegiatan::create([
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'platform' => $request->platform,
            'link' => $request->link,
            'gambar' => $gambar
        ]);

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Data kegiatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $request->validate(
            [
                'nama_kegiatan' => 'required|max:255',
                'tanggal' => 'required|date',
                'platform' => 'required',
                'link' => 'required|url',
                'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
            ],
            [
                'nama_kegiatan.required' => 'Nama kegiatan tidak boleh kosong.',
                'tanggal.required' => 'Tanggal kegiatan tidak boleh kosong.',
                'tanggal.date' => 'Tanggal kegiatan tidak valid.',
                'platform.required' => 'Platform tidak boleh kosong.',
                'link.required' => 'Link kegiatan tidak boleh kosong.',
                'link.url' => 'Link kegiatan harus berupa URL yang valid.',
                'gambar.image' => 'File harus berupa gambar.',
                'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'gambar.max' => 'Ukuran gambar maksimal 2 MB.'
            ]
        );

        $data = [
            'nama_kegiatan' => $request->nama_kegiatan,
            'tanggal' => $request->tanggal,
            'platform' => $request->platform,
            'link' => $request->link
        ];

        if ($request->hasFile('gambar')) {

            if (
                $kegiatan->gambar &&
                Storage::disk('public')->exists($kegiatan->gambar)
            ) {
                Storage::disk('public')->delete($kegiatan->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('kegiatan', 'public');
        }

        $kegiatan->update($data);

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if (
            $kegiatan->gambar &&
            Storage::disk('public')->exists($kegiatan->gambar)
        ) {
            Storage::disk('public')->delete($kegiatan->gambar);
        }

        $kegiatan->delete();

        return redirect()
            ->route('kegiatan.index')
            ->with('success', 'Data kegiatan berhasil dihapus.');
    }
}