<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;
use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    /**
     * Menampilkan daftar visi dan misi
     */
    public function index()
    {
        $visiMisi = VisiMisi::latest()->get();

        return view(
            'admin.visimisi.index',
            compact('visiMisi')
        );
    }


    /**
     * Form tambah
     */
    public function create()
    {
        return view('admin.visimisi.tambah');
    }


    /**
     * Menyimpan data
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:visi,misi',
            'isi' => 'required',
        ], [
            'jenis.required' => 'Jenis harus dipilih',
            'isi.required' => 'Isi tidak boleh kosong',
        ]);


        VisiMisi::create([
            'jenis' => $request->jenis,
            'isi' => $request->isi,
        ]);


        return redirect()
            ->route('visimisi.index')
            ->with(
                'success',
                ucfirst($request->jenis) . ' berhasil ditambahkan'
            );
    }


    /**
     * Form edit
     */
    public function edit($id)
    {
        $visiMisi = VisiMisi::findOrFail($id);

        return view(
            'admin.visimisi.edit',
            compact('visiMisi')
        );
    }


    /**
     * Update data
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis' => 'required|in:visi,misi',
            'isi' => 'required',
        ]);


        $visiMisi = VisiMisi::findOrFail($id);


        $visiMisi->update([
            'jenis' => $request->jenis,
            'isi' => $request->isi,
        ]);


        return redirect()
            ->route('visimisi.index')
            ->with(
                'success',
                ucfirst($request->jenis) . ' berhasil diperbarui'
            );
    }


    /**
     * Hapus data
     */
    public function destroy($id)
    {
        $visiMisi = VisiMisi::findOrFail($id);


        $jenis = $visiMisi->jenis;


        $visiMisi->delete();


        return redirect()
            ->route('visimisi.index')
            ->with(
                'success',
                ucfirst($jenis) . ' berhasil dihapus'
            );
    }
}