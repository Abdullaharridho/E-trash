@extends('sidewarga')

@section('title','Ajukan Penjualan')

@section('header','Ajukan Penjualan')

@section('konten')

<div class="max-w-4xl mx-auto">

    <div class="bg-white rounded-3xl shadow-lg p-8">

        <div class="mb-8">

            <h1 class="text-3xl font-bold text-slate-800">
                Ajukan Penjualan Sampah
            </h1>

            <p class="text-slate-500 mt-2">
                Isi data pengajuan. Jenis sampah dan berat akan diinput oleh petugas saat proses penimbangan.
            </p>

        </div>

        @if($errors->any())

            <div class="mb-6 bg-red-100 border border-red-300 text-red-700 rounded-xl p-4">

                <ul class="list-disc list-inside">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form
            action="{{ route('penjualan.simpan') }}"
            method="POST"

            x-data="{
                tipe_pengiriman:'{{ old('tipe_pengiriman','dijemput') }}'
            }">

            @csrf

            {{-- TANGGAL --}}
            <div class="mb-6">

                <label class="font-semibold block mb-2">
                    Tanggal Penjualan
                </label>

                <input
                    type="date"
                    name="tanggal_jual"
                    readonly
                    value="{{ date('Y-m-d') }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            {{-- METODE PENGIRIMAN --}}
            <div class="mb-6">

                <label class="font-semibold block mb-3">
                    Metode Pengiriman
                </label>

                <div class="grid md:grid-cols-2 gap-4">

                    <label class="border rounded-xl p-5 cursor-pointer">

                        <input
                            type="radio"
                            name="tipe_pengiriman"
                            value="dijemput"
                            x-model="tipe_pengiriman">

                        <span class="ml-2 font-medium">
                            Dijemput Petugas
                        </span>

                        <p class="text-sm text-gray-500 mt-2">
                            Petugas akan datang ke lokasi dan menentukan jenis sampah serta metode pencairan.
                        </p>

                    </label>

                    <label class="border rounded-xl p-5 cursor-pointer">

                        <input
                            type="radio"
                            name="tipe_pengiriman"
                            value="diantar"
                            x-model="tipe_pengiriman">

                        <span class="ml-2 font-medium">
                            Diantar Sendiri
                        </span>

                        <p class="text-sm text-gray-500 mt-2">
                            Anda mengantar sampah ke bank sampah dan memilih metode pencairan.
                        </p>

                    </label>

                </div>

            </div>

            {{-- ALAMAT PENJEMPUTAN --}}
            <div
                class="mb-6"
                x-show="tipe_pengiriman=='dijemput'">

                <label class="font-semibold block mb-2">
                    Alamat Penjemputan
                </label>

                <textarea
                    name="tempat_penjemputan"
                    rows="3"
                    class="w-full border rounded-xl px-4 py-3"
                    placeholder="Masukkan alamat lengkap">{{ old('tempat_penjemputan') }}</textarea>

            </div>

            {{-- METODE PENCAIRAN --}}
            <div
                class="mb-8"
                x-show="tipe_pengiriman=='diantar'">

                <label class="font-semibold block mb-2">
                    Metode Pencairan
                </label>

                <select
                    name="metode_pencairan"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="">Pilih Metode</option>

                    <option value="cash">Cash</option>

                    <option value="saldo">Saldo</option>

                    <option value="hibah">Hibah</option>

                </select>

            </div>

            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('penjualan.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl">

                    Kembali

                </a>

                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-paper-plane mr-2"></i>

                    Ajukan Penjualan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection