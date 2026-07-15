@extends('sideadmin')

@section('title','Data Iuran')
@section('header','Data Iuran')

@section('konten')

@php
    $user = auth()->user();
    $jabatan = $user?->jabatan?->nama_jabatan;

    $bolehKelolaIuran = in_array($jabatan, [
        'Super Admin',
        'Bendahara',
        'Sekretaris'
    ]);
@endphp

<div class="flex justify-between items-center mb-6">

    <div>

        <h1 class="text-3xl font-bold text-slate-800">
            Data Iuran
        </h1>

        <p class="text-slate-500 mt-2">
            Kelola seluruh data iuran warga dan petugas.
        </p>

    </div>

    @if($bolehKelolaIuran)

        <a href="{{ route('iuran.tambah') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

            <i class="fas fa-plus mr-2"></i>
            Tambah Iuran

        </a>

    @else

        <button disabled
            class="bg-gray-400 text-white px-5 py-3 rounded-xl cursor-not-allowed">

            <i class="fas fa-lock mr-2"></i>
            Tambah Iuran

        </button>

    @endif

</div>

@if(session('success'))
<div class="bg-green-100 text-green-700 border border-green-300 p-4 rounded-xl mb-5">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-100 text-red-700 border border-red-300 p-4 rounded-xl mb-5">
    {{ session('error') }}
</div>
@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-100">

                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Nama Iuran</th>
                    <th class="p-4 text-left">Nominal</th>
                    <th class="p-4 text-left">Mulai</th>
                    <th class="p-4 text-left">Jatuh Tempo</th>
                    <th class="p-4 text-left">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>

            </thead>

            <tbody>

            @forelse($iuran as $item)

                <tr class="border-b hover:bg-slate-50">

                    <td class="p-4">{{ $loop->iteration }}</td>

                    <td class="p-4 font-medium">{{ $item->nama_iuran }}</td>

                    <td class="p-4 text-green-600 font-semibold">
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>

                    <td class="p-4">
                        {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}
                    </td>

                    <td class="p-4">
                        {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') }}
                    </td>

                    <td class="p-4">

                        @if($item->status == 'aktif')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Aktif
                            </span>
                        @else
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                                Selesai
                            </span>
                        @endif

                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('iuran.edit',$item->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">
                                <i class="fas fa-edit"></i>
                            </a>

                            <a href="{{ route('iuran.detail', $item->id) }}"
                               class="bg-blue-600 text-white px-3 py-2 rounded-lg">
                                Detail
                            </a>

                            @if($bolehKelolaIuran)

                                <form action="{{ route('iuran.hapus',$item->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Hapus data iuran ini?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            @else

                                <button disabled
                                    class="bg-gray-400 text-white px-3 py-2 rounded-lg cursor-not-allowed">

                                    <i class="fas fa-lock"></i>

                                </button>

                            @endif

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="7" class="text-center p-10 text-gray-500">
                        Belum ada data iuran.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection