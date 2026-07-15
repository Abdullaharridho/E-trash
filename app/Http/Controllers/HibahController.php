<?php

namespace App\Http\Controllers;

use App\Models\Hibah;
use Illuminate\Http\Request;

class HibahController extends Controller
{
    public function index()
{
    $hibah = Hibah::with('warga')
        ->latest()
        ->get();

    return view(
        'admin.hibah.index',
        compact('hibah')
    );
}

public function edit($id)
{
    $hibah = Hibah::with('warga')
        ->findOrFail($id);

    return view(
        'admin.hibah.edit',
        compact('hibah')
    );
}

public function update(Request $request, $id)
{
    $request->validate(
        [
            'nominal' => 'required|numeric|min:1',
            'status' => 'required|in:pending,diterima',
            'jenis' => 'required|in:masuk,keluar',
            'keterangan' => 'nullable'
        ],
        [
            'nominal.required' => 'Nominal hibah wajib diisi.',
            'nominal.numeric' => 'Nominal hibah harus berupa angka.',
            'nominal.min' => 'Nominal hibah minimal Rp1.',

            'status.required' => 'Status hibah wajib dipilih.',
            'status.in' => 'Status hibah tidak valid.',

            'jenis.required' => 'Jenis hibah wajib dipilih.',
            'jenis.in' => 'Jenis hibah tidak valid.',
        ]
    );

    Hibah::findOrFail($id)->update([
        'nominal' => $request->nominal,
        'status' => $request->status,
        'jenis' => $request->jenis,
        'keterangan' => $request->keterangan
    ]);

    return redirect()
        ->route('hibah.index')
        ->with('success', 'Data hibah berhasil diperbarui.');
}
}
