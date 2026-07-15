@extends('sideadmin')

@section('title','Data Kegiatan')
@section('header','Data Kegiatan')

@section('konten')

@php
    $jabatan = auth()->user()?->jabatan?->nama_jabatan;

    $bolehKelola = in_array($jabatan, [
        'Super Admin',
        'Ketua',
        'Sekretaris'
    ]);
@endphp

<div x-data="{ search:'' }">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Data Kegiatan
            </h1>

            <p class="text-slate-500 mt-1">
                Kelola seluruh kegiatan dan publikasi media sosial
            </p>
        </div>

        @if($bolehKelola)
            <a href="{{ route('kegiatan.tambah') }}"
               class="mt-4 md:mt-0 bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">

                <i class="fas fa-plus mr-2"></i>
                Tambah Kegiatan

            </a>
        @else
            <button disabled
                class="mt-4 md:mt-0 bg-gray-400 text-white px-5 py-3 rounded-xl cursor-not-allowed">

                <i class="fas fa-lock mr-2"></i>
                Tambah Kegiatan

            </button>
        @endif

    </div>



    <div class="bg-white rounded-2xl shadow">

        <div class="p-5 border-b">

            <div class="relative">

                <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>

                <input
                    x-model="search"
                    type="text"
                    placeholder="Cari kegiatan..."
                    class="w-full pl-11 pr-4 py-3 border rounded-xl">

            </div>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Dokumentasi</th>
                        <th class="p-4 text-left">Tanggal</th>
                        <th class="p-4 text-left">Nama Kegiatan</th>
                        <th class="p-4 text-left">Platform</th>
                        <th class="p-4 text-left">Link</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($kegiatan as $item)

                    <tr
                        x-show="'{{ strtolower($item->nama_kegiatan) }}'.includes(search.toLowerCase())"
                        class="border-b hover:bg-slate-50">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            <img src="{{ asset('storage/'.$item->gambar) }}"
                                 class="w-20 h-16 object-cover rounded-lg border">
                        </td>

                        <td class="p-4">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                            </span>
                        </td>

                        <td class="p-4 font-medium">
                            {{ $item->nama_kegiatan }}
                        </td>

                        <td class="p-4">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                {{ $item->platform }}
                            </span>
                        </td>

                        <td class="p-4">
                            <a href="{{ $item->link }}"
                               target="_blank"
                               class="text-blue-600 hover:underline">
                                Lihat Link
                            </a>
                        </td>

                        <td class="p-4">

                            @if($bolehKelola)

                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('kegiatan.edit',$item->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('kegiatan.hapus',$item->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            onclick="return confirm('Yakin hapus data?')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            @else
                                <span class="text-gray-400 text-sm">Tidak ada akses</span>
                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">
                            Belum ada data kegiatan
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection