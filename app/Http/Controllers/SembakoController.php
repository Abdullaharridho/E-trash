<?php

namespace App\Http\Controllers;

use App\Models\Sembako;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SembakoController extends Controller
{
    public function index()
    {
        $data = Sembako::with([
            'pengurus',
            'stok',
            'pencairan'
        ])->latest()->get();

        return view('admin.sembako.index', compact('data'));
    }

    public function create()
    {
        return view('admin.sembako.tambah');
    }

    public function store(Request $request)
    {
       $request->validate([
    'nama'    => 'required|string|max:255',
    'harga'   => 'required|numeric|min:0',
    'volume'  => 'required|in:KG,L',
    'gambar'  => 'nullable|image|max:10000',
], [
    'nama.required'   => 'Nama sembako wajib diisi.',
    'nama.string'     => 'Nama sembako harus berupa teks.',
    'nama.max'        => 'Nama sembako maksimal 255 karakter.',

    'harga.required'  => 'Harga wajib diisi.',
    'harga.numeric'   => 'Harga harus berupa angka.',
    'harga.min'       => 'Harga tidak boleh kurang dari 0.',

    'volume.required' => 'Satuan wajib dipilih.',
    'volume.in'       => 'Satuan harus berupa KG atau L.',

    'gambar.image'    => 'File yang dipilih harus berupa gambar.',
    'gambar.max'      => 'Ukuran gambar maksimal 10 MB.',
]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('sembako', 'public');
        }

        Sembako::create([
            'nama'         => $request->nama,
            'harga'        => $request->harga,
            'volume'       => $request->volume,
            'gambar'       => $gambar,
            'pengurus_id'  => Auth::id(),
        ]);

        return redirect()
            ->route('sembako.index')
            ->with('success', 'Data sembako berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = Sembako::findOrFail($id);

        return view('admin.sembako.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Sembako::findOrFail($id);

        $request->validate([
    'nama'    => 'required|string|max:255',
    'harga'   => 'required|numeric|min:0',
    'volume'  => 'required|in:KG,L',
    'gambar'  => 'nullable|image|max:2048',
], [
    'nama.required'   => 'Nama sembako wajib diisi.',
    'nama.string'     => 'Nama sembako harus berupa teks.',
    'nama.max'        => 'Nama sembako maksimal 255 karakter.',

    'harga.required'  => 'Harga wajib diisi.',
    'harga.numeric'   => 'Harga harus berupa angka.',
    'harga.min'       => 'Harga tidak boleh kurang dari 0.',

    'volume.required' => 'Satuan wajib dipilih.',
    'volume.in'       => 'Satuan harus berupa KG atau L.',

    'gambar.image'    => 'File yang dipilih harus berupa gambar.',
    'gambar.max'      => 'Ukuran gambar maksimal 2 MB.',
]);

        if ($request->hasFile('gambar')) {

            if ($data->gambar && Storage::disk('public')->exists($data->gambar)) {
                Storage::disk('public')->delete($data->gambar);
            }

            $data->gambar = $request->file('gambar')->store('sembako', 'public');
        }

        $data->nama = $request->nama;
        $data->harga = $request->harga;
        $data->volume = $request->volume;

        // mencatat siapa yang terakhir mengubah data
        $data->pengurus_id = Auth::id();

        $data->save();

        return redirect()
            ->route('sembako.index')
            ->with('success', 'Data sembako berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = Sembako::findOrFail($id);

        // Jangan boleh dihapus jika pernah dipakai
        if ($data->stok()->exists()) {
            return back()->with('error', 'Sembako tidak dapat dihapus karena sudah memiliki riwayat stok.');
        }

        if ($data->pencairan()->exists()) {
            return back()->with('error', 'Sembako tidak dapat dihapus karena sudah pernah dicairkan.');
        }

        if ($data->gambar && Storage::disk('public')->exists($data->gambar)) {
            Storage::disk('public')->delete($data->gambar);
        }

        $data->delete();

        return back()->with('success', 'Data sembako berhasil dihapus.');
    }
}