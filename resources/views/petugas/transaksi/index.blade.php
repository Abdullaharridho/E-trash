@extends('sidepetugas')

@section('title','Transaksi Sampah')

@section('header','Transaksi Sampah')

@section('konten')

<div class="mb-6">

    <h1 class="text-3xl font-bold text-slate-800">
        Transaksi Sampah
    </h1>

    <p class="text-slate-500 mt-2">
        Kelola seluruh pengajuan penjualan sampah dari warga.
    </p>

</div>



<div class="bg-white rounded-3xl shadow overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-100">

                <tr>

                    <th class="p-4 text-left">No</th>

                    <th class="p-4 text-left">Warga</th>

                    <th class="p-4 text-left">Tanggal</th>

                    <th class="p-4 text-left">Pengiriman</th>

                    <th class="p-4 text-left">Alamat</th>

                    <th class="p-4 text-left">Berat</th>

                    <th class="p-4 text-left">Total</th>

                    <th class="p-4 text-left">Pengambilan</th>

                    <th class="p-4 text-left">Pencairan</th>

                    <th class="p-4 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @forelse($penjualan as $item)

                <tr class="border-b hover:bg-slate-50">

                    <td class="p-4">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-4">

                        <div class="font-semibold">
                            {{ $item->warga->nama }}
                        </div>

                        <div class="text-sm text-gray-500">
                            {{ $item->warga->nomor_hp ?? '-' }}
                        </div>

                    </td>

                    <td class="p-4">
                        {{ $item->tanggal_jual->format('d-m-Y') }}
                    </td>

                    <td class="p-4">
                        <span class="capitalize">
                            {{ $item->tipe_pengiriman }}
                        </span>
                    </td>

                    <td class="p-4">
                        {{ $item->tempat_penjemputan ?? '-' }}
                    </td>

                    <td class="p-4">
                        {{ number_format($item->total_berat,2) }} Kg
                    </td>

                    <td class="p-4 font-bold text-green-600">
                        Rp {{ number_format($item->total_harga,0,',','.') }}
                    </td>

                    <td class="p-4">

                        @if($item->status_pengambilan=='pending')

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                                Menunggu
                            </span>

                        @else

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                Selesai
                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        @if($item->metode_pencairan)

                            <div class="capitalize font-medium">
                                {{ $item->metode_pencairan }}
                            </div>

                        @else

                            -

                        @endif

                        @if($item->status_pencairan)

                            <span
                                class="text-xs px-2 py-1 rounded-full
                                {{ $item->status_pencairan=='pending'
                                    ? 'bg-yellow-100 text-yellow-700'
                                    : 'bg-blue-100 text-blue-700' }}">

                                {{ ucfirst($item->status_pencairan) }}

                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a
                                href="{{ route('transaksi.detail',$item->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg">

                                <i class="fas fa-eye"></i>

                            </a>

                            @if($item->status_pengambilan=='pending')

                                <a
                                    href="{{ route('transaksi.proses',$item->id) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">

                                    <i class="fas fa-check"></i>

                                </a>

                            @endif

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="10" class="text-center p-10 text-gray-500">

                        Belum ada pengajuan penjualan.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection