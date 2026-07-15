<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PengurusController extends Controller
{
    public function index()
    {
        $pengurus = User::with('jabatan')
            ->where('role', 'pengurus')
            ->latest()
            ->get();

        return view('admin.pengurus.index', compact('pengurus'));
    }


    public function tambah()
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('admin.pengurus.tambah', compact('jabatans'));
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
            'alamat'     => $request->alamat,
            'nomor_hp'   => $request->nomor_hp,
            'jabatan_id' => $request->jabatan_id,
            'role'       => 'pengurus',
            'status'     => 'aktif',
        ]);


        return redirect()
            ->route('pengurus.index')
            ->with('success', 'Pengurus berhasil ditambahkan');
    }


    public function edit($id)
    {
        $pengurus = User::findOrFail($id);

        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('admin.pengurus.edit', compact('pengurus', 'jabatans'));
    }


    public function update(Request $request, $id)
    {
        $pengurus = User::findOrFail($id);


        $request->validate([
            'nama'       => 'required',
            'nik'        => 'required|unique:users,nik,' . $id,
            'email'      => 'required|email|unique:users,email,' . $id,
            'password'   => 'nullable|min:6',
            'alamat'     => 'nullable|string',
            'nomor_hp'   => 'nullable|string|max:20',
            'jabatan_id' => 'nullable|exists:jabatan,id',
            'status'     => 'required|in:aktif,nonaktif',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);


        $data = [
            'nama'       => $request->nama,
            'nik'        => $request->nik,
            'email'      => $request->email,
            'alamat'     => $request->alamat,
            'nomor_hp'   => $request->nomor_hp,
            'jabatan_id' => $request->jabatan_id,
            'status'     => $request->status,
        ];


        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }


        $pengurus->update($data);


        return redirect()
            ->route('pengurus.index')
            ->with('success', 'Pengurus berhasil diperbarui');
    }


    public function hapus($id)
    {
        User::findOrFail($id)->delete();


        return redirect()
            ->route('pengurus.index')
            ->with('success', 'Pengurus berhasil dihapus');
    }
}