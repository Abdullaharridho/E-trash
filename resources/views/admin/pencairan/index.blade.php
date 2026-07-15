@extends('sideadmin')

@section('title','Verifikasi Pencairan')
@section('header','Verifikasi Pencairan')

@section('konten')

@php
    $isAllowed = auth()->user()->jabatan &&
        in_array(auth()->user()->jabatan->nama_jabatan, ['Bendahara', 'Super Admin']);
@endphp

<div class="mb-6">

    <h1 class="text-3xl font-bold text-slate-800">
        Verifikasi Pencairan
    </h1>

    <p class="text-slate-500 mt-2">
        Kelola pencairan hasil penjualan sampah warga.
    </p>

</div>



<div class="bg-white rounded-3xl shadow overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-100">
                <tr>
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Warga</th>
                    <th class="p-4 text-left">Tanggal</th>
                    <th class="p-4 text-left">Pengiriman</th>
                    <th class="p-4 text-left">Petugas</th>
                    <th class="p-4 text-left">Total</th>
                    <th class="p-4 text-left">Metode</th>
                    <th class="p-4 text-left">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($penjualan as $item)

            <tr class="border-b hover:bg-slate-50">

                <td class="p-4">{{ $loop->iteration }}</td>

                <td class="p-4 font-semibold">
                    {{ $item->warga->nama }}
                </td>

                <td class="p-4">
                    {{ $item->tanggal_jual->format('d-m-Y') }}
                </td>

                <td class="p-4">
                    <span class="
                        px-3 py-1 rounded-full text-sm
                        {{
                            $item->tipe_pengiriman=='dijemput'
                            ? 'bg-blue-100 text-blue-700'
                            : 'bg-green-100 text-green-700'
                        }}
                    ">
                        {{ ucfirst($item->tipe_pengiriman) }}
                    </span>
                </td>

                <td class="p-4">
                    {{ $item->petugas->nama ?? '-' }}
                </td>

                <td class="p-4 font-bold text-green-600">
                    Rp {{ number_format($item->total_harga,0,',','.') }}
                </td>

                <td class="p-4">
                    {{ $item->metode_pencairan ?? 'Belum dipilih' }}
                </td>

                <td class="p-4">

                    @switch($item->status_pencairan)

                        @case('pending')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                Menunggu Verifikasi
                            </span>
                        @break

                        @case('ditolak')
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                Ditolak
                            </span>
                        @break

                        @default
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Selesai
                            </span>

                    @endswitch

                </td>

                <td class="p-4">

                    <div class="flex justify-center gap-2">

                        {{-- DETAIL (SEMUA BISA LIHAT) --}}
                        <a href="{{ route('pencairan.detail',$item->id) }}"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg">
                            <i class="fas fa-eye"></i>
                        </a>

                        {{-- EDIT (HANYA YANG DIIZINKAN) --}}
                        @if($item->status_pencairan=='pending' && $isAllowed)

                        <a href="{{ route('pencairan.edit',$item->id) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">
                            <i class="fas fa-edit"></i>
                        </a>

                        @endif

                        {{-- APPROVE --}}
                        <form action="{{ route('pencairan.setujui',$item->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <button
                                @if(!$isAllowed || $item->status_pencairan != 'pending' || !$item->metode_pencairan)
                                    disabled
                                @endif
                                onclick="return confirm('Setujui pencairan ini?')"
                                class="
                                    px-3 py-2 rounded-lg text-white
                                    {{ $isAllowed && $item->status_pencairan=='pending' && $item->metode_pencairan
                                        ? 'bg-green-600 hover:bg-green-700'
                                        : 'bg-gray-400 cursor-not-allowed'
                                    }}
                                ">
                                <i class="fas fa-check"></i>
                            </button>

                        </form>

                        {{-- TOLAK --}}
                        <form action="{{ route('pencairan.tolak',$item->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <button
                                @if(!$isAllowed || $item->status_pencairan != 'pending')
                                    disabled
                                @endif
                                onclick="return confirm('Tolak pencairan ini?')"
                                class="
                                    px-3 py-2 rounded-lg text-white
                                    {{ $isAllowed && $item->status_pencairan=='pending'
                                        ? 'bg-red-600 hover:bg-red-700'
                                        : 'bg-gray-400 cursor-not-allowed'
                                    }}
                                ">
                                <i class="fas fa-times"></i>
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            @empty

            <tr>
                <td colspan="9" class="text-center p-10 text-gray-500">
                    Belum ada data pencairan.
                </td>
            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection