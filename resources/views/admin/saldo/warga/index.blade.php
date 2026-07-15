@extends('sideadmin')

@section('title', 'Total Saldo Warga')
@section('header', 'Saldo Warga')

@section('konten')

<div class="space-y-6">

    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 rounded-3xl p-6 text-white shadow-lg">

        <h1 class="text-3xl font-bold">
            Total Saldo Warga
        </h1>

        <p class="mt-2 text-green-100">
            Informasi seluruh saldo yang dimiliki warga.
        </p>

    </div>


    <!-- Card Total -->
    <div class="bg-white rounded-3xl shadow-lg p-6">

        <p class="text-gray-500">
            Total Saldo Seluruh Warga
        </p>

        <h2 class="text-4xl font-bold text-green-600 mt-2">
            Rp {{ number_format($totalSaldo, 0, ',', '.') }}
        </h2>

    </div>


    <!-- Tabel Saldo -->
    <div class="bg-white rounded-3xl shadow-lg overflow-hidden">


        <div class="p-6 border-b">

            <h2 class="text-xl font-bold text-gray-700">
                Daftar Saldo Warga
            </h2>

        </div>


        <div class="overflow-x-auto">


            <table class="w-full text-left">


                <thead class="bg-gray-100 text-gray-700">

                    <tr>
                        <th class="p-4">
                            No
                        </th>

                        <th class="p-4">
                            Nama Warga
                        </th>

                        <th class="p-4">
                            NIK
                        </th>

                        <th class="p-4">
                            Alamat
                        </th>

                        <th class="p-4 text-right">
                            Saldo
                        </th>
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

                        <td class="p-4 text-right font-bold text-green-600">
                            Rp {{ number_format($data->saldo?->saldo ?? 0, 0, ',', '.') }}
                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5"
                            class="p-6 text-center text-gray-500">

                            Data warga belum tersedia.

                        </td>

                    </tr>

                    @endforelse


                </tbody>

            </table>


        </div>


    </div>


</div>

@endsection