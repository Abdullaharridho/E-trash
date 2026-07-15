@extends('sideadmin')

@section('title', 'Saldo Pengurus')
@section('header', 'Saldo Pengurus')

@section('konten')

<div class="min-h-screen bg-slate-50 p-6">


    <!-- Header -->
    <div class="mb-8">

        <h1 class="text-3xl font-bold text-slate-800">

            Saldo Saya

        </h1>

        <p class="text-slate-500 mt-2">

            Informasi saldo hasil penjualan sampah dan pengajuan pencairan saldo.

        </p>

    </div>


    <!-- Card Saldo -->
    <div
        class="
            bg-gradient-to-r
            from-emerald-600
            to-emerald-800
            rounded-3xl
            shadow-lg
            p-8
            text-white">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

            <div>

                <p class="text-emerald-100">

                    Total Saldo

                </p>

                <h2 class="text-4xl font-bold mt-2">

                    Rp {{ number_format($totalSaldo,0,',','.') }}

                </h2>

                <p class="mt-3 text-emerald-100">

                    Saldo berasal dari hasil penjualan sampah yang menggunakan metode pencairan saldo.

                </p>

<div class="mt-6 flex flex-wrap gap-3">

    <a
        href="{{ route('saldo_pengurus.formPencairan') }}"
        class="inline-flex items-center px-5 py-3 rounded-xl bg-white text-emerald-700 font-semibold hover:bg-emerald-50 transition">

        <i class="fa-solid fa-money-bill-wave mr-2"></i>

        Ajukan Pencairan

    </a>

    <a
        href="{{ route('saldo_pengurus.sembako') }}"
        class="inline-flex items-center px-5 py-3 rounded-xl bg-yellow-400 text-slate-800 font-semibold hover:bg-yellow-500 transition">

        <i class="fa-solid fa-basket-shopping mr-2"></i>

        Penukaran Sembako

    </a>

</div>

            </div>


            <div class="hidden md:flex">

                <div
                    class="
                        w-28
                        h-28
                        rounded-full
                        bg-white/20
                        items-center
                        justify-center
                        flex
                        text-5xl">

                    💰

                </div>

            </div>

        </div>

    </div>


    <!-- Riwayat Pemasukan -->
    <div
        class="
            mt-8
            bg-white
            rounded-3xl
            shadow
            overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-semibold text-slate-800">

                Riwayat Pemasukan Saldo

            </h2>

            <p class="text-sm text-slate-500 mt-1">

                Riwayat hasil penjualan sampah yang berhasil masuk ke saldo.

            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="bg-slate-100 text-slate-700">

                        <th class="p-4">

                            No

                        </th>

                        <th class="p-4">

                            Tanggal

                        </th>

                        <th class="p-4">

                            Jenis Sampah

                        </th>

                        <th class="p-4">

                            Berat

                        </th>

                        <th class="p-4">

                            Nominal

                        </th>

                    </tr>

                </thead>

                <tbody>
                                        @forelse($riwayat as $item)

                        <tr class="border-t text-center hover:bg-slate-50">

                            <td class="p-4">

                                {{ $loop->iteration }}

                            </td>

                            <td class="p-4">

                                {{ \Carbon\Carbon::parse($item->tanggal_jual)->format('d M Y') }}

                            </td>

                            <td class="p-4">

                                @foreach($item->detail as $detail)

                                    <span class="inline-block">

                                        {{ $detail->sampah->nama_sampah }}

                                    </span>

                                    @if(!$loop->last)

                                        ,

                                    @endif

                                @endforeach

                            </td>

                            <td class="p-4">

                                @foreach($item->detail as $detail)

                                    {{ number_format($detail->berat, 2, ',', '.') }} Kg

                                    @if(!$loop->last)

                                        <br>

                                    @endif

                                @endforeach

                            </td>

                            <td class="p-4 font-bold text-emerald-600">

                                Rp {{ number_format($item->total_harga,0,',','.') }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="p-10 text-center text-slate-400">

                                Belum ada riwayat pemasukan saldo.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <!-- Riwayat Pengajuan Pencairan -->
    <div
        class="
            mt-8
            bg-white
            rounded-3xl
            shadow
            overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-semibold text-slate-800">

                Riwayat Pengajuan Pencairan

            </h2>

            <p class="text-sm text-slate-500 mt-1">

                Daftar seluruh pengajuan pencairan saldo yang pernah dilakukan.

            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="bg-slate-100 text-slate-700">

                        <th class="p-4">

                            No

                        </th>

                        <th class="p-4">

                            Tanggal

                        </th>

                        <th class="p-4">

                            Metode

                        </th>

                        <th class="p-4">

                            Nominal

                        </th>

                        <th class="p-4">

                            Status

                        </th>

                    </tr>

                </thead>

                <tbody>
                                        @forelse($pengeluaran as $item)

                        <tr class="border-t text-center hover:bg-slate-50">

                            <td class="p-4">

                                {{ $loop->iteration }}

                            </td>

                            <td class="p-4">

                                {{ $item->created_at->format('d M Y') }}

                            </td>

                            <td class="p-4">

                                @if($item->metode == 'cash')

                                    <span class="capitalize">

                                        Tunai

                                    </span>

                                @elseif($item->metode == 'hibah')

                                    <span class="capitalize">

                                        Hibah

                                    </span>

                                @else

                                    <span class="capitalize">

                                        {{ $item->metode }}

                                    </span>

                                @endif

                            </td>

                            <td class="p-4 font-bold text-red-600">

                                Rp {{ number_format($item->nominal,0,',','.') }}

                            </td>

                            <td class="p-4">

                                @if($item->status == 'pending')

                                    <span
                                        class="
                                            inline-flex
                                            items-center
                                            px-3
                                            py-1
                                            rounded-full
                                            bg-yellow-100
                                            text-yellow-700
                                            text-sm
                                            font-medium">

                                        Menunggu

                                    </span>

                                @elseif($item->status == 'disetujui')

                                    <span
                                        class="
                                            inline-flex
                                            items-center
                                            px-3
                                            py-1
                                            rounded-full
                                            bg-green-100
                                            text-green-700
                                            text-sm
                                            font-medium">

                                        Disetujui

                                    </span>

                                @else

                                    <span
                                        class="
                                            inline-flex
                                            items-center
                                            px-3
                                            py-1
                                            rounded-full
                                            bg-red-100
                                            text-red-700
                                            text-sm
                                            font-medium">

                                        Ditolak

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="p-10 text-center text-slate-400">

                                Belum ada riwayat pengajuan pencairan.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection