@extends('sideadmin')

@section('title','Data Jabatan')
@section('header','Data Jabatan')

@section('konten')

@php
    $isAllowed = auth()->user()->jabatan &&
        in_array(auth()->user()->jabatan->nama_jabatan, ['Ketua', 'Super Admin']);
@endphp

<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Data Jabatan
            </h1>

            <p class="text-slate-500 mt-1">
                Kelola daftar jabatan pengurus dan petugas E-Trash.
            </p>
        </div>

        @if($isAllowed)
        <button
            onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="mt-4 md:mt-0 bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl shadow">

            <i class="fas fa-plus mr-2"></i>
            Tambah Jabatan

        </button>
        @endif

    </div>

    <!-- Alert -->


    <!-- Table -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Nama Jabatan</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($jabatans as $i => $j)

                    <tr class="border-b hover:bg-slate-50 transition">

                        <td class="p-4">
                            {{ $i + 1 }}
                        </td>

                        <td class="p-4 font-medium text-slate-700">
                            {{ $j->nama_jabatan }}
                        </td>

                        <td class="p-4">

                            <div class="flex justify-center gap-2">

                                @if($isAllowed)

                                    <!-- Edit -->
                                    <button
                                        onclick="document.getElementById('modalEdit{{ $j->id }}').classList.remove('hidden')"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg shadow">

                                        <i class="fas fa-edit"></i>

                                    </button>

                                    <!-- Hapus -->
                                    <form action="{{ route('jabatan.destroy',$j->id) }}" method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            onclick="return confirm('Yakin ingin menghapus jabatan ini?')"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg shadow">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                @else

                                    <button
                                        disabled
                                        class="bg-gray-400 text-white px-3 py-2 rounded-lg cursor-not-allowed">

                                        <i class="fas fa-lock"></i>

                                    </button>

                                @endif

                            </div>

                        </td>

                    </tr>

                    <!-- Modal Edit -->
                    <div 
                        id="modalEdit{{ $j->id }}"
                        class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

                        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">

                            <h2 class="text-xl font-bold mb-4">
                                Edit Jabatan
                            </h2>

                            <form action="{{ route('jabatan.update',$j->id) }}" method="POST">

                                @csrf
                                @method('PUT')

                                <label class="font-medium">
                                    Nama Jabatan
                                </label>

                                <input 
                                    type="text"
                                    name="nama_jabatan"
                                    value="{{ $j->nama_jabatan }}"
                                    class="w-full border rounded-xl p-3 mt-2"
                                    required>

                                <div class="flex justify-end gap-3 mt-6">

                                    <button 
                                        type="button"
                                        onclick="document.getElementById('modalEdit{{ $j->id }}').classList.add('hidden')"
                                        class="bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-xl">

                                        Batal

                                    </button>

                                    <button 
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl">

                                        Simpan

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                @empty

                    <tr>
                        <td colspan="3" class="p-8 text-center text-gray-500">
                            Belum ada data jabatan.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Modal Tambah -->
<div 
    id="modalTambah"
    class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">

        <h2 class="text-xl font-bold mb-4">
            Tambah Jabatan
        </h2>

        <form action="{{ route('jabatan.store') }}" method="POST">

            @csrf

            <label class="font-medium">
                Nama Jabatan
            </label>

            <input 
                type="text"
                name="nama_jabatan"
                placeholder="Contoh: Ketua"
                class="w-full border rounded-xl p-3 mt-2"
                required>

            <div class="flex justify-end gap-3 mt-6">

                <button 
                    type="button"
                    onclick="document.getElementById('modalTambah').classList.add('hidden')"
                    class="bg-gray-200 hover:bg-gray-300 px-5 py-2 rounded-xl">

                    Batal

                </button>

                <button 
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl">

                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection