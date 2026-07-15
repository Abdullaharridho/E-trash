@extends('sideadmin')

@section('title','Detail Iuran')
@section('header','Detail Iuran')

@section('konten')

<div class="space-y-6">


<div class="bg-white rounded-2xl shadow p-6">

    <h2 class="text-2xl font-bold mb-4">
        {{ $iuran->nama_iuran }}
    </h2>

    <div class="grid md:grid-cols-2 gap-4">

        <div>
            <p class="text-gray-500">Nominal</p>
            <p class="font-semibold">
                Rp {{ number_format($iuran->nominal,0,',','.') }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Status</p>
            <p class="font-semibold">
                {{ ucfirst($iuran->status) }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Tanggal Mulai</p>
            <p>
                {{ \Carbon\Carbon::parse($iuran->tanggal_mulai)->format('d M Y') }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Jatuh Tempo</p>
            <p>
                {{ \Carbon\Carbon::parse($iuran->tanggal_jatuh_tempo)->format('d M Y') }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Dibuat Oleh</p>
            <p>
                {{ $iuran->pengurus->nama }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Keterangan</p>
            <p>
                {{ $iuran->keterangan ?? '-' }}
            </p>
        </div>

    </div>

</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <div class="p-6 border-b">

        <h2 class="text-xl font-bold">
            Data Pembayaran Iuran
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>

                    <th class="px-4 py-3 text-left">
                        No
                    </th>

                    <th class="px-4 py-3 text-left">
                        Nama
                    </th>

                    <th class="px-4 py-3 text-left">
                        Role
                    </th>

                    <th class="px-4 py-3 text-left">
                        Nominal
                    </th>

                    <th class="px-4 py-3 text-center">
                        Status
                    </th>

                    <th class="px-4 py-3 text-center">
                        Tanggal Bayar
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($iuran->pembayaran as $item)

                <tr class="border-t">

                    <td class="px-4 py-3">
                        {{ $loop->iteration }}
                    </td>

                    <td class="px-4 py-3">
                        {{ $item->user->nama }}
                    </td>

                    <td class="px-4 py-3">
                        {{ ucfirst($item->user->role) }}
                    </td>

                    <td class="px-4 py-3">
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>

                    <td class="px-4 py-3 text-center">

                        @if($item->status == 'lunas')

                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                            Lunas
                        </span>

                        @else

                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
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

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center py-6 text-gray-500">

                        Belum ada data pembayaran.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
```

</div>

@endsection
