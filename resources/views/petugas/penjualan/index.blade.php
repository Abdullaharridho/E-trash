@extends('sidepetugas')

@section('title', 'Penjualan Sampah')
@section('header', 'Penjualan Sampah')

@section('konten')

<div class="bg-white rounded-2xl shadow p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">
            Riwayat Pengajuan Penjualan
        </h1>

        <a href="{{ route('petugas.penjualan.tambah') }}"
            class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
            + Ajukan Penjualan
        </a>

    </div>


    


    <div class="overflow-x-auto">

        <table class="w-full border border-gray-300">

            <thead class="bg-gray-100">

                <tr>
                    <th class="p-3 border">
                        Tanggal
                    </th>

                    <th class="p-3 border">
                        Detail Sampah
                    </th>

                    <th class="p-3 border">
                        Berat
                    </th>

                    <th class="p-3 border">
                        Total Harga
                    </th>

                    <th class="p-3 border">
                        Metode Pencairan
                    </th>

                    <th class="p-3 border">
                        Status Pencairan
                    </th>

                    <th class="p-3 border">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($penjualan as $item)

                    <tr>

                        <td class="p-3 border text-center">
                            {{ $item->tanggal_jual->format('d-m-Y') }}
                        </td>


                        <td class="p-3 border">

                            <ul class="list-disc ml-4">

                                @foreach($item->detail as $detail)

                                    <li>
                                        {{ $detail->sampah->nama_sampah }}
                                        ({{ $detail->berat }} Kg)
                                    </li>

                                @endforeach

                            </ul>

                        </td>


                        <td class="p-3 border text-center">
                            {{ $item->total_berat }} Kg
                        </td>


                        <td class="p-3 border">
                            Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                        </td>


                        <td class="p-3 border text-center">
                            {{ ucfirst($item->metode_pencairan) }}
                        </td>


                        <td class="p-3 border text-center">

                            @if($item->status_pencairan == 'pending')

                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                    Pending
                                </span>

                            @elseif($item->status_pencairan == 'selesai')

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Selesai
                                </span>

                            @else

                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                    {{ ucfirst($item->status_pencairan) }}
                                </span>

                            @endif

                        </td>


                        <td class="p-3 border text-center">

                            @if($item->status_pencairan == 'pending')

                                <a href="{{ route('petugas.penjualan.edit', $item->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                            @else

                                <span class="text-gray-400">
                                    Tidak tersedia
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="p-5 text-center text-gray-500">

                            Belum ada data pengajuan penjualan.

                        </td>

                    </tr>

                @endforelse


            </tbody>

        </table>

    </div>

</div>

@endsection