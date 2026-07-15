@extends('sideadmin')

@section('title','Penukaran Sembako')
@section('header','Penukaran Sembako')

@section('konten')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Penukaran Sembako
            </h1>

            <p class="text-slate-500 mt-2">
                Tukarkan saldo Anda dengan sembako dan pantau status pengajuannya.
            </p>

        </div>

        <a href="{{ route('saldo_pengurus.sembako.create') }}"
           class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl shadow">

            <i class="fas fa-plus mr-2"></i>

            Ajukan Penukaran

        </a>

    </div>




    {{-- Card Saldo --}}
    <div class="bg-gradient-to-r from-orange-500 to-orange-700 rounded-3xl shadow-lg p-8 text-white">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between">

            <div>

                <p class="text-orange-100">
                    Saldo Saat Ini
                </p>

                <h2 class="text-4xl font-bold mt-2">

                    Rp {{ number_format($totalSaldo,0,',','.') }}

                </h2>

                <p class="mt-3 text-orange-100">

                    Saldo akan dipotong setelah pengajuan penukaran disetujui oleh pengurus.

                </p>

            </div>

            <div class="hidden md:flex">

                <div class="w-28 h-28 rounded-full bg-white/20 flex items-center justify-center text-5xl">

                    🛒

                </div>

            </div>

        </div>

    </div>


    {{-- Riwayat --}}
    <div class="bg-white rounded-3xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold text-slate-800">

                Riwayat Penukaran Sembako

            </h2>

            <p class="text-sm text-slate-500 mt-1">

                Daftar seluruh pengajuan penukaran sembako.

            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4">No</th>

                        <th class="p-4">Tanggal</th>

                        <th class="p-4">Barang</th>

                        <th class="p-4 text-center">Jumlah</th>

                        <th class="p-4">Total</th>

                        <th class="p-4 text-center">Status</th>

                        <th class="p-4">Diproses Oleh</th>

                        <th class="p-4">Catatan</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                        <tr class="border-b hover:bg-slate-50">

                            <td class="p-4 text-center">

                                {{ $loop->iteration }}

                            </td>

                            <td class="p-4">

                                {{ $item->created_at->translatedFormat('d F Y') }}

                            </td>

                            <td class="p-4">

                                <div class="font-semibold">

                                    {{ $item->sembako->nama }}

                                </div>

                                <div class="text-sm text-slate-500">

                                    {{ $item->jumlah }}
                                    {{ $item->sembako->volume }}

                                </div>

                            </td>

                            <td class="p-4 text-center">

                                {{ $item->jumlah }}

                            </td>

                            <td class="p-4 font-bold text-red-600">

                                Rp {{ number_format($item->total_harga,0,',','.') }}

                            </td>

                            <td class="p-4 text-center">

                                @if($item->status == 'pending')

                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm">

                                        Pending

                                    </span>

                                @elseif($item->status == 'approved')

                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">

                                        Disetujui

                                    </span>

                                @elseif($item->status == 'rejected')

                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">

                                        Ditolak

                                    </span>

                                @endif

                            </td>

                            <td class="p-4">

                                {{ $item->pengurus->nama ?? '-' }}

                            </td>

                            <td class="p-4">

                                {{ $item->catatan ?? '-' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8"
                                class="text-center py-12 text-slate-400">

                                <i class="fas fa-box-open text-5xl mb-4 block"></i>

                                Belum ada pengajuan penukaran sembako.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection