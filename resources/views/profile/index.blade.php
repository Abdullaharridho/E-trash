<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="max-w-5xl mx-auto py-10 px-4">

        {{-- Pesan sukses --}}
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Card Profil --}}
            <div class="bg-white rounded-2xl shadow p-6">
                <div class="flex flex-col items-center">

                    <div class="w-24 h-24 rounded-full bg-blue-600 flex items-center justify-center text-white text-4xl font-bold">
                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                    </div>

                    <h1 class="mt-4 text-2xl font-bold text-gray-800">
                        {{ $user->nama }}
                    </h1>

                    <p class="text-gray-500">
                        {{ $user->email }}
                    </p>

                    <div class="mt-6 w-full space-y-4">

                        <div>
                            <p class="text-sm text-gray-500">Nomor HP</p>
                            <p class="font-semibold text-gray-800">
                                {{ $user->nomor_hp }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Alamat</p>
                            <p class="font-semibold text-gray-800">
                                {{ $user->alamat }}
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Form Edit Profil --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow p-6">

                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Edit Profil
                </h2>

                <form action="{{ route('profilenew.update') }}" method="POST">
                    @csrf
                    @method('PATCH')


                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="block mb-2 font-medium">Nama</label>
                            <input
                                type="text"
                                name="nama"
                                value="{{ old('nama', $user->nama) }}"
                                class="w-full border rounded-lg px-4 py-3">

                            @error('nama')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Email</label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                class="w-full border rounded-lg px-4 py-3">

                            @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Nomor HP</label>
                            <input
                                type="text"
                                name="nomor_hp"
                                value="{{ old('nomor_hp', $user->nomor_hp) }}"
                                class="w-full border rounded-lg px-4 py-3">

                            @error('nomor_hp')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">Alamat</label>
                            <textarea
                                name="alamat"
                                rows="3"
                                class="w-full border rounded-lg px-4 py-3">{{ old('alamat', $user->alamat) }}</textarea>

                            @error('alamat')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <hr class="my-8">

                    <h3 class="text-xl font-semibold mb-5">
                        Ubah Password (Opsional)
                    </h3>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="block mb-2 font-medium">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="w-full border rounded-lg px-4 py-3">

                            @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-2 font-medium">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                class="w-full border rounded-lg px-4 py-3">
                        </div>

                    </div>

                    <div class="mt-8">
                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>

</body>

</html>