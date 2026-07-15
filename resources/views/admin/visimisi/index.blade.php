@extends('sideadmin')

@section('title', 'Visi & Misi')
@section('header', 'Kelola Visi & Misi')

@section('konten')
@php
$isKetua = auth()->user()->jabatan &&
auth()->user()->jabatan->nama_jabatan == 'Ketua';
@endphp
<div class="space-y-6">

    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-3xl p-6 text-white shadow-lg">
        <h1 class="text-3xl font-bold">
            Visi & Misi Pokmas
        </h1>

        <p class="mt-2 text-green-100">
            Kelola data visi dan misi Pokmas Griya Asieg Peduli Lingkungan.
        </p>
    </div>


    <!-- Alert -->
    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-600 text-green-800 p-4 rounded-xl">
        {{ session('success') }}
    </div>
    @endif


    <!-- Card -->
    <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

        <!-- Header Card -->
        <div class="p-6 flex justify-between items-center border-b">

            <h2 class="text-xl font-bold text-gray-700">
                Daftar Visi & Misi
            </h2>

            @if($isKetua)
            <a href="{{ route('visimisi.create') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl shadow transition">
                + Tambah Data
            </a>
            @else
            <button
                disabled
                class="bg-gray-400 cursor-not-allowed text-white px-5 py-2 rounded-xl shadow">
                + Tambah Data
            </button>
            @endif

        </div>


        <!-- Tabel -->
        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-100 text-gray-700">

                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Jenis</th>
                        <th class="p-4 text-left">Isi</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse($visiMisi as $data)

                    <tr class="border-b hover:bg-green-50 transition">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>


                        <td class="p-4">

                            <span class="
                                px-3 py-1 rounded-full text-white text-sm
                                {{ $data->jenis == 'visi' ? 'bg-blue-600' : 'bg-purple-600' }}
                            ">

                                {{ ucfirst($data->jenis) }}

                            </span>

                        </td>


                        <td class="p-4">
                            {{ $data->isi }}
                        </td>


                        <td class="p-4">

                            <div class="flex justify-center gap-2">


                                @if($isKetua)
                                <a href="{{ route('visimisi.edit', $data->id) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                                    Edit
                                </a>
                                @else
                                <button
                                    disabled
                                    class="bg-gray-400 cursor-not-allowed text-white px-4 py-2 rounded-lg">
                                    Edit
                                </button>
                                @endif

@if($isKetua)
<form action="{{ route('visimisi.destroy', $data->id) }}"
    method="POST"
    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

    @csrf
    @method('DELETE')

    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
        Hapus
    </button>

</form>
@else
<button
    disabled
    class="bg-gray-400 cursor-not-allowed text-white px-4 py-2 rounded-lg">
    Hapus
</button>
@endif


                            </div>

                        </td>

                    </tr>


                    @empty

                    <tr>

                        <td colspan="4" class="p-6 text-center text-gray-500">

                            Data visi dan misi belum tersedia.

                        </td>

                    </tr>

                    @endforelse


                </tbody>

            </table>

        </div>

    </div>


</div>

@endsection