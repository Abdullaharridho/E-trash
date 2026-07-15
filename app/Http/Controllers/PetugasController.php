<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::with('jabatan')
            ->where('role', 'petugas')
            ->latest()
            ->get();

        return view('admin.petugas.index', compact('petugas'));
    }

    public function tambah()
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('admin.petugas.tambah', compact('jabatans'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama'       => 'required',
            'nik'        => 'required|unique:users,nik',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
            'alamat'     => 'nullable|string',
            'nomor_hp'   => 'nullable|string|max:20',
            'jabatan_id' => 'nullable|exists:jabatan,id',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'nama'       => $request->nama,
            'nik'        => $request->nik,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'petugas',
            'status'     => 'aktif',
            'alamat'     => $request->alamat,
            'nomor_hp'   => $request->nomor_hp,
            'jabatan_id' => $request->jabatan_id,
        ]);

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Petugas berhasil ditambahkan');
    }

    public function edit($id)
    {
        $petugas = User::findOrFail($id);
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('admin.petugas.edit', compact('petugas', 'jabatans'));
    }

    public function update(Request $request, $id)
    {
        $petugas = User::findOrFail($id);

        $request->validate([
            'nama'       => 'required',
            'nik'        => 'required|unique:users,nik,' . $id,
            'email'      => 'required|email|unique:users,email,' . $id,
            'alamat'     => 'nullable|string',
            'nomor_hp'   => 'nullable|string|max:20',
            'jabatan_id' => 'nullable|exists:jabatan,id',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
        ]);

        $data = [
            'nama'       => $request->nama,
            'nik'        => $request->nik,
            'email'      => $request->email,
            'status'     => $request->status,
            'alamat'     => $request->alamat,
            'nomor_hp'   => $request->nomor_hp,
            'jabatan_id' => $request->jabatan_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $petugas->update($data);

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Petugas berhasil diperbarui');
    }

    public function hapus($id)
    {
        User::findOrFail($id)->delete();

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Petugas berhasil dihapus');
    }
}