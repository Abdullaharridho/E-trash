@extends('sideadmin')

@section('title','Tambah Petugas')
@section('header','Tambah Petugas')

@section('konten')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl shadow">

        <div class="p-6 border-b">

            <h1 class="text-2xl font-bold">Tambah Petugas</h1>
            <p class="text-gray-500">Tambahkan akun petugas baru</p>

        </div>

        <form action="{{ route('petugas.simpan') }}" method="POST" class="p-6">
            @csrf

            <div class="grid md:grid-cols-2 gap-5">

                <!-- NAMA -->
                <div>
                    <label>Nama</label>
                    <input type="text" name="nama" value="{{ old('nama') }}"
                        class="w-full mt-2 border rounded-xl p-3 @error('nama') border-red-500 @enderror">

                    @error('nama')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NIK -->
                <div>
                    <label>NIK</label>
                    <input type="text" name="nik" value="{{ old('nik') }}"
                        class="w-full mt-2 border rounded-xl p-3 @error('nik') border-red-500 @enderror">

                    @error('nik')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full mt-2 border rounded-xl p-3 @error('email') border-red-500 @enderror">

                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <label>Password</label>
                    <input type="password" name="password"
                        class="w-full mt-2 border rounded-xl p-3 @error('password') border-red-500 @enderror">

                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- NOMOR HP -->
                <div>
                    <label>Nomor HP</label>
                    <input type="text" name="nomor_hp" value="{{ old('nomor_hp') }}"
                        class="w-full mt-2 border rounded-xl p-3 @error('nomor_hp') border-red-500 @enderror">

                    @error('nomor_hp')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- JABATAN -->
                <div>
                    <label>Jabatan</label>

                    <select name="jabatan_id"
                        class="w-full mt-2 border rounded-xl p-3 @error('jabatan_id') border-red-500 @enderror">

                        <option value="">Pilih Jabatan</option>

                        @foreach($jabatans as $j)
                            <option value="{{ $j->id }}"
                                {{ old('jabatan_id') == $j->id ? 'selected' : '' }}>
                                {{ $j->nama_jabatan }}
                            </option>
                        @endforeach

                    </select>

                    @error('jabatan_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- ALAMAT -->
            <div class="mt-5">
                <label>Alamat</label>

                <textarea name="alamat"
                    class="w-full mt-2 border rounded-xl p-3 @error('alamat') border-red-500 @enderror">{{ old('alamat') }}</textarea>

                @error('alamat')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 mt-6">

                <a href="{{ route('petugas.index') }}"
                   class="px-5 py-3 bg-gray-200 rounded-xl">
                    Kembali
                </a>

                <button type="submit"
                        class="bg-green-600 text-white px-6 py-3 rounded-xl">
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection