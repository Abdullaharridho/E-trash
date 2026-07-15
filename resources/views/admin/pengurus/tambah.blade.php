@extends('sideadmin')

@section('title','Tambah Pengurus')
@section('header','Tambah Pengurus')

@section('konten')

<div class="max-w-4xl mx-auto">

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow p-8">

        <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">
            Tambah Pengurus
        </h2>

        <p class="text-slate-500 dark:text-slate-300 mb-6">
            Tambahkan akun pengurus baru ke sistem E-Trash
        </p>

        <form action="{{ route('pengurus.simpan') }}" method="POST">

            @csrf

            <div class="grid md:grid-cols-2 gap-6">

                {{-- Nama --}}
                <div>
                    <label class="block mb-2 font-medium text-slate-700 dark:text-slate-200">
                        Nama Lengkap
                    </label>

                    <input 
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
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
                        value="{{ old('nik') }}"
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
                        value="{{ old('email') }}"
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
                        Password
                    </label>

                    <input 
                        type="password"
                        name="password"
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
                                {{ old('jabatan_id') == $jabatan->id ? 'selected' : '' }}>
                                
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
                        value="{{ old('nomor_hp') }}"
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
                    @error('alamat') border-red-500 @enderror">{{ old('alamat') }}</textarea>

                @error('alamat')
                    <p class="text-red-500 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- Button --}}
            <div class="flex justify-end gap-3 mt-8">

                <a href="{{ route('pengurus.index') }}"
                   class="px-5 py-3 rounded-xl
                   bg-gray-200 hover:bg-gray-300
                   dark:bg-slate-700 dark:text-white dark:hover:bg-slate-600">

                    Kembali

                </a>


                <button 
                    type="submit"
                    class="px-5 py-3 rounded-xl text-white
                    bg-green-600 hover:bg-green-700">

                    <i class="fas fa-save mr-2"></i>
                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection