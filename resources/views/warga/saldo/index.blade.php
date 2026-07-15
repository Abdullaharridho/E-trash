@extends('sidewarga')

@section('title','Saldo Saya')
@section('header','Saldo Saya')

@section('konten')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Saldo Saya
            </h1>

            <p class="text-slate-500 mt-2">
                Kelola saldo dan pencairan hasil penjualan sampah.
            </p>

        </div>

        <div class="flex flex-wrap gap-3">

    <a
        href="{{ route('saldo.form') }}"
        class="
            {{ $totalSaldo > 0
                ? 'bg-green-600 hover:bg-green-700'
                : 'bg-gray-400 pointer-events-none'
            }}
            text-white px-5 py-3 rounded-xl shadow">

        <i class="fas fa-wallet mr-2"></i>

        Pencairan Uang

    </a>

    <a
        href="{{ route('pencairan-sembako.create') }}"
        class="
            {{ $totalSaldo > 0
                ? 'bg-orange-500 hover:bg-orange-600'
                : 'bg-gray-400 pointer-events-none'
            }}
            text-white px-5 py-3 rounded-xl shadow">

        <i class="fas fa-shopping-basket mr-2"></i>

        Tukar dengan Sembako

    </a>

</div>

    </div>


   


    {{-- KARTU SALDO --}}
    <div
        class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-3xl p-8 text-white shadow">

        <p class="text-green-100">
            Total Saldo Saat Ini
        </p>

        <h2 class="text-5xl font-bold mt-3">

            Rp {{ number_format($totalSaldo,0,',','.') }}

        </h2>

    </div>



    {{-- RIWAYAT SALDO MASUK --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold text-slate-800">
                Riwayat Saldo Masuk
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4 text-left">
                            Tanggal
                        </th>

                        <th class="p-4 text-left">
                            Detail Sampah
                        </th>

                        <th class="p-4 text-left">
                            Berat
                        </th>

                        <th class="p-4 text-left">
                            Saldo Masuk
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($riwayat as $item)

                    <tr class="border-b">

                        <td class="p-4">

                            {{ \Carbon\Carbon::parse(
                                    $item->tanggal_jual
                                )->format('d-m-Y') }}

                        </td>

                        <td class="p-4">

                            @foreach($item->detail as $detail)

                            <div>

                                • {{ $detail->sampah->nama_sampah }}

                            </div>

                            @endforeach

                        </td>

                        <td class="p-4">

                            @foreach($item->detail as $detail)

                            <div>

                                {{ number_format(
                                            $detail->berat,
                                            2
                                        ) }} Kg

                            </div>

                            @endforeach

                        </td>

                        <td class="p-4">

                            <span class="font-bold text-green-600">

                                Rp
                                {{ number_format(
                                        $item->total_harga,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="4"
                            class="text-center p-10 text-gray-500">

                            Belum ada saldo masuk.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- RIWAYAT PENGELUARAN SALDO --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold text-slate-800">
                Riwayat Pengeluaran Saldo
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4 text-left">
                            Tanggal
                        </th>

                        <th class="p-4 text-left">
                            Jenis
                        </th>

                        <th class="p-4 text-left">
                            Keterangan
                        </th>

                        <th class="p-4 text-left">
                            Nominal
                        </th>

                        <th class="p-4 text-left">
                            Status
                        </th>

                        <th class="p-4 text-left">
                            Diproses Oleh
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pengeluaran as $item)

                    <tr class="border-b">

                        <td class="p-4">

                            {{ \Carbon\Carbon::parse(
                                $item['tanggal']
                            )->format('d-m-Y') }}

                        </td>


                        <td class="p-4">

                            @if($item['jenis'] == 'Pencairan')

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                                Pencairan

                            </span>

                            @else

                            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">

                                Pembayaran Iuran

                            </span>

                            @endif

                        </td>


                        <td class="p-4">

                            {{ $item['keterangan'] }}

                        </td>


                        <td class="p-4">

                            <span class="font-bold text-red-600">

                                Rp
                                {{ number_format(
                                    $item['nominal'],
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </td>


                        <td class="p-4">

                            @if($item['status'] == 'pending')

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                                Pending

                            </span>

                            @elseif($item['status'] == 'disetujui')

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                                Disetujui

                            </span>

                            @elseif($item['status'] == 'ditolak')

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                                Ditolak

                            </span>

                            @else

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                {{ ucfirst($item['status']) }}

                            </span>

                            @endif

                        </td>


                        <td class="p-4">

                            {{ $item['pengurus'] }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="6"
                            class="text-center p-10 text-gray-500">

                            Belum ada riwayat pengeluaran saldo.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
        

    </div>

</div>

@endsection