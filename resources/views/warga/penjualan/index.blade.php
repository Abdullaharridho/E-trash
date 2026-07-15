@extends('sidewarga')

@section('title','Penjualan Sampah')

@section('header','Penjualan Sampah')

@section('konten')

<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">

    <div>

        <h1 class="text-3xl font-bold text-slate-800">
            Penjualan Sampah
        </h1>

        <p class="text-slate-500 mt-2">
            Kelola pengajuan penjualan sampah Anda.
        </p>

    </div>

    <a
        href="{{ route('penjualan.tambah') }}"
        class="mt-4 md:mt-0 bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">

        <i class="fas fa-plus mr-2"></i>

        Ajukan Penjualan

    </a>

</div>




<div class="bg-white rounded-2xl shadow overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-100">

                <tr>

                    <th class="p-4 text-left">
                        No
                    </th>

                    <th class="p-4 text-left">
                        Tanggal
                    </th>

                    <th class="p-4 text-left">
                        Pengiriman
                    </th>

                    <th class="p-4 text-left">
                        Petugas
                    </th>

                    <th class="p-4 text-left">
                        Total Berat
                    </th>

                    <th class="p-4 text-left">
                        Total Harga
                    </th>

                    <th class="p-4 text-left">
                        Status Pengambilan
                    </th>

                    <th class="p-4 text-left">
                        Status Pencairan
                    </th>

                    <th class="p-4 text-left">
                        Metode Pencairan
                    </th>

                    <th class="p-4 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($penjualan as $item)

                <tr class="border-b hover:bg-slate-50">

                    <td class="p-4">

                        {{ $loop->iteration }}

                    </td>


                    <td class="p-4">

                        {{ $item->tanggal_jual->format('d-m-Y') }}

                    </td>


                    <td class="p-4">

                        <div>

                            <span class="capitalize font-semibold">

                                {{ $item->tipe_pengiriman }}

                            </span>

                            @if(
                            $item->tipe_pengiriman=='dijemput'
                            &&
                            $item->tempat_penjemputan
                            )

                            <p class="text-xs text-gray-500 mt-1">

                                {{ $item->tempat_penjemputan }}

                            </p>

                            @endif

                        </div>

                    </td>



                    <td class="p-4">

                        @if($item->tipe_pengiriman == 'diantar')

                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                            Sudah diantar sendiri
                        </span>

                        @elseif($item->petugas)

                        <div>

                            <p>
                                {{ $item->petugas->nama }}
                            </p>

                            @if($item->petugas->jabatan)

                            <p class="text-xs text-gray-500">
                                {{ $item->petugas->jabatan->nama_jabatan }}
                            </p>

                            @endif

                        </div>

                        @else

                        <span class="text-gray-400">
                            Belum diproses
                        </span>

                        @endif

                    </td>


                    <td class="p-4">

                        {{ number_format($item->total_berat,2) }}

                        Kg

                    </td>



                    <td class="p-4 font-semibold text-green-600">

                        Rp

                        {{ number_format(
$item->total_harga,
0,
',',
'.'
) }}

                    </td>



                    <td class="p-4">

                        @if($item->status_pengambilan=='pending')

                        <span
                            class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                            Menunggu

                        </span>

                        @else

                        <span
                            class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                            Selesai

                        </span>

                        @endif

                    </td>



                    <td class="p-4">

                        @switch($item->status_pencairan)

                        @case('pending')

                        <span
                            class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                            Pending

                        </span>

                        @break


                        @case('disetujui')

                        <span
                            class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                            Disetujui

                        </span>

                        @break


                        @case('ditolak')

                        <span
                            class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                            Ditolak

                        </span>

                        @break


                        @default

                        <span
                            class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                            Selesai

                        </span>

                        @endswitch

                    </td>



                    <td class="p-4">

                        @if($item->metode_pencairan)

                        <span class="capitalize">

                            {{ $item->metode_pencairan }}

                        </span>

                        @elseif($item->tipe_pengiriman=='diantar')

                        <span class="text-yellow-600">

                            Menunggu dipilih

                        </span>

                        @else

                        <span class="text-gray-500">

                            Dipilih petugas

                        </span>

                        @endif

                    </td>



                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            @if(
                            $item->status_pengambilan=='pending'
                            )

                            <a
                                href="{{ route('penjualan.edit',$item->id) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">

                                <i class="fas fa-edit"></i>

                            </a>

                            @else

                            <button
                                disabled
                                class="bg-gray-300 text-white px-3 py-2 rounded-lg cursor-not-allowed">

                                <i class="fas fa-lock"></i>

                            </button>

                            @endif

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="10"
                        class="text-center p-10 text-gray-500">

                        Belum ada pengajuan penjualan.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection