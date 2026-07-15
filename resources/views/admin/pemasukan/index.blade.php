@extends('sideadmin')

@section('title','Pemasukan')
@section('header','Data Pemasukan')

@section('konten')

@php
    $isAllowed = auth()->user()->jabatan &&
        in_array(auth()->user()->jabatan->nama_jabatan, ['Sekretaris', 'Super Admin']);
@endphp

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Pemasukan
        </h1>
        <p class="text-slate-500 text-sm">
            Kelola data pemasukan keuangan
        </p>
    </div>

    @if($isAllowed)
    <a href="{{ route('pemasukan.tambah') }}"
       class="group relative inline-flex items-center justify-center px-5 py-3 rounded-xl
              bg-green-600 text-white shadow-lg overflow-hidden
              transition-all duration-300 hover:scale-105 hover:shadow-xl">

        <i class="fas fa-plus mr-2 group-hover:rotate-90 transition duration-300"></i>
        Tambah Pemasukan

        <span class="absolute inset-0 bg-white opacity-10 group-hover:opacity-20 transition"></span>
    </a>
    @else
    <button disabled
        class="px-5 py-3 rounded-xl bg-gray-400 text-white cursor-not-allowed">
        Tidak Ada Akses
    </button>
    @endif

</div>




<!-- TABLE CARD -->
<div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-100">

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-slate-100 text-slate-700">

                <tr>
                    <th class="p-4 text-left">Gambar</th>
                    <th class="p-4 text-left">Nama</th>
                    <th class="p-4 text-left">Nominal</th>
                    <th class="p-4 text-left">Pengurus</th>
                    <th class="p-4 text-left">Keterangan</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($data as $item)

                <tr class="hover:bg-slate-50 transition-all">

                    <!-- GAMBAR -->
                    <td class="p-4">
                        <div class="w-12 h-12 rounded-xl overflow-hidden shadow-md">

                            @if($item->gambar)
                                <img src="{{ asset('storage/'.$item->gambar) }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-slate-200 text-slate-500">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif

                        </div>
                    </td>

                    <!-- NAMA -->
                    <td class="p-4 font-semibold text-slate-800">
                        {{ $item->nama }}
                    </td>

                    <!-- NOMINAL -->
                    <td class="p-4 font-bold text-green-600">
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>

                    <!-- PENGURUS -->
                    <td class="p-4 text-slate-600">
                        {{ $item->pengurus->nama ?? '-' }}
                    </td>

                    <!-- KETERANGAN -->
                    <td class="p-4 text-slate-500">
                        {{ $item->keterangan ?? '-' }}
                    </td>

                    <!-- ACTION -->
                    <td class="p-4">

                        @if($isAllowed)

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('pemasukan.edit',$item->id) }}"
                               class="px-3 py-2 rounded-lg bg-yellow-400 hover:bg-yellow-500 text-white text-xs">

                                <i class="fas fa-pen"></i>
                            </a>

                            <form action="{{ route('pemasukan.delete',$item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus data ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="px-3 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-white text-xs">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </div>

                        @else

                        <button disabled
                            class="px-3 py-2 rounded-lg bg-gray-400 text-white cursor-not-allowed">
                            Locked
                        </button>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-500">
                        <i class="fas fa-inbox text-3xl mb-2"></i><br>
                        Data belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection