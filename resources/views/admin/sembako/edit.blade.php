@extends('sideadmin')

@section('title','Edit Sembako')
@section('header','Edit Sembako')

@section('konten')

<div class="max-w-2xl bg-white rounded-2xl shadow p-8">

    <div class="mb-6">

        <h2 class="text-2xl font-bold text-slate-800">
            Edit Master Sembako
        </h2>

        <p class="text-slate-500 mt-1">
            Perbarui informasi master sembako.
        </p>

    </div>

    <form action="{{ route('sembako.update',$data->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Nama Barang --}}
        <div class="mb-5">

            <label class="block mb-2 font-medium text-slate-700">
                Nama Barang
            </label>

            <input
                type="text"
                name="nama"
                value="{{ old('nama',$data->nama) }}"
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
                value="{{ old('harga',$data->harga) }}"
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

                <option value="KG"
                    {{ old('volume',$data->volume) == 'KG' ? 'selected' : '' }}>
                    Kilogram (KG)
                </option>

                <option value="L"
                    {{ old('volume',$data->volume) == 'L' ? 'selected' : '' }}>
                    Liter (L)
                </option>

            </select>

            @error('volume')
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        {{-- Gambar Saat Ini --}}
        <div class="mb-5">

            <label class="block mb-2 font-medium text-slate-700">
                Gambar Saat Ini
            </label>

            @if($data->gambar)

                <img
                    src="{{ asset('storage/'.$data->gambar) }}"
                    class="w-28 h-28 object-cover rounded-xl border shadow mb-4">

            @else

                <div class="w-28 h-28 rounded-xl border flex items-center justify-center text-slate-400 mb-4">

                    <i class="fas fa-image text-3xl"></i>

                </div>

            @endif

            <input
                type="file"
                name="gambar"
                accept="image/*"
                class="w-full border rounded-xl px-4 py-3 @error('gambar') border-red-500 @enderror">

            <small class="text-slate-500">
                Kosongkan jika tidak ingin mengganti gambar.
            </small>

            @error('gambar')
                <br>
                <small class="text-red-500">{{ $message }}</small>
            @enderror

        </div>

        {{-- Dibuat Oleh --}}
        <div class="mb-6">

            <label class="block mb-2 font-medium text-slate-700">
                Dibuat Oleh
            </label>

            <input
                type="text"
                value="{{ $data->pengurus->nama ?? '-' }}"
                class="w-full border rounded-xl px-4 py-3 bg-slate-100"
                readonly>

        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-3">

            <a href="{{ route('sembako.index') }}"
               class="px-5 py-3 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700">

                Batal

            </a>

            <button
                class="px-6 py-3 rounded-xl bg-yellow-500 hover:bg-yellow-600 text-white font-medium">

                <i class="fas fa-save mr-2"></i>
                Update

            </button>

        </div>

    </form>

</div>

@endsection