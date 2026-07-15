@extends('sidepetugas')

@section('title','Pengeluaran Perum')
@section('header','Pengeluaran Perum')

@section('konten')

<div class="space-y-6">

    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Data Pengeluaran Perum
            </h1>

            <p class="text-slate-500 mt-2">
                Catatan penggunaan dana hibah untuk kebutuhan lingkungan.
            </p>

        </div>

        <div class="flex gap-3">

            <a href="{{ route('petugas-pengeluaran.print') }}"
               target="_blank"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

                <i class="fas fa-print mr-2"></i>
                Print

            </a>

            <a href="{{ route('petugas-pengeluaran.tambah') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-xl">

                <i class="fas fa-plus mr-2"></i>
                Tambah

            </a>

        </div>

    </div>



    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="p-4 text-left">No</th>
                        <th class="p-4 text-left">Tanggal</th>
                        <th class="p-4 text-left">Transaksi</th>
                        <th class="p-4 text-left">Nominal</th>
                        <th class="p-4 text-left">Input Oleh</th>
                        <th class="p-4 text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($transaksi as $item)

                    <tr class="border-b">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>

                        <td class="p-4">
                            {{ $item->nama_transaksi }}
                        </td>

                        <td class="p-4 font-semibold text-red-600">
                            Rp {{ number_format($item->nominal,0,',','.') }}
                        </td>

                        <td class="p-4">
                            {{ $item->user->nama }}
                        </td>

                        <td class="p-4">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('petugas-pengeluaran.edit',$item->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg">

                                    <i class="fas fa-pen"></i>

                                </a>

                                <form action="{{ route('petugas-pengeluaran.hapus',$item->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Hapus data ini?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6"
                            class="text-center p-8 text-gray-500">

                            Belum ada data pengeluaran.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection