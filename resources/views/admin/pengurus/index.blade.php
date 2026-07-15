@extends('sideadmin')

@section('title','Data Pengurus')
@section('header','Data Pengurus')

@section('konten')

<div x-data="{ search:'' }" class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-center">

        <div>
            <h1 class="text-3xl font-bold text-slate-800 dark:text-white">
                Data Pengurus
            </h1>

            <p class="text-slate-500 dark:text-slate-400 mt-1">
                Kelola seluruh data pengurus sistem E-Trash
            </p>
        </div>

        <a href="{{ route('pengurus.tambah') }}"
           class="mt-4 md:mt-0 bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">

            <i class="fas fa-plus mr-2"></i>
            Tambah Pengurus

        </a>

    </div>


    <!-- ALERT -->
   


    <!-- TABLE -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow overflow-hidden">


        <!-- SEARCH -->
        <div class="p-5 border-b border-slate-200 dark:border-slate-700">

            <div class="relative">

                <i class="fas fa-search 
                          absolute left-4 top-4 
                          text-gray-400"></i>

                <input
                    x-model="search"
                    type="text"
                    placeholder="Cari pengurus..."
                    class="w-full pl-11 pr-4 py-3 
                           border dark:border-slate-600 
                           rounded-xl 
                           bg-white dark:bg-slate-700
                           text-slate-700 dark:text-white
                           focus:ring-2 focus:ring-green-500">

            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full">


                <!-- HEAD -->
                <thead class="bg-slate-100 dark:bg-slate-700">

                    <tr class="text-slate-700 dark:text-slate-200">

                        <th class="p-4 text-left">
                            No
                        </th>

                        <th class="p-4 text-left">
                            Nama
                        </th>

                        <th class="p-4 text-left">
                            NIK
                        </th>

                        <th class="p-4 text-left">
                            Kontak
                        </th>

                        <th class="p-4 text-left">
                            Jabatan
                        </th>

                        <th class="p-4 text-left">
                            Status
                        </th>

                        <th class="p-4 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <!-- BODY -->
                <tbody>

                    @forelse($pengurus as $item)

                    <tr
                    x-show="'{{ strtolower(
                        $item->nama.' '.
                        $item->nik.' '.
                        $item->email.' '.
                        ($item->nomor_hp ?? '').' '.
                        ($item->alamat ?? '')
                    ) }}'.includes(search.toLowerCase())"

                    class="border-b 
                           border-slate-200 dark:border-slate-700 
                           hover:bg-slate-50 dark:hover:bg-slate-700
                           transition">


                        <!-- NO -->
                        <td class="p-4 dark:text-slate-200">
                            {{ $loop->iteration }}
                        </td>


                        <!-- NAMA -->
                        <td class="p-4 font-medium text-slate-800 dark:text-white">
                            {{ $item->nama }}
                        </td>


                        <!-- NIK -->
                        <td class="p-4 text-slate-600 dark:text-slate-300">
                            {{ $item->nik }}
                        </td>


                        <!-- KONTAK -->
                        <td class="p-4">

                            <div class="text-sm">

                                <div class="text-slate-700 dark:text-slate-200">
                                    <i class="fas fa-envelope mr-1"></i>
                                    {{ $item->email }}
                                </div>


                                <div class="text-slate-500 dark:text-slate-400 mt-1">
                                    <i class="fas fa-phone mr-1"></i>
                                    {{ $item->nomor_hp ?? '-' }}
                                </div>

                            </div>

                        </td>


                        <!-- JABATAN -->
                        <td class="p-4 text-slate-700 dark:text-slate-300">

                            {{ optional($item->jabatan)->nama_jabatan ?? '-' }}

                        </td>


                        <!-- STATUS -->
                        <td class="p-4">

                            @if($item->status == 'aktif')

                            <span class="
                                bg-green-100 text-green-700
                                dark:bg-green-900 dark:text-green-200
                                px-3 py-1 rounded-full text-sm">

                                Aktif

                            </span>

                            @else

                            <span class="
                                bg-red-100 text-red-700
                                dark:bg-red-900 dark:text-red-200
                                px-3 py-1 rounded-full text-sm">

                                Nonaktif

                            </span>

                            @endif

                        </td>


                        <!-- AKSI -->
                        <td class="p-4">

                            <div class="flex justify-center gap-2">


                                <a href="{{ route('pengurus.edit',$item->id) }}"
                                   class="bg-yellow-500 
                                          hover:bg-yellow-600 
                                          text-white 
                                          px-3 py-2 
                                          rounded-lg">

                                    <i class="fas fa-edit"></i>

                                </a>


                                <form 
                                    action="{{ route('pengurus.hapus',$item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="bg-red-500 
                                               hover:bg-red-600 
                                               text-white 
                                               px-3 py-2 
                                               rounded-lg">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>


                            </div>

                        </td>


                    </tr>


                    @empty

                    <tr>

                        <td colspan="7"
                            class="p-8 text-center 
                                   text-gray-500 
                                   dark:text-slate-400">

                            Data pengurus belum tersedia

                        </td>

                    </tr>

                    @endforelse


                </tbody>

            </table>

        </div>


    </div>

</div>

@endsection