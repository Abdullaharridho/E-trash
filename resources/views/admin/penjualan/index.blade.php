@extends('sideadmin')

@section('konten')

<div class="min-h-screen bg-slate-50 transition duration-300 p-6">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Penjualan Sampah Pengurus
            </h1>

            <p class="text-slate-500">
                Kelola penjualan dengan cepat
            </p>
        </div>

        <a
            href="{{ route('penjualan_pengurus.create') }}"
            class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow">

            + Tambah

        </a>

    </div>


    
    <div class="bg-white rounded-3xl overflow-hidden shadow">

        <div class="p-6 border-b border-slate-200">

            <h2 class="font-semibold text-slate-800">

                Riwayat Penjualan

            </h2>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="bg-slate-100 text-slate-700">

                        <th class="p-4">No</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Berat</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Pengiriman</th>
                        <th class="p-4">Pengambilan</th>
                        <th class="p-4">Pencairan</th>
                        <th class="p-4">Aksi</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($penjualan as $item)

                    <tr class="border-t hover:bg-slate-50 transition">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            {{ \Carbon\Carbon::parse($item->tanggal_jual)->format('d M Y') }}
                        </td>

                        <td class="p-4">
                            {{ number_format($item->total_berat, 2) }} Kg
                        </td>

                        <td class="p-4 font-semibold">
                            Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                        </td>

                        <td class="p-4">

                            <span class="
                                px-3 py-1 rounded-full text-xs
                                {{ $item->tipe_pengiriman == 'diantar'
                                    ? 'bg-cyan-100 text-cyan-700'
                                    : 'bg-blue-100 text-blue-700'
                                }}">

                                {{ $item->tipe_pengiriman == 'diantar' ? 'Diantar' : 'Dijemput' }}

                            </span>

                        </td>

                        <td class="p-4">

                            <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                Selesai
                            </span>

                        </td>

                        <td class="p-4">

                            <span class="
                                px-3 py-1 rounded-full text-xs
                                {{
                                    $item->status_pencairan == 'pending'
                                    ? 'bg-orange-100 text-orange-700'
                                    : (
                                        $item->status_pencairan == 'disetujui'
                                        ? 'bg-blue-100 text-blue-700'
                                        : (
                                            $item->status_pencairan == 'ditolak'
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-green-100 text-green-700'
                                        )
                                    )
                                }}">

                                {{
                                    $item->status_pencairan == 'pending'
                                    ? 'Menunggu Pencairan'
                                    : (
                                        $item->status_pencairan == 'disetujui'
                                        ? 'Disetujui'
                                        : (
                                            $item->status_pencairan == 'ditolak'
                                            ? 'Ditolak'
                                            : 'Sudah Dicairkan'
                                        )
                                    )
                                }}

                            </span>

                        </td>

                        <td class="p-4">

                            <div class="flex gap-2 justify-center">

                                @if($item->status_pencairan == 'pending')

                                    <a
                                        href="{{ route('penjualan_pengurus.edit', $item->id) }}"
                                        class="px-3 py-2 rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white">

                                        Edit

                                    </a>

                                    <form
                                        action="{{ route('penjualan_pengurus.destroy', $item->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                                            class="px-3 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white">

                                            Hapus

                                        </button>

                                    </form>

                                @else

                                    <button
                                        disabled
                                        class="px-3 py-2 rounded-lg bg-slate-400 text-white cursor-not-allowed">

                                        Terkunci

                                    </button>

                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="8" class="p-20 text-center text-slate-400">

                            Belum ada data penjualan

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection