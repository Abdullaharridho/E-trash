<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }


    public function store(LoginRequest $request): RedirectResponse
{
    $user = User::where('email', $request->email)->first();


    if (!$user) {
return back()
    ->withInput()
    ->with('error_email', 'Username tidak ditemukan.');
    }


    if (!Auth::attempt([
        'email' => $request->email,
        'password' => $request->password
    ], $request->boolean('remember'))) {

        return back()
            ->withInput()
            ->with('error_password', 'Username atau Password salah.');
    }

    $request->session()->regenerate();

    $user = Auth::user();


    if ($user->status !== 'aktif') {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return back()->with('error_status', 'Akun Anda tidak aktif. Silakan hubungi administrator.');
    }


    switch ($user->role) {

       case 'pengurus':
    return redirect()
        ->route('admin.index')
        ->with('success', 'Selamat datang, '.$user->nama.'!');

case 'petugas':
    return redirect()
        ->route('petugas.dashboard')
        ->with('success', 'Selamat datang, '.$user->nama.'!');

case 'warga':
    return redirect()
        ->route('warga.dashboard')
        ->with('success', 'Selamat datang, '.$user->nama.'!');
        default:

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return back()->with('error_role', 'Role tidak dikenali.');
    }
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}