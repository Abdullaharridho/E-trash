<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Laporan Pengeluaran</title>

<style>
body{
    font-family: Arial;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #000;
    padding:8px;
}

th{
    background:#f3f3f3;
}
</style>

</head>

<body onload="window.print()">

<h2 align="center">
    LAPORAN PENGELUARAN DANA
</h2>

<table>

<thead>

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Nama Transaksi</th>
    <th>Nominal</th>
    <th>Input Oleh</th>
</tr>

</thead>

<tbody>

@forelse($transaksi as $item)

<tr>

    <td>{{ $loop->iteration }}</td>

    <td>
        {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
    </td>

    <td>
        {{ $item->nama_transaksi }}
    </td>

    <td>
        Rp {{ number_format($item->nominal,0,',','.') }}
    </td>

    <td>
        {{ optional($item->user)->nama ?? 'System' }}
    </td>

</tr>

@empty

<tr>
    <td colspan="5" align="center">
        Tidak ada data
    </td>
</tr>

@endforelse

</tbody>

</table>

</body>
</html>