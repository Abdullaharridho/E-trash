<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun | E-Trash</title>

    <link rel="icon"
        type="image/png"
        href="{{ asset('storage/logo.png') }}">

    <script src="https://cdn.tailwindcss.com"></script>

    <script defer
        src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js">
    </script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="min-h-screen bg-gradient-to-br from-green-700 via-green-600 to-green-500 flex items-center justify-center p-6">

    <div class="w-full max-w-6xl bg-white rounded-3xl shadow-2xl overflow-hidden">

        <div class="grid md:grid-cols-2">

            <!-- KIRI -->
            <div class="hidden md:flex flex-col justify-center p-12 bg-green-700 text-white">

                <div>

                    <i class="fas fa-recycle text-7xl mb-6"></i>

                    <h1 class="text-5xl font-bold">
                        E-Trash
                    </h1>

                    <h2 class="text-2xl font-semibold mt-3">
                        Pokmas Griya Asieg
                    </h2>

                    <p class="mt-6 text-green-100 leading-relaxed">

                        Bergabunglah bersama kami untuk menjaga lingkungan,
                        mengelola sampah lebih baik,
                        dan memberikan manfaat bagi sesama.

                    </p>

                </div>

            </div>

            <!-- KANAN -->
            <div class="p-10 md:p-14">

                <div class="mb-8">

                    <h2 class="text-4xl font-bold text-gray-800">

                        Daftar Akun

                    </h2>

                    <p class="text-gray-500 mt-2">

                        Lengkapi data berikut untuk membuat akun warga.

                    </p>

                </div>

                @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-300 text-red-700 rounded-xl p-4">

                    <ul class="list-disc ml-5">

                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
                @endif

                <form action="{{ route('register') }}"
                    method="POST">

                    @csrf

                    <!-- Nama -->
                    <div class="mb-5">

                        <label class="block mb-2 font-medium">

                            Nama Lengkap

                        </label>

                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama lengkap"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

                    </div>

                    <!-- NIK -->
                    <div class="mb-5">

                        <label class="block mb-2 font-medium">

                            NIK

                        </label>

                        <input
                            type="text"
                            name="nik"
                            maxlength="16"
                            value="{{ old('nik') }}"
                            placeholder="16 digit NIK"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

                    </div>

                    <!-- Email -->
                    <div class="mb-5">

                        <label class="block mb-2 font-medium">
                            Username
                        </label>

                        <input
                            type="text"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Contoh: Warga123"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

                        @error('email')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                        @enderror

                    </div>

                    <!-- Nomor HP -->
                    <div class="mb-5">

                        <label class="block mb-2 font-medium">

                            Nomor HP

                        </label>

                        <input
                            type="text"
                            name="nomor_hp"
                            value="{{ old('nomor_hp') }}"
                            placeholder="08xxxxxxxxxx"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

                    </div>

                    <!-- Alamat -->
                    <div class="mb-5">

                        <label class="block mb-2 font-medium">

                            Alamat

                        </label>

                        <textarea
                            name="alamat"
                            rows="3"
                            placeholder="Masukkan alamat lengkap"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">{{ old('alamat') }}</textarea>

                    </div>

                    <!-- Password -->
                    <div class="mb-5">

                        <label class="block mb-2 font-medium">

                            Password

                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-6">

                        <label class="block mb-2 font-medium">

                            Konfirmasi Password

                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none">

                    </div>

                    <!-- Hidden Value -->
                    <input
                        type="hidden"
                        name="role"
                        value="warga">

                    <input
                        type="hidden"
                        name="status"
                        value="aktif">

                    <button
                        type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white py-4 rounded-xl font-semibold transition">

                        <i class="fas fa-user-plus mr-2"></i>

                        Daftar Sekarang

                    </button>

                    <div class="text-center mt-6">

                        <a href="{{ route('login') }}"
                            class="text-green-700 hover:underline">

                            Sudah punya akun? Login disini

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>