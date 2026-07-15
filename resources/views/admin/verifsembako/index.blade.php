@extends('sideadmin')

@section('title','Verifikasi Sembako')
@section('header','Verifikasi Sembako')

@section('konten')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Verifikasi Pencairan Sembako
            </h1>

            <p class="text-slate-500 mt-2">
                Daftar pengajuan sembako yang menunggu persetujuan.
            </p>

        </div>

    </div>


    {{-- ALERT --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-xl">
            {{ session('success') }}
        </div>
    @endif


    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-slate-800">
                Data Pengajuan Pending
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
                        <th class="p-4 text-left">Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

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

                        <td class="p-4 flex gap-2">

                            {{-- APPROVE --}}
                            <form action="{{ route('verif-sembako.approve', $item->id) }}" method="POST">
                                @csrf
                                <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg">
                                    Approve
                                </button>
                            </form>

                            {{-- REJECT --}}
                            <form action="{{ route('verif-sembako.reject', $item->id) }}" method="POST">
                                @csrf
                                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg">
                                    Reject
                                </button>
                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="text-center p-10 text-gray-500">
                            Tidak ada pengajuan sembako yang perlu diverifikasi.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection