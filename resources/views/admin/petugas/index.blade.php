@extends('sideadmin')

@section('title','Data Petugas')
@section('header','Data Petugas')

@section('konten')

<div x-data="{ search:'' }">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Data Petugas
            </h1>

            <p class="text-slate-500 mt-1">
                Kelola seluruh data petugas E-Trash
            </p>
        </div>

        <a href="{{ route('petugas.tambah') }}"
           class="mt-4 md:mt-0 bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">

            <i class="fas fa-plus mr-2"></i>
            Tambah Petugas

        </a>

    </div>

   

    <div class="bg-white rounded-2xl shadow">

        <div class="p-5 border-b">

            <div class="relative">

                <i class="fas fa-search absolute left-4 top-3 text-gray-400"></i>

                <input
                    x-model="search"
                    type="text"
                    placeholder="Cari nama petugas..."
                    class="w-full pl-11 pr-4 py-3 border rounded-xl focus:ring-2 focus:ring-green-500">

            </div>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Nama</th>
                        <th class="p-4 text-left">NIK</th>
                        <th class="p-4 text-left">Kontak</th>
                        <th class="p-4 text-left">Jabatan</th>
                        <th class="p-4 text-left">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($petugas as $item)

                    <tr
                        x-show="'{{ strtolower($item->nama) }}'.includes(search.toLowerCase())"
                        class="border-b hover:bg-slate-50">

                        <!-- No -->
                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <!-- Nama -->
                        <td class="p-4 font-medium">
                            {{ $item->nama }}
                        </td>

                        <!-- NIK -->
                        <td class="p-4">
                            {{ $item->nik }}
                        </td>

                        <!-- KONTAK -->
                        <td class="p-4">
                            <div class="text-sm">
                                <div class="text-slate-700">
                                    <i class="fas fa-envelope text-gray-400 mr-1"></i>
                                    {{ $item->email }}
                                </div>

                                <div class="text-slate-500 mt-1">
                                    <i class="fas fa-phone text-gray-400 mr-1"></i>
                                    {{ $item->nomor_hp ?? '-' }}
                                </div>
                            </div>
                        </td>

                        <!-- JABATAN -->
                        <td class="p-4">
                            {{ optional($item->jabatan)->nama_jabatan ?? '-' }}
                        </td>

                        <!-- STATUS -->
                        <td class="p-4">

                            @if($item->status == 'aktif')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                    Nonaktif
                                </span>
                            @endif

                        </td>

                        <!-- AKSI -->
                        <td class="p-4">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('petugas.edit',$item->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('petugas.hapus',$item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Yakin hapus data?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection