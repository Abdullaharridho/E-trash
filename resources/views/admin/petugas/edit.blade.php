@extends('sideadmin')

@section('title','Edit Petugas')
@section('header','Edit Petugas')

@section('konten')

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl shadow">

        <div class="p-6 border-b">

            <h1 class="text-2xl font-bold">Edit Petugas</h1>
            <p class="text-gray-500">Perbarui data petugas</p>

        </div>

        <form action="{{ route('petugas.update',$petugas->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-5">

                <!-- Nama -->
                <div>
                    <label class="font-medium text-slate-700">Nama Lengkap</label>
                    <input type="text" name="nama"
                        value="{{ old('nama',$petugas->nama) }}"
                        class="w-full mt-2 p-3 border rounded-xl">
                </div>

                <!-- NIK -->
                <div>
                    <label class="font-medium text-slate-700">NIK</label>
                    <input type="text" name="nik"
                        value="{{ old('nik',$petugas->nik) }}"
                        class="w-full mt-2 p-3 border rounded-xl">
                </div>

                <!-- Email -->
                <div>
                    <label class="font-medium text-slate-700">Email</label>
                    <input type="email" name="email"
                        value="{{ old('email',$petugas->email) }}"
                        class="w-full mt-2 p-3 border rounded-xl">
                </div>

                <!-- Password -->
                <div>
                    <label class="font-medium text-slate-700">Password Baru</label>
                    <input type="password" name="password"
                        class="w-full mt-2 p-3 border rounded-xl">

                    <p class="text-xs text-gray-400 mt-1">
                        Kosongkan jika tidak ingin mengganti password
                    </p>
                </div>

                <!-- Nomor HP -->
                <div>
                    <label class="font-medium text-slate-700">Nomor HP</label>
                    <input type="text" name="nomor_hp"
                        value="{{ old('nomor_hp',$petugas->nomor_hp) }}"
                        class="w-full mt-2 p-3 border rounded-xl">
                </div>

                <!-- Jabatan -->
                <div>
                    <label class="font-medium text-slate-700">Jabatan</label>

                    <select name="jabatan_id"
                        class="w-full mt-2 p-3 border rounded-xl">

                        <option value="">-- Pilih Jabatan --</option>

                        @foreach($jabatans as $j)
                            <option value="{{ $j->id }}"
                                {{ old('jabatan_id',$petugas->jabatan_id) == $j->id ? 'selected' : '' }}>
                                {{ $j->nama_jabatan }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="font-medium text-slate-700">Status</label>

                    <select name="status"
                        class="w-full mt-2 p-3 border rounded-xl">

                        <option value="aktif"
                            {{ old('status',$petugas->status) == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="nonaktif"
                            {{ old('status',$petugas->status) == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                </div>

            </div>

            <!-- ALAMAT -->
            <div class="mt-5">
                <label class="font-medium text-slate-700">Alamat</label>

                <textarea name="alamat"
                    class="w-full mt-2 p-3 border rounded-xl"
                    rows="3">{{ old('alamat',$petugas->alamat) }}</textarea>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 mt-6">

                <a href="{{ route('petugas.index') }}"
                   class="bg-gray-200 px-5 py-3 rounded-xl hover:bg-gray-300">
                    Kembali
                </a>

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>

@endsection