@extends('sideadmin')

@section('title','Master Sembako')
@section('header','Master Sembako')

@section('konten')

@php
    $user = auth()->user();
    $jabatan = $user?->jabatan?->nama_jabatan;

    $bolehKelola = in_array($jabatan, [
        'Super Admin',
        'Sekretaris'
    ]);
@endphp

<div class="flex items-center justify-between mb-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Master Sembako
        </h1>

        <p class="text-slate-500 text-sm mt-1">
            Data master barang sembako yang dapat ditukarkan oleh warga.
        </p>
    </div>

    @if($bolehKelola)

        <a href="{{ route('sembako.tambah') }}"
            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">

            <i class="fas fa-plus mr-2"></i>
            Tambah Sembako

        </a>

    @else

        <button disabled
            class="bg-gray-400 text-white px-5 py-3 rounded-xl shadow cursor-not-allowed">

            <i class="fas fa-lock mr-2"></i>
            Tambah Sembako

        </button>

    @endif

</div>

@if(session('success'))
<div class="mb-5 rounded-xl bg-green-100 border border-green-200 text-green-700 p-4">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-5 rounded-xl bg-red-100 border border-red-200 text-red-700 p-4">
    {{ session('error') }}
</div>
@endif

<div class="bg-white rounded-2xl shadow overflow-x-auto">

    <table class="w-full">

        <thead class="bg-slate-100">

            <tr class="text-slate-700">

                <th class="p-4 text-center">No</th>
                <th class="p-4">Gambar</th>
                <th class="p-4">Nama Barang</th>
                <th class="p-4">Harga</th>
                <th class="p-4 text-center">Volume</th>
                <th class="p-4 text-center">Stok</th>
                <th class="p-4">Dibuat Oleh</th>
                <th class="p-4 text-center">Aksi</th>

            </tr>

        </thead>

        <tbody>

        @forelse($data as $item)

            <tr class="border-t hover:bg-slate-50 transition">

                <td class="p-4 text-center">
                    {{ $loop->iteration }}
                </td>

                <td class="p-4">

                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}"
                             class="w-16 h-16 rounded-xl object-cover border">
                    @else
                        <div class="w-16 h-16 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400">
                            <i class="fas fa-image"></i>
                        </div>
                    @endif

                </td>

                <td class="p-4 font-semibold text-slate-800">
                    {{ $item->nama }}
                </td>

                <td class="p-4 font-semibold text-green-600">
                    Rp {{ number_format($item->harga,0,',','.') }}
                </td>

                <td class="p-4 text-center">
                    {{ $item->volume }}
                </td>

                <td class="p-4 text-center">

                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                        {{ $item->stok_tersedia }} {{ $item->volume }}
                    </span>

                </td>

                <td class="p-4">
                    {{ $item->pengurus->nama ?? '-' }}
                </td>

                <td class="p-4">

                    <div class="flex justify-center gap-2">

                        @if($bolehKelola)

                            <a href="{{ route('sembako.edit',$item->id) }}"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('sembako.delete',$item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data sembako ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                                    <i class="fas fa-trash"></i>
                                </button>

                            </form>

                        @else

                            <button disabled class="bg-gray-400 text-white px-3 py-2 rounded-lg cursor-not-allowed">
                                <i class="fas fa-lock"></i>
                            </button>

                        @endif

                    </div>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8" class="text-center py-10 text-slate-500">
                    <i class="fas fa-box-open text-4xl mb-3"></i>
                    <p>Belum ada data sembako.</p>
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection