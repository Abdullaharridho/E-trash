@extends('sidepetugas')

@section('title','Proses Transaksi')

@section('header','Proses Transaksi')

@section('konten')

<div class="max-w-6xl mx-auto">

    <div class="bg-white rounded-3xl shadow-lg p-8">

        <div class="flex items-center justify-between mb-8">

            <div>

                <h1 class="text-3xl font-bold text-slate-800">

                    Proses Transaksi Penjualan

                </h1>

                <p class="text-slate-500 mt-2">

                    Input jenis sampah, berat, dan metode pencairan.

                </p>

            </div>

            <a
                href="{{ route('transaksi.detail',$penjualan->id) }}"
                class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl">

                <i class="fas fa-arrow-left mr-2"></i>

                Kembali

            </a>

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


        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            <div class="bg-slate-50 rounded-2xl p-5">

                <label class="text-sm text-gray-500">

                    Nama Warga

                </label>

                <div class="font-semibold text-lg mt-1">

                    {{ $penjualan->warga->nama }}

                </div>

            </div>

            <div class="bg-slate-50 rounded-2xl p-5">

                <label class="text-sm text-gray-500">

                    Nomor HP

                </label>

                <div class="font-semibold text-lg mt-1">

                    {{ $penjualan->warga->nomor_hp ?? '-' }}

                </div>

            </div>

            <div class="bg-slate-50 rounded-2xl p-5">

                <label class="text-sm text-gray-500">

                    Tanggal Penjualan

                </label>

                <div class="font-semibold text-lg mt-1">

                    {{ $penjualan->tanggal_jual->format('d-m-Y') }}

                </div>

            </div>

            <div class="bg-slate-50 rounded-2xl p-5">

                <label class="text-sm text-gray-500">

                    Metode Pengiriman

                </label>

                <div class="font-semibold text-lg capitalize mt-1">

                    {{ $penjualan->tipe_pengiriman }}

                </div>

            </div>

            <div class="md:col-span-2 bg-slate-50 rounded-2xl p-5">

                <label class="text-sm text-gray-500">

                    Alamat Penjemputan

                </label>

                <div class="font-semibold mt-1">

                    {{ $penjualan->tempat_penjemputan ?? '-' }}

                </div>

            </div>

        </div>


        <form
            action="{{ route('transaksi.simpanProses',$penjualan->id) }}"
            method="POST"

            x-data="{

                items:[
                    {
                        sampah_id:'',
                        berat:''
                    }
                ]

            }">

            @csrf
            @method('PUT')


            <div class="mb-8">

                <label class="font-semibold block mb-3">

                    Metode Pencairan

                </label>

                <select
                    name="metode_pencairan"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="">

                        Pilih Metode

                    </option>

                    <option value="cash">

                        Cash

                    </option>

                    <option value="saldo">

                        Saldo

                    </option>

                    <option value="hibah">

                        Hibah

                    </option>

                </select>

            </div>


            <hr class="mb-8">
            {{-- DETAIL SAMPAH --}}

            <template
                x-for="(item,index) in items"
                :key="index">

                <div class="border rounded-2xl p-5 mb-5 bg-slate-50">

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>

                            <label class="font-medium block mb-2">
                                Jenis Sampah
                            </label>

                            <select
                                :name="'sampah_id[]'"
                                x-model="item.sampah_id"
                                class="w-full border rounded-xl px-4 py-3">

                                <option value="">
                                    Pilih Sampah
                                </option>

                                @foreach($sampah as $row)

                                <option value="{{ $row->id }}">
                                    {{ $row->nama_sampah }}
                                    —
                                    Rp {{ number_format($row->harga_per_kg,0,',','.') }}/Kg
                                </option>

                                @endforeach

                            </select>

                        </div>

                        <div>

                            <label class="font-medium block mb-2">
                                Berat (Kg)
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0.1"
                                :name="'berat[]'"
                                x-model="item.berat"
                                class="w-full border rounded-xl px-4 py-3">

                        </div>

                    </div>

                    <div class="mt-4 text-right">

                        <button
                            type="button"
                            x-show="items.length>1"
                            @click="items.splice(index,1)"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl">

                            <i class="fas fa-trash mr-2"></i>

                            Hapus Jenis Sampah

                        </button>

                    </div>

                </div>

            </template>

            <button
                type="button"
                @click="items.push({
sampah_id:'',
berat:''
})"
                class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-3 rounded-xl">

                <i class="fas fa-plus mr-2"></i>

                Tambah Jenis Sampah

            </button>

            <hr class="my-8">
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 mb-8">

                <h3 class="font-semibold text-blue-800 mb-3">

                    Informasi

                </h3>

                <ul class="list-disc list-inside text-blue-700 space-y-2">

                    <li>
                        Petugas menginput jenis sampah dan berat hasil penimbangan.
                    </li>

                    <li>
                        Sistem akan menghitung total berat dan total harga secara otomatis.
                    </li>

                    <li>
                        Status pengambilan akan berubah menjadi <b>Selesai</b>.
                    </li>

                    <li>
                        Status pencairan akan menjadi <b>Pending</b> dan menunggu verifikasi pengurus.
                    </li>

                </ul>

            </div>

            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('transaksi.detail',$penjualan->id) }}"
                    class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl">

                    Kembali

                </a>

                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                    <i class="fas fa-check-circle mr-2"></i>

                    Simpan Transaksi

                </button>

            </div>

        </form>

    </div>

</div>

@endsection