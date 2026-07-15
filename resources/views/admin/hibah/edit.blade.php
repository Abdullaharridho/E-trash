@extends('sideadmin')

@section('title','Edit Transaksi Hibah')
@section('header','Edit Transaksi Hibah')

@section('konten')

<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-3xl shadow">

        <div class="p-6 border-b">

            <h1 class="text-2xl font-bold text-slate-800">
                Edit Transaksi Hibah
            </h1>

            <p class="text-slate-500 mt-2">
                Perbarui data pemasukan / pengeluaran hibah.
            </p>

        </div>

        <form action="{{ route('hibah.update',$hibah->id) }}"
              method="POST"
              class="p-6 space-y-5">

            @csrf
            @method('PUT')

            {{-- Nama Warga --}}
            <div>

                <label class="block mb-2 font-medium">
                    Nama Warga
                </label>

                <input type="text"
                       value="{{ $hibah->warga->nama ?? '-' }}"
                       readonly
                       class="w-full border rounded-xl px-4 py-3 bg-slate-100">

            </div>

            {{-- Jenis Transaksi (BARU) --}}
            <div>

                <label class="block mb-2 font-medium">
                    Jenis Transaksi
                </label>

                <select name="jenis"
                        class="w-full border rounded-xl px-4 py-3">

                    <option value="masuk"
                        {{ $hibah->jenis == 'masuk' ? 'selected' : '' }}>
                        Pemasukan (Donasi)
                    </option>

                    <option value="keluar"
                        {{ $hibah->jenis == 'keluar' ? 'selected' : '' }}>
                        Pengeluaran (Gaji / Operasional)
                    </option>

                </select>

            </div>

            {{-- Nominal --}}
            <div>

                <label class="block mb-2 font-medium">
                    Nominal
                </label>

                <input type="number"
                       name="nominal"
                       value="{{ old('nominal',$hibah->nominal) }}"
                       class="w-full border rounded-xl px-4 py-3">

                @error('nominal')
                    <small class="text-red-500">{{ $message }}</small>
                @enderror

            </div>

            {{-- Status --}}
            <div>

                <label class="block mb-2 font-medium">
                    Status
                </label>

                <select name="status"
                        class="w-full border rounded-xl px-4 py-3">

                    <option value="pending"
                        {{ $hibah->status == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="diterima"
                        {{ $hibah->status == 'diterima' ? 'selected' : '' }}>
                        Diterima
                    </option>

                </select>

            </div>

            {{-- Keterangan --}}
            <div>

                <label class="block mb-2 font-medium">
                    Keterangan
                </label>

                <textarea name="keterangan"
                          rows="4"
                          class="w-full border rounded-xl px-4 py-3">{{ old('keterangan',$hibah->keterangan) }}</textarea>

            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-4">

                <a href="{{ route('hibah.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">
                    Kembali
                </a>

                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-save mr-2"></i>
                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection