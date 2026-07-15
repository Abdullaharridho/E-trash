@extends('sideadmin')

@section('title','Detail Pencairan')
@section('header','Detail Pencairan')

@section('konten')

<div class="max-w-6xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="bg-white rounded-3xl shadow p-6">

        <div class="flex justify-between items-center">

            <div>

                <h1 class="text-3xl font-bold text-slate-800">

                    Detail Pencairan

                </h1>

                <p class="text-slate-500 mt-2">

                    Informasi lengkap transaksi penjualan sampah.

                </p>

            </div>

            <a
                href="{{ route('pencairan.index') }}"
                class="bg-gray-200 hover:bg-gray-300 px-5 py-3 rounded-xl">

                <i class="fas fa-arrow-left mr-2"></i>

                Kembali

            </a>

        </div>

    </div>



    {{-- INFO --}}
    <div class="bg-white rounded-3xl shadow p-6">

        <h2 class="text-lg font-bold mb-6">

            Informasi Transaksi

        </h2>

        <div class="grid md:grid-cols-3 gap-6">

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

                    Tanggal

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

                    Tipe Pengiriman

                </p>

                <p class="font-semibold capitalize">

                    {{ $penjualan->tipe_pengiriman }}

                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">

                    Tempat Penjemputan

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

                    {{ number_format($penjualan->total_berat,2) }}

                    Kg

                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">

                    Total Harga

                </p>

                <p class="font-bold text-green-600">

                    Rp
                    {{ number_format(
                        $penjualan->total_harga,
                        0,
                        ',',
                        '.'
                    ) }}

                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">

                    Metode Pencairan

                </p>

                <p class="font-semibold capitalize">

                    {{ $penjualan->metode_pencairan ?? 'Belum dipilih' }}

                </p>

            </div>


            <div>

                <p class="text-sm text-gray-500">

                    Status

                </p>

                @if($penjualan->status_pencairan=='pending')

                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                    Pending

                </span>

                @elseif($penjualan->status_pencairan=='ditolak')

                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

                    Ditolak

                </span>

                @else

                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                    Selesai

                </span>

                @endif

            </div>

        </div>

    </div>



    {{-- DETAIL SAMPAH --}}
    <div class="bg-white rounded-3xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="font-bold">

                Detail Sampah

            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4 text-left">

                            No

                        </th>

                        <th class="p-4 text-left">

                            Sampah

                        </th>

                        <th class="p-4 text-left">

                            Berat

                        </th>

                        <th class="p-4 text-left">

                            Harga / Kg

                        </th>

                        <th class="p-4 text-left">

                            Subtotal

                        </th>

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

                        {{ number_format(
                            $detail->berat,
                            2
                        ) }}

                        Kg

                    </td>

                    <td class="p-4">

                        Rp
                        {{ number_format(
                            $detail->harga_per_kg,
                            0,
                            ',',
                            '.'
                        ) }}

                    </td>

                    <td class="p-4 font-semibold">

                        Rp
                        {{ number_format(
                            $detail->subtotal,
                            0,
                            ',',
                            '.'
                        ) }}

                    </td>

                </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>



    {{-- AKSI --}}
    @if($penjualan->status_pencairan=='pending')

    <div class="flex justify-end gap-3">

        <a
            href="{{ route('pencairan.edit',$penjualan->id) }}"
            class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded-xl">

            <i class="fas fa-edit mr-2"></i>

            Edit

        </a>


        <form
            action="{{ route('pencairan.tolak',$penjualan->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <button
                onclick="return confirm('Tolak pencairan?')"
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-xl">

                Tolak

            </button>

        </form>


        <form
            action="{{ route('pencairan.setujui',$penjualan->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            <button
                onclick="return confirm('Setujui pencairan?')"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

                Setujui

            </button>

        </form>

    </div>

    @endif

</div>

@endsection