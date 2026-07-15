@extends('sideadmin')

@section('title','Tambah Sembako')
@section('header','Tambah Sembako')

@section('konten')

<div class="max-w-2xl bg-white rounded-2xl shadow p-8">

    <div class="mb-6">

        <h2 class="text-2xl font-bold text-slate-800">
            Tambah Master Sembako
        </h2>

        <p class="text-slate-500 mt-1">
            Tambahkan data master sembako yang nantinya dapat ditambahkan stoknya.
        </p>

    </div>

    <form action="{{ route('sembako.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        {{-- Nama Barang --}}
        <div class="mb-5">

            <label class="block mb-2 font-medium text-slate-700">
                Nama Barang
            </label>

            <input
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Contoh : Beras Premium"
                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none @error('nama') border-red-500 @enderror">

            @error('nama')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        {{-- Harga --}}
        <div class="mb-5">

            <label class="block mb-2 font-medium text-slate-700">
                Harga Penukaran
            </label>

            <input
                type="number"
                name="harga"
                value="{{ old('harga') }}"
                placeholder="Contoh : 15000"
                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none @error('harga') border-red-500 @enderror">

            @error('harga')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        {{-- Volume --}}
        <div class="mb-5">

            <label class="block mb-2 font-medium text-slate-700">
                Satuan Volume
            </label>

            <select
                name="volume"
                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:outline-none @error('volume') border-red-500 @enderror">

                <option value="">-- Pilih Volume --</option>

                <option value="KG" {{ old('volume') == 'KG' ? 'selected' : '' }}>
                    Kilogram (KG)
                </option>

                <option value="L" {{ old('volume') == 'L' ? 'selected' : '' }}>
                    Liter (L)
                </option>

            </select>

            @error('volume')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        {{-- Gambar --}}
        <div class="mb-6">

            <label class="block mb-2 font-medium text-slate-700">
                Gambar Barang
            </label>

            <input
                type="file"
                name="gambar"
                accept="image/*"
                class="w-full border rounded-xl px-4 py-3 @error('gambar') border-red-500 @enderror">

            <small class="text-slate-500">
                Maksimal ukuran gambar 2 MB.
            </small>

            @error('gambar')
                <br>
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-3">

            <a href="{{ route('sembako.index') }}"
               class="px-5 py-3 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700">

                Batal

            </a>

            <button
                class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-medium">

                <i class="fas fa-save mr-2"></i>
                Simpan

            </button>

        </div>

    </form>

</div>

@endsection