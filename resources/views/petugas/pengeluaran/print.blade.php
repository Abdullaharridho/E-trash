<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        Laporan Pengeluaran Perum
    </title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        @media print {

            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

        }

    </style>

</head>

<body class="bg-white text-gray-900 p-8"
      onload="window.print()">


<!-- Header -->
<div class="text-center border-b-2 border-black pb-4">

    <h1 class="text-2xl font-bold uppercase">
        Laporan Pengeluaran Perumahan
    </h1>

    <p class="text-sm mt-2">
        Laporan penggunaan dana operasional lingkungan
    </p>

</div>


<!-- Informasi Cetak -->
<div class="flex justify-between mt-6 text-sm">

    <div>

        <p>
            Tanggal Cetak:
            <span class="font-semibold">
                {{ date('d F Y') }}
            </span>
        </p>

    </div>

    <div>

        <p>
            Total Data:
            <span class="font-semibold">
                {{ $transaksi->count() }} Data
            </span>
        </p>

    </div>

</div>


<!-- Tabel -->
<div class="mt-5">

    <table class="w-full border border-black text-sm">

        <thead>

            <tr class="bg-gray-200">

                <th class="border border-black p-2">
                    No
                </th>

                <th class="border border-black p-2">
                    Tanggal
                </th>

                <th class="border border-black p-2">
                    Nama Transaksi
                </th>

                <th class="border border-black p-2">
                    Sumber Dana
                </th>

                <th class="border border-black p-2 text-right">
                    Nominal
                </th>

                <th class="border border-black p-2">
                    Petugas/Pengurus
                </th>

            </tr>

        </thead>


        <tbody>

            @php
                $total = 0;
            @endphp


            @foreach($transaksi as $item)

                @php
                    $total += $item->nominal;
                @endphp


                <tr>

                    <td class="border border-black p-2 text-center">
                        {{ $loop->iteration }}
                    </td>


                    <td class="border border-black p-2 text-center">

                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}

                    </td>


                    <td class="border border-black p-2">

                        {{ $item->nama_transaksi }}

                    </td>


                    <td class="border border-black p-2 text-center">

                        @if($item->sumber_dana == 'hibah')

                            Dana Hibah

                        @else

                            Dana Kas

                        @endif

                    </td>


                    <td class="border border-black p-2 text-right">

                        Rp {{ number_format($item->nominal, 0, ',', '.') }}

                    </td>


                    <td class="border border-black p-2">

                        {{ $item->user->nama }}

                    </td>

                </tr>

            @endforeach


            <!-- Total -->
            <tr class="font-bold bg-gray-100">

                <td colspan="4"
                    class="border border-black p-2 text-center">

                    TOTAL PENGELUARAN

                </td>


                <td class="border border-black p-2 text-right">

                    Rp {{ number_format($total, 0, ',', '.') }}

                </td>


                <td class="border border-black">

                </td>

            </tr>

        </tbody>

    </table>

</div>


<!-- Tanda tangan -->
<div class="flex justify-end mt-16">

    <div class="text-center">

        <p>
            Mengetahui,
        </p>

        <p>
            Pengurus Perumahan
        </p>


        <div class="h-20">

        </div>


        <p class="font-semibold underline">
            ................................
        </p>

    </div>

</div>


</body>

</html>