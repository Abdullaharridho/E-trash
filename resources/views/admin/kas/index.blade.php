@extends('sideadmin')

@section('title','Kas')
@section('header','Data Kas')

@section('konten')

<!-- SUMMARY CARDS -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <!-- PEMASUKAN -->
    <div class="bg-white p-5 rounded-2xl shadow hover:scale-[1.02] transition">

        <p class="text-slate-500">Total Pemasukan</p>
        <h1 class="text-2xl font-bold text-green-600">
            Rp {{ number_format($totalMasuk,0,',','.') }}
        </h1>

    </div>

    <!-- PENGELUARAN -->
    <div class="bg-white p-5 rounded-2xl shadow hover:scale-[1.02] transition">

        <p class="text-slate-500">Total Pengeluaran</p>
        <h1 class="text-2xl font-bold text-red-500">
            Rp {{ number_format($totalKeluar,0,',','.') }}
        </h1>

    </div>

    <!-- SALDO -->
    <div class="bg-white p-5 rounded-2xl shadow hover:scale-[1.02] transition">

        <p class="text-slate-500">Saldo Kas</p>
        <h1 class="text-2xl font-bold text-blue-600">
            Rp {{ number_format($saldo,0,',','.') }}
        </h1>

    </div>

</div>

<!-- TABLE -->
<div class="bg-white rounded-2xl shadow overflow-hidden">

    <div class="overflow-x-auto">

        <table class="w-full text-sm">

            <thead class="bg-slate-100 text-slate-700">
                <tr>
                    <th class="p-4">Jenis</th>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Nominal</th>
                    <th class="p-4">User</th>
                    <th class="p-4">Keterangan</th>
                </tr>
            </thead>

            <tbody>

                @forelse($kas as $item)

                <tr class="border-t hover:bg-slate-50 transition">

                    <!-- JENIS -->
                    <td class="p-4">
                        @if($item->jenis == 'masuk')
                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-600">
                                Masuk
                            </span>
                        @else
                            <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-600">
                                Keluar
                            </span>
                        @endif
                    </td>

                    <!-- NAMA -->
                    <td class="p-4 font-medium text-slate-800">
                        {{ $item->nama }}
                    </td>

                    <!-- NOMINAL -->
                    <td class="p-4 font-semibold
                        {{ $item->jenis == 'masuk' ? 'text-green-600' : 'text-red-500' }}">
                        Rp {{ number_format($item->nominal,0,',','.') }}
                    </td>

                    <!-- USER -->
                    <td class="p-4 text-slate-600">
                        {{ $item->user->nama ?? $item->user->name ?? '-' }}
                    </td>

                    <!-- KETERANGAN -->
                    <td class="p-4 text-slate-500">
                        {{ $item->keterangan ?? '-' }}
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5" class="text-center p-6 text-slate-500">
                        Data kas belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection