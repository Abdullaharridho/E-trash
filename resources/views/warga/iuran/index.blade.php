@extends('sidewarga')

@section('title','Iuran Saya')
@section('header','Iuran Saya')

@section('konten')

<div class="space-y-6">

    
    {{-- Statistik --}}
    <div class="grid md:grid-cols-3 gap-5">

        <div class="bg-white rounded-2xl shadow p-5">
            <p class="text-gray-500 text-sm">
                Total Iuran
            </p>

            <h2 class="text-3xl font-bold mt-2">
                {{ $tagihan->count() }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow p-5">
            <p class="text-gray-500 text-sm">
                Belum Dibayar
            </p>

            <h2 class="text-3xl font-bold text-red-600 mt-2">
                {{ $tagihan->where('status','pending')->count() }}
            </h2>
        </div>

        <div class="bg-white rounded-2xl shadow p-5">
            <p class="text-gray-500 text-sm">
                Sudah Dibayar
            </p>

            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $tagihan->where('status','lunas')->count() }}
            </h2>
        </div>

    </div>

    {{-- Tabel --}}
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold">
                Daftar Iuran Saya
            </h2>

            <p class="text-gray-500 text-sm mt-1">
                Daftar seluruh tagihan iuran yang harus dibayarkan.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-4 py-3 text-left">
                            No
                        </th>

                        <th class="px-4 py-3 text-left">
                            Nama Iuran
                        </th>

                        <th class="px-4 py-3 text-left">
                            Nominal
                        </th>

                        <th class="px-4 py-3 text-left">
                            Mulai
                        </th>

                        <th class="px-4 py-3 text-left">
                            Jatuh Tempo
                        </th>

                        <th class="px-4 py-3 text-center">
                            Status
                        </th>

                        <th class="px-4 py-3 text-center">
                            Tanggal Bayar
                        </th>

                        <th class="px-4 py-3 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($tagihan as $item)

                    <tr class="border-t hover:bg-gray-50">

                        <td class="px-4 py-3">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ $item->iuran->nama_iuran }}
                        </td>

                        <td class="px-4 py-3">
                            Rp {{ number_format($item->nominal,0,',','.') }}
                        </td>

                        <td class="px-4 py-3">
                            {{ \Carbon\Carbon::parse($item->iuran->tanggal_mulai)->format('d M Y') }}
                        </td>

                        <td class="px-4 py-3">
                            {{ \Carbon\Carbon::parse($item->iuran->tanggal_jatuh_tempo)->format('d M Y') }}
                        </td>

                        <td class="px-4 py-3 text-center">

                            @if($item->status == 'lunas')

                            <span class="px-3 py-1 text-sm bg-green-100 text-green-700 rounded-full">
                                Lunas
                            </span>

                            @else

                            <span class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded-full">
                                Pending
                            </span>

                            @endif

                        </td>

                        <td class="px-4 py-3 text-center">

                            @if($item->tanggal_bayar)

                            {{ \Carbon\Carbon::parse($item->tanggal_bayar)->format('d M Y H:i') }}

                            @else

                            -

                            @endif

                        </td>

                        <td class="px-4 py-3 text-center">

                            @if($item->status == 'pending')

                            <form action="{{ route('warga.iuran.bayar',$item->id) }}"
                                method="POST">

                                @csrf

                                <button
                                    type="submit"
                                    onclick="return confirm('Bayar iuran menggunakan saldo Anda?')"
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">

                                    Bayar

                                </button>

                            </form>

                            @else

                            <span class="text-green-600 font-semibold">
                                Selesai
                            </span>

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center py-10 text-gray-500">

                            Belum ada tagihan iuran.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection