@extends('sideadmin')

@section('title','Detail Sampah')
@section('header','Detail Sampah')

@section('konten')

@php
    $isAllowed = auth()->user()->jabatan &&
        in_array(auth()->user()->jabatan->nama_jabatan, ['Super Admin', 'Sekretaris']);
@endphp

<div class="flex justify-between items-center mb-6">

    <div>
        <h1 class="text-3xl font-bold text-slate-800">
            Detail Sampah
        </h1>

        <p class="text-slate-500">
            Kelola data jenis sampah dan harga per kilogram
        </p>
    </div>

    @if($isAllowed)
    <a href="{{ route('sampah.tambah') }}"
        class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">

        <i class="fas fa-plus mr-2"></i>
        Tambah Sampah

    </a>
    @else
    <button disabled
        class="bg-gray-400 text-white px-5 py-3 rounded-xl cursor-not-allowed">
        Tidak Ada Akses
    </button>
    @endif

</div>



<div class="grid md:grid-cols-3 gap-6">

    @forelse($sampah as $item)

    <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">

        <img
            src="{{ asset('storage/sampah/'.$item->gambar) }}"
            class="h-52 w-full object-cover">

        <div class="p-5">

            <h3 class="font-bold text-xl">
                {{ $item->nama_sampah }}
            </h3>

            <p class="text-green-600 font-semibold mt-2">
                Rp {{ number_format($item->harga_per_kg,0,',','.') }}/Kg
            </p>

            <div class="flex gap-2 mt-5">

                @if($isAllowed)

                    <a href="{{ route('sampah.edit',$item->id) }}"
                        class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white text-center py-2 rounded-lg">
                        <i class="fas fa-edit"></i>
                    </a>

                    <form
                        action="{{ route('sampah.hapus',$item->id) }}"
                        method="POST"
                        class="flex-1">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                            class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg">

                            <i class="fas fa-trash"></i>

                        </button>

                    </form>

                @else

                    <button disabled
                        class="flex-1 bg-gray-400 text-white py-2 rounded-lg cursor-not-allowed">
                        <i class="fas fa-lock"></i>
                    </button>

                    <button disabled
                        class="flex-1 bg-gray-400 text-white py-2 rounded-lg cursor-not-allowed">
                        <i class="fas fa-lock"></i>
                    </button>

                @endif

            </div>

        </div>

    </div>

    @empty

    <div class="col-span-3">

        <div class="bg-white rounded-2xl p-10 text-center">

            <i class="fas fa-trash-can text-5xl text-gray-300"></i>

            <h3 class="font-semibold text-xl mt-3">
                Belum Ada Data Sampah
            </h3>

        </div>

    </div>

    @endforelse

</div>

@endsection