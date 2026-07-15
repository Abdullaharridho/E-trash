@extends('sidepetugas')

@section('title','Detail Transaksi')
@section('header','Detail Transaksi')

@section('konten')

<div class="space-y-6">

    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex justify-between items-center">

            <div>

                <h1 class="text-2xl font-bold text-slate-800">
                    Detail Penjualan Sampah
                </h1>

                <p class="text-slate-500 mt-1">
                    Informasi lengkap transaksi warga.
                </p>

            </div>

            <a
                href="{{ route('transaksi.index') }}"
                class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">

                <i class="fas fa-arrow-left mr-2"></i>
                Kembali

            </a>

        </div>

    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-lg font-bold mb-6">
            Informasi Transaksi
        </h2>

        <div class="grid md:grid-cols-3 gap-5">

            <div>

                <p class="text-sm text-gray-500">
                    Nama Warga
                </p>

                <p class="font-semibold">
                    {{ $penjualan->warga->nama }}
                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Tanggal Penjualan
                </p>

                <p class="font-semibold">
                    {{ $penjualan->tanggal_jual->format('d-m-Y') }}
                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Petugas
                </p>

                <p class="font-semibold">

                    {{ $penjualan->petugas->nama ?? '-' }}

                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Pengiriman
                </p>

                <p class="font-semibold capitalize">

                    {{ $penjualan->tipe_pengiriman }}

                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Lokasi
                </p>

                <p class="font-semibold">

                    {{ $penjualan->tempat_penjemputan ?? '-' }}

                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Total Berat
                </p>

                <p class="font-semibold">

                    {{ number_format($penjualan->total_berat,2) }} Kg

                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Total Harga
                </p>

                <p class="font-semibold text-green-600">

                    Rp {{ number_format($penjualan->total_harga,0,',','.') }}

                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Metode Pencairan
                </p>

                <p class="font-semibold capitalize">

                    @if($penjualan->metode_pencairan)

                    {{ $penjualan->metode_pencairan }}

                    @elseif(
                    $penjualan->tipe_pengiriman=='dijemput'
                    &&
                    $penjualan->status_pengambilan=='pending'
                    )

                    Menunggu dipilih petugas

                    @else

                    *

                    @endif

                </p>

            </div>

        </div>

    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-lg font-bold mb-5">

            Status

        </h2>

        <div class="grid md:grid-cols-2 gap-5">

            <div>

                <p class="text-sm text-gray-500 mb-2">

                    Status Pengambilan

                </p>

                @if($penjualan->status_pengambilan=='pending')

                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                    Menunggu

                </span>

                @else

                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                    Selesai

                </span>

                @endif

            </div>

            <div>

                <p class="text-sm text-gray-500 mb-2">

                    Status Pencairan

                </p>

                @if($penjualan->status_pencairan=='pending')

                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                    Menunggu Verifikasi Pengurus

                </span>

                @elseif($penjualan->status_pencairan=='disetujui')

                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">

                    Disetujui

                </span>

                @elseif($penjualan->status_pencairan=='ditolak')

                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

                    Ditolak

                </span>

                @elseif($penjualan->status_pencairan=='selesai')

                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                    Selesai

                </span>

                @endif

            </div>

        </div>

    </div>

    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-lg font-bold">

                Detail Sampah

            </h2>

        </div>

        <table class="w-full">

            <thead class="bg-slate-100">

                <tr>

                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Nama Sampah</th>
                    <th class="p-4 text-left">Berat</th>
                    <th class="p-4 text-left">Harga/Kg</th>
                    <th class="p-4 text-left">Subtotal</th>

                </tr>

            </thead>

            <tbody>

                @foreach($penjualan->detail as $detail)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-4">
                        {{ $detail->sampah->nama_sampah }}
                    </td>

                    <td class="p-4">
                        {{ number_format($detail->berat,2) }} Kg
                    </td>

                    <td class="p-4">
                        Rp {{ number_format($detail->harga_per_kg,0,',','.') }}
                    </td>

                    <td class="p-4 font-semibold">
                        Rp {{ number_format($detail->subtotal,0,',','.') }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex justify-between items-center">

            <div>

                <h3 class="text-lg font-bold">

                    Total Transaksi

                </h3>

                <p class="text-gray-500">

                    Nilai hasil penjualan.

                </p>

            </div>

            <h2 class="text-3xl font-bold text-green-600">

                Rp {{ number_format($penjualan->total_harga,0,',','.') }}

            </h2>

        </div>

    </div>

    @if(
    $penjualan->tipe_pengiriman=='dijemput'
    &&
    $penjualan->status_pengambilan=='pending'
    )

    <div class="flex justify-end">

        <a
            href="{{ route('transaksi.proses',$penjualan->id) }}"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

            <i class="fas fa-check-circle mr-2"></i>

            Proses Pengambilan

        </a>

    </div>

    @endif

</div>

@endsection