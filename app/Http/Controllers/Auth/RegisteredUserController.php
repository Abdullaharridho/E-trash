<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display registration page
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle register process
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'nik' => [
                'required',
                'digits:16',
                'unique:users,nik',
            ],

            'email' => [
                'required',
                'max:255',
                'unique:users,email',
            ],

            'nomor_hp' => [
                'required',
                'string',
                'max:15',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],

        ], [

            'nama.required' => 'Nama lengkap wajib diisi.',

            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',

            'nomor_hp.required' => 'Nomor HP wajib diisi.',
            'nomor_hp.max' => 'Nomor HP maksimal 15 digit.',

            'alamat.required' => 'Alamat wajib diisi.',

            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([

            'nama' => $validated['nama'],

            'nik' => $validated['nik'],

            'email' => $validated['email'],

            'nomor_hp' => $validated['nomor_hp'],

            'alamat' => $validated['alamat'],

            'password' => $validated['password'],

            'role' => 'warga',

            'status' => 'aktif',

            'jabatan_id' => null,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('warga.dashboard')
            ->with(
                'success',
                'Registrasi berhasil. Selamat datang di E-Trash.'
            );
    }
}
