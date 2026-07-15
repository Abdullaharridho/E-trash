@extends('sideadmin')

@section('title','Data Hibah')
@section('header','Data Hibah')

@section('konten')

@php
    $totalMasuk = $hibah
        ->where('status','diterima')
        ->where('jenis','masuk')
        ->sum('nominal');

    $totalKeluar = $hibah
        ->where('status','diterima')
        ->where('jenis','keluar')
        ->sum('nominal');

    $saldoHibah = $totalMasuk - $totalKeluar;

    $user = auth()->user();

    $jabatan = $user?->jabatan?->nama_jabatan;

    $bolehKelolaHibah = in_array($jabatan, [
        'Super Admin',
        'Bendahara',
        'Ketua'
    ]);
@endphp


<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Data Kas Hibah
            </h1>

            <p class="text-slate-500 mt-2">
                Riwayat pemasukan dan pengeluaran dana hibah.
            </p>
        </div>

        <div class="mt-4 md:mt-0">
            <div class="bg-emerald-600 text-white px-6 py-3 rounded-2xl shadow-lg">
                <p class="text-sm opacity-80">Saldo Dana Hibah</p>
                <h2 class="text-2xl font-bold">
                    Rp {{ number_format($saldoHibah,0,',','.') }}
                </h2>
            </div>
        </div>

    </div>




    {{-- TABLE --}}
    <div class="bg-white rounded-3xl shadow overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="font-bold text-lg">
                Riwayat Kas Hibah
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Dibuat Oleh</th>
                        <th class="p-4 text-left">Jenis</th>
                        <th class="p-4 text-left">Nominal</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Keterangan</th>
                        <th class="p-4 text-left">Tanggal</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($hibah as $item)

                    <tr class="border-b hover:bg-slate-50">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-medium">
                            {{ $item->warga->nama ?? '-' }}
                        </td>

                        <td class="p-4">
                            @if($item->jenis == 'masuk')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Pemasukan
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                    Pengeluaran
                                </span>
                            @endif
                        </td>

                        <td class="p-4 font-semibold">
                            @if($item->jenis == 'masuk')
                                <span class="text-green-600">
                                    + Rp {{ number_format($item->nominal,0,',','.') }}
                                </span>
                            @else
                                <span class="text-red-600">
                                    - Rp {{ number_format($item->nominal,0,',','.') }}
                                </span>
                            @endif
                        </td>

                        <td class="p-4">
                            @if($item->status == 'diterima')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Diterima
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                    Pending
                                </span>
                            @endif
                        </td>

                        <td class="p-4">
                            {{ $item->keterangan ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $item->created_at->format('d M Y') }}
                        </td>

                        <td class="p-4 text-center">

                            @if($bolehKelolaHibah)

                                <a href="{{ route('hibah.edit',$item->id) }}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg">
                                    <i class="fas fa-edit"></i>
                                </a>

                            @else

                                <button
                                    disabled
                                    class="bg-gray-400 cursor-not-allowed text-white px-3 py-2 rounded-lg">
                                    <i class="fas fa-lock"></i>
                                </button>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="p-10 text-center text-gray-500">
                            Belum ada transaksi dana hibah.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection