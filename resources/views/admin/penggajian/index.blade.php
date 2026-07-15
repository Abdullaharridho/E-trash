@extends('sideadmin')

@section('title','Penggajian Petugas')
@section('header','Penggajian Petugas')

@section('konten')

@php
    $jabatan = auth()->user()?->jabatan?->nama_jabatan;

    $bolehKelolaPenggajian = in_array($jabatan, [
        'Bendahara',
        'Super Admin'
    ]);
@endphp

<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Data Penggajian Petugas
            </h1>

            <p class="text-slate-500 mt-1">
                Penggajian petugas menggunakan dana kas.
            </p>
        </div>

        @if($bolehKelolaPenggajian)

        <a href="{{ route('penggajian.tambah') }}"
            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

            <i class="fas fa-plus mr-2"></i>
            Tambah Penggajian

        </a>

        @else

        <button disabled
            class="bg-gray-400 cursor-not-allowed text-white px-5 py-3 rounded-xl">

            <i class="fas fa-lock mr-2"></i>
            Tambah Penggajian

        </button>

        @endif

    </div>



    <!-- Tabel -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="font-semibold text-slate-700">
                Daftar Penggajian Petugas
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Petugas</th>
                        <th class="p-4 text-left">Periode</th>
                        <th class="p-4 text-left">Nominal Gaji</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-left">Dibayar Oleh</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($penggajian as $item)

                <tr class="border-b hover:bg-slate-50">

                    <td class="p-4">{{ $loop->iteration }}</td>

                    <td class="p-4 font-medium">
                        {{ $item->petugas->nama }}
                    </td>

                    <td class="p-4">
                        {{ \Carbon\Carbon::parse($item->periode)->translatedFormat('d F Y') }}
                    </td>

                    <td class="p-4 font-semibold text-green-600">
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>

                    <td class="p-4">

                        @if($item->status == 'pending')

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                Menunggu Pembayaran
                            </span>

                        @else

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Sudah Dibayar
                            </span>

                        @endif

                    </td>

                    <td class="p-4">
                        {{ $item->pengurus->nama ?? 'Belum dibayar' }}
                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            @if($item->status == 'pending' && $bolehKelolaPenggajian)

                                <!-- BAYAR -->
                                <form action="{{ route('penggajian.bayar',$item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <button
                                        onclick="return confirm('Bayar gaji petugas menggunakan dana kas?')"
                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </button>
                                </form>

                                <!-- EDIT -->
                                <a href="{{ route('penggajian.edit',$item->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <!-- HAPUS -->
                                <form action="{{ route('penggajian.hapus',$item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Hapus data penggajian ini?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            @elseif($item->status == 'pending')

                                <button disabled class="bg-gray-400 px-3 py-2 rounded-lg text-white">
                                    <i class="fas fa-lock"></i>
                                </button>

                                <button disabled class="bg-gray-400 px-3 py-2 rounded-lg text-white">
                                    <i class="fas fa-lock"></i>
                                </button>

                                <button disabled class="bg-gray-400 px-3 py-2 rounded-lg text-white">
                                    <i class="fas fa-lock"></i>
                                </button>

                            @else

                                <span class="text-green-600 text-sm font-medium">
                                    Pembayaran Selesai
                                </span>

                            @endif

                        </div>

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center p-8 text-gray-500">
                        Belum ada data penggajian petugas.
                    </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection