@extends('sideadmin')

@section('title','Pengeluaran Perum')
@section('header','Pengeluaran Perum')

@section('konten')

@php
    $isAllowed = auth()->user()->jabatan &&
        in_array(auth()->user()->jabatan->nama_jabatan, ['Sekretaris', 'Super Admin']);
@endphp

@if(!$isAllowed)

<div class="bg-red-100 text-red-700 p-5 rounded-xl">
    Anda tidak memiliki akses ke halaman ini.
</div>

@else

<div class="space-y-6">

    {{-- Statistik Hibah --}}
    <div class="grid md:grid-cols-3 gap-5">

        <div class="bg-green-50 border border-green-200 rounded-2xl p-5">
            <p class="text-sm text-gray-500">Total Hibah Masuk</p>
            <h2 class="text-3xl font-bold text-green-700">
                Rp {{ number_format($totalHibahMasuk ?? 0,0,',','.') }}
            </h2>
        </div>

        <div class="bg-red-50 border border-red-200 rounded-2xl p-5">
            <p class="text-sm text-gray-500">Total Hibah Keluar</p>
            <h2 class="text-3xl font-bold text-red-600">
                Rp {{ number_format($totalHibahKeluar ?? 0,0,',','.') }}
            </h2>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5">
            <p class="text-sm text-gray-500">Sisa Hibah</p>
            <h2 class="text-3xl font-bold text-blue-600">
                Rp {{ number_format($sisaDanaHibah ?? 0,0,',','.') }}
            </h2>
        </div>

    </div>

    {{-- Kas --}}
    <div class="grid md:grid-cols-1">
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5">
            <p class="text-sm text-gray-500">Sisa Kas</p>
            <h2 class="text-3xl font-bold text-yellow-600">
                Rp {{ number_format($sisaKas ?? 0,0,',','.') }}
            </h2>
        </div>
    </div>

    {{-- Tombol --}}
    <div class="flex gap-3">

        @if($isAllowed)

        <a href="{{ route('transaksi-perum.tambah') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

            <i class="fas fa-plus mr-2"></i>
            Tambah Pengeluaran

        </a>

        <a href="{{ route('transaksi-perum.cetak') }}"
           target="_blank"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

            <i class="fas fa-print mr-2"></i>
            Cetak

        </a>

        @else

        <button disabled
            class="bg-gray-400 text-white px-5 py-3 rounded-xl cursor-not-allowed">
            Tidak Ada Akses
        </button>

        @endif

    </div>



    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-slate-100">
                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Tanggal</th>
                    <th class="p-4 text-left">Transaksi</th>
                    <th class="p-4 text-left">Sumber</th>
                    <th class="p-4 text-left">Nominal</th>
                    <th class="p-4 text-left">Input Oleh</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($transaksi as $item)

                <tr class="border-b">

                    <td class="p-4">{{ $loop->iteration }}</td>

                    <td class="p-4">
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                    </td>

                    <td class="p-4 font-semibold">
                        {{ $item->nama_transaksi }}
                    </td>

                    <td class="p-4">
                        @if($item->sumber_dana == 'hibah')
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm">
                                Hibah
                            </span>
                        @else
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm">
                                Kas
                            </span>
                        @endif
                    </td>

                    <td class="p-4 text-red-600 font-bold">
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>

                    <td class="p-4">
                        {{ optional($item->user)->nama ?? 'System' }}
                    </td>

                    <td class="p-4">

                        @if($isAllowed)

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('transaksi-perum.edit',$item->id) }}"
                               class="bg-yellow-500 text-white px-3 py-2 rounded-lg">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('transaksi-perum.hapus',$item->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus pengeluaran ini?')"
                                    class="bg-red-600 text-white px-3 py-2 rounded-lg">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </div>

                        @else
                            <button disabled
                                class="bg-gray-400 text-white px-3 py-2 rounded-lg cursor-not-allowed">
                                Locked
                            </button>
                        @endif

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center p-10 text-gray-500">
                        Belum ada data pengeluaran.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endif

@endsection