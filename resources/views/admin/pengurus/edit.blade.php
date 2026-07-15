@extends('sideadmin')

@section('title','Edit Pengurus')
@section('header','Edit Pengurus')

@section('konten')

<div class="max-w-4xl mx-auto">

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow p-8">

        <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">
            Edit Pengurus
        </h2>

        <p class="text-slate-500 dark:text-slate-300 mb-6">
            Perbarui informasi data pengurus
        </p>

        <form action="{{ route('pengurus.update', $pengurus->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-6">

                {{-- Nama --}}
                <div>
                    <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama', $pengurus->nama) }}"
                        class="w-full px-4 py-3 border rounded-xl
                        bg-white dark:bg-slate-700
                        text-slate-800 dark:text-white
                        @error('nama') border-red-500 @enderror">

                    @error('nama')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- NIK --}}
                <div>
                    <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                        NIK
                    </label>

                    <input
                        type="text"
                        name="nik"
                        value="{{ old('nik', $pengurus->nik) }}"
                        class="w-full px-4 py-3 border rounded-xl
                        bg-white dark:bg-slate-700
                        text-slate-800 dark:text-white
                        @error('nik') border-red-500 @enderror">

                    @error('nik')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Email --}}
                <div>
                    <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $pengurus->email) }}"
                        class="w-full px-4 py-3 border rounded-xl
                        bg-white dark:bg-slate-700
                        text-slate-800 dark:text-white
                        @error('email') border-red-500 @enderror">

                    @error('email')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Password --}}
                <div>
                    <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Kosongkan jika tidak ingin mengganti password"
                        class="w-full px-4 py-3 border rounded-xl
                        bg-white dark:bg-slate-700
                        text-slate-800 dark:text-white
                        @error('password') border-red-500 @enderror">

                    @error('password')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Jabatan --}}
                <div>
                    <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                        Jabatan
                    </label>

                    <select
                        name="jabatan_id"
                        class="w-full px-4 py-3 border rounded-xl
                        bg-white dark:bg-slate-700
                        text-slate-800 dark:text-white
                        @error('jabatan_id') border-red-500 @enderror">

                        <option value="">
                            Pilih Jabatan
                        </option>

                        @foreach($jabatans as $jabatan)
                            <option 
                                value="{{ $jabatan->id }}"
                                {{ old('jabatan_id', $pengurus->jabatan_id) == $jabatan->id ? 'selected' : '' }}>
                                
                                {{ $jabatan->nama_jabatan }}

                            </option>
                        @endforeach

                    </select>

                    @error('jabatan_id')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Nomor HP --}}
                <div>
                    <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        name="nomor_hp"
                        value="{{ old('nomor_hp', $pengurus->nomor_hp) }}"
                        class="w-full px-4 py-3 border rounded-xl
                        bg-white dark:bg-slate-700
                        text-slate-800 dark:text-white
                        @error('nomor_hp') border-red-500 @enderror">

                    @error('nomor_hp')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>


                {{-- Status --}}
                <div>
                    <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full px-4 py-3 border rounded-xl
                        bg-white dark:bg-slate-700
                        text-slate-800 dark:text-white
                        @error('status') border-red-500 @enderror">

                        <option value="aktif"
                            {{ old('status', $pengurus->status) == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            {{ old('status', $pengurus->status) == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                    @error('status')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

            </div>


            {{-- Alamat --}}
            <div class="mt-6">

                <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    rows="4"
                    class="w-full px-4 py-3 border rounded-xl
                    bg-white dark:bg-slate-700
                    text-slate-800 dark:text-white
                    @error('alamat') border-red-500 @enderror">{{ old('alamat', $pengurus->alamat) }}</textarea>

                @error('alamat')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Tombol --}}
            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('pengurus.index') }}"
                   class="px-5 py-3 rounded-xl
                   bg-gray-200 hover:bg-gray-300
                   dark:bg-slate-700 dark:text-white dark:hover:bg-slate-600">

                    Kembali

                </a>


                <button
                    type="submit"
                    class="px-5 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white">

                    <i class="fas fa-floppy-disk mr-2"></i>
                    Update

                </button>

            </div>

        </form>

    </div>

</div>

@endsection