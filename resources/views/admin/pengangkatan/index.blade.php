@extends('sideadmin')

@section('title', 'Data Pengangkatan')
@section('header', 'Pengangkatan Warga')

@section('konten')

<div class="space-y-6">

    <!-- Judul -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-3xl p-6 text-white shadow-lg">
        <h1 class="text-3xl font-bold">
            Pengangkatan Warga
        </h1>

        <p class="mt-2 text-green-100">
            Daftar seluruh pengguna beserta role dan jabatannya.
        </p>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

        <div class="bg-white rounded-3xl shadow-lg p-5">
            <p class="text-gray-500">Total Warga</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $totalWarga }}
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-lg p-5">
            <p class="text-gray-500">Total Petugas</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $totalPetugas }}
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-lg p-5">
            <p class="text-gray-500">Total Pengurus</p>
            <h2 class="text-3xl font-bold text-purple-600 mt-2">
                {{ $totalPengurus }}
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-lg p-5">
            <p class="text-gray-500">Total Pengguna</p>
            <h2 class="text-3xl font-bold text-orange-500 mt-2">
                {{ $totalUser }}
            </h2>
        </div>

    </div>

    <!-- Alert -->


    @php
    $jabatanUser = auth()->user()->jabatan?->nama_jabatan;
    $bolehAngkat = in_array($jabatanUser, ['Ketua', 'Super Admin']);
    @endphp

    <!-- Table -->
    <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-700">
                Daftar Pengguna
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">NIK</th>
                        <th class="p-4">Alamat</th>
                        <th class="p-4">Nomor HP</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Jabatan</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($warga as $data)

                    <tr class="border-b hover:bg-green-50 transition">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-medium">
                            {{ $data->nama }}
                        </td>

                        <td class="p-4">
                            {{ $data->nik }}
                        </td>

                        <td class="p-4">
                            {{ $data->alamat }}
                        </td>

                        <td class="p-4">
                            {{ $data->nomor_hp }}
                        </td>

                        <td class="p-4">

                            @if($data->role == 'warga')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Warga
                            </span>

                            @elseif($data->role == 'petugas')
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                Petugas
                            </span>

                            @elseif($data->role == 'pengurus')
                            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">
                                Pengurus
                            </span>

                            @else
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                {{ ucfirst($data->role) }}
                            </span>
                            @endif

                        </td>

                        <td class="p-4">

                            @if($data->jabatan)
                            <span class="font-medium">
                                {{ $data->jabatan->nama_jabatan }}
                            </span>
                            @else
                            <span class="text-gray-400 italic">
                                Belum ada jabatan
                            </span>
                            @endif

                        </td>

                        <td class="p-4 text-center">

                            @php
                            $jabatan = $data->jabatan?->nama_jabatan;
                            @endphp

                            {{-- Super Admin tidak bisa diangkat/diubah --}}
                            @if($jabatan === 'Super Admin')

                            <button
                                disabled
                                class="bg-red-500 text-white px-4 py-2 rounded-xl cursor-not-allowed">
                                🔒 Terkunci
                            </button>

                            {{-- Hanya Ketua & Super Admin yang boleh mengangkat --}}
                            @elseif($bolehAngkat)

                            <a href="{{ route('pengangkatan.create', $data->id) }}"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl shadow">
                                Angkat
                            </a>

                            @else

                            <button
                                disabled
                                class="bg-gray-400 text-white px-4 py-2 rounded-xl cursor-not-allowed">
                                Angkat
                            </button>

                            @endif

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="p-6 text-center text-gray-500">
                            Tidak ada data pengguna.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection