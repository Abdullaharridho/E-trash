@extends('sideadmin')

@section('title','Stok Sembako')
@section('header','Stok Sembako')

@section('konten')

@php
    $jabatan = auth()->user()?->jabatan?->nama_jabatan;

    $bolehKelola = in_array($jabatan, [
        'Sekretaris',
        'Super Admin'
    ]);
@endphp

<div class="flex justify-between items-center mb-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Manajemen Stok Sembako
        </h1>

        <p class="text-slate-500 mt-1">
            Ringkasan stok dan riwayat mutasi sembako.
        </p>
    </div>

    @if($bolehKelola)

        <a href="{{ route('stok.create') }}"
            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">

            <i class="fas fa-plus mr-2"></i>
            Tambah Stok

        </a>

    @else

        <button disabled
            class="bg-gray-400 text-white px-5 py-3 rounded-xl shadow cursor-not-allowed">

            <i class="fas fa-lock mr-2"></i>
            Tambah Stok

        </button>

    @endif

</div>

{{-- ========================= --}}
{{-- RINGKASAN STOK --}}
{{-- ========================= --}}

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

@foreach($stok as $item)

    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-green-600">

        <h3 class="text-lg font-bold text-slate-800">
            {{ $item->nama }}
        </h3>

        <div class="mt-4 space-y-2 text-sm">

            <div class="flex justify-between">
                <span>Stok Masuk</span>
                <span class="font-semibold text-green-600">
                    {{ $item->stok_masuk }}
                    {{ $item->volume }}
                </span>
            </div>

            <div class="flex justify-between">
                <span>Stok Keluar</span>
                <span class="font-semibold text-red-600">
                    {{ $item->stok_keluar }}
                    {{ $item->volume }}
                </span>
            </div>

            <hr>

            <div class="flex justify-between text-base">
                <span class="font-bold">
                    Stok Tersedia
                </span>

                <span class="font-bold text-blue-600">
                    {{ $item->stok_tersedia }}
                    {{ $item->volume }}
                </span>
            </div>

        </div>

    </div>

@endforeach

</div>

{{-- ========================= --}}
{{-- RIWAYAT MUTASI --}}
{{-- ========================= --}}

<div class="bg-white rounded-2xl shadow overflow-x-auto">

    <table class="w-full">

        <thead class="bg-slate-100">

            <tr>

                <th class="p-4 text-center">No</th>
                <th class="p-4">Tanggal</th>
                <th class="p-4 text-center">Jenis</th>
                <th class="p-4">Nama Barang</th>
                <th class="p-4 text-center">Jumlah</th>
                <th class="p-4">Harga Beli</th>
                <th class="p-4">Total</th>
                <th class="p-4">Pengurus</th>
                <th class="p-4 text-center">Resi</th>
                <th class="p-4">Keterangan</th>

            </tr>

        </thead>

        <tbody>

        @forelse($data as $item)

            <tr class="border-t hover:bg-slate-50">

                <td class="p-4 text-center">
                    {{ $loop->iteration }}
                </td>

                <td class="p-4">
                    {{ $item->created_at->translatedFormat('d F Y') }}
                </td>

                <td class="p-4 text-center">

                    @if($item->jenis == 'masuk')

                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                            Masuk
                        </span>

                    @else

                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
                            Keluar
                        </span>

                    @endif

                </td>

                <td class="p-4 font-semibold">
                    {{ $item->sembako->nama }}
                </td>

                <td class="p-4 text-center">
                    {{ $item->jumlah }}
                    {{ $item->sembako->volume }}
                </td>

                <td class="p-4">

    Rp {{ number_format($item->harga_beli ?? 0,0,',','.') }}

</td>

                <td class="p-4 font-semibold text-green-600">

    Rp {{ number_format($item->total ?? 0,0,',','.') }}

</td>
                <td class="p-4">
                    {{ $item->pengurus->nama ?? '-' }}
                </td>

                <td class="p-4 text-center">

                    @if($item->gambar)

                        <a href="{{ asset('storage/'.$item->gambar) }}"
                           target="_blank">

                            <img src="{{ asset('storage/'.$item->gambar) }}"
                                 class="w-20 h-20 object-cover rounded-lg border hover:scale-105 transition mx-auto">

                        </a>

                    @else

                        <span class="text-slate-400 italic">
                            Tidak ada
                        </span>

                    @endif

                </td>

                <td class="p-4">
                    {{ $item->keterangan ?? '-' }}
                </td>

            </tr>

        @empty

            <tr>

                <td colspan="10"
                    class="text-center py-10 text-slate-500">

                    Belum ada riwayat stok.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection