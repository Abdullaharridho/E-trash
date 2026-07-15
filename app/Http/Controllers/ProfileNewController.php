<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileNewController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view(
            'profile.index',
            compact('user')
        );
    }


   public function update(Request $request)
{
    $user = Auth::user();

    $data = $request->validate(

    [

        'nama' =>
        'required|string|max:255',

        'email' =>
        'required|email|unique:users,email,' . $user->id,

        'nomor_hp' =>
        'required|string|max:20',

        'alamat' =>
        'required|string',

        'password' =>
        'nullable|min:8|confirmed',

    ],

    [

        'required' =>
        ':attribute wajib diisi.',

        'string' =>
        ':attribute harus berupa teks.',

        'email' =>
        ':attribute harus berupa alamat email yang valid.',

        'unique' =>
        ':attribute sudah digunakan.',

        'max' =>
        ':attribute maksimal :max karakter.',

        'min' =>
        ':attribute minimal :min karakter.',

        'confirmed' =>
        'Konfirmasi :attribute tidak sesuai.',

    ],

    [

        'nama' =>
        'Nama',

        'email' =>
        'Email',

        'nomor_hp' =>
        'Nomor HP',

        'alamat' =>
        'Alamat',

        'password' =>
        'Password',

    ]

);

    $user->update([
        'nama' => $data['nama'],
        'email' => $data['email'],
        'nomor_hp' => $data['nomor_hp'],
        'alamat' => $data['alamat']
    ]);

    if (!empty($data['password'])) {
        $user->update([
            'password' => Hash::make($data['password'])
        ]);
    }

    // 🔥 redirect berdasarkan role
    if ($user->role === 'pengurus') {
        return redirect('/admin/dashboard')
            ->with('success', 'Profil berhasil diperbarui');
    }

    if ($user->role === 'petugas') {
        return redirect('/dashboard/petugas')
            ->with('success', 'Profil berhasil diperbarui');
    }

    if ($user->role === 'warga') {
        return redirect('/dashboard/warga')
            ->with('success', 'Profil berhasil diperbarui');
    }

    // fallback
    return back()->with('success', 'Profil berhasil diperbarui');
}
}