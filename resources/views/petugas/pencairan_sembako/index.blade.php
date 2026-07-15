@extends('sidepetugas')

@section('title','Pencairan Sembako')
@section('header','Pencairan Sembako')

@section('konten')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Pencairan Sembako
            </h1>

            <p class="text-slate-500 mt-2">
                Daftar seluruh pengajuan penukaran sembako dari warga dan petugas.
            </p>

        </div>

        <a href="{{ route('petugassembako.create') }}"
           class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-3 rounded-xl shadow">

            <i class="fas fa-plus mr-2"></i>
            Tambah Pengajuan

        </a>

    </div>




    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold text-slate-800">
                Data Pencairan Sembako
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4 text-left">Tanggal</th>
                        <th class="p-4 text-left">Nama Pengaju</th>
                        <th class="p-4 text-left">Sembako</th>
                        <th class="p-4 text-left">Jumlah</th>
                        <th class="p-4 text-left">Total Harga</th>
                        <th class="p-4 text-left">Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pencairan as $item)

                    <tr class="border-b hover:bg-slate-50">

                        <td class="p-4">
                            {{ $item->created_at->format('d-m-Y H:i') }}
                        </td>

                        <td class="p-4">
                            {{ $item->warga->nama ?? '-' }}
                        </td>

                        <td class="p-4">
                            {{ $item->sembako->nama }}
                        </td>

                        <td class="p-4">
                            {{ $item->jumlah }}
                        </td>

                        <td class="p-4">
                            <span class="font-bold text-red-600">
                                Rp {{ number_format($item->total_harga,0,',','.') }}
                            </span>
                        </td>

                        <td class="p-4">

                            @if($item->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                    Pending
                                </span>

                            @elseif($item->status == 'approved')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                    Disetujui
                                </span>

                            @else
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                    Ditolak
                                </span>
                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center p-10 text-gray-500">
                            Belum ada data pencairan sembako.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection