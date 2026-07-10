<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:11px;
            color:#333;
        }

        h1{
            text-align:center;
            margin:0;
            font-size:22px;
        }

        h2{
            text-align:center;
            margin:5px 0 15px;
            font-size:16px;
        }

        .info{
            margin-bottom:20px;
        }

        .info table{
            border:none;
            width:100%;
        }

        .info td{
            border:none;
            padding:3px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#16A34A;
            color:white;
            border:1px solid #000;
            padding:8px;
            text-align:center;
        }

        table td{
            border:1px solid #000;
            padding:6px;
        }

        .center{
            text-align:center;
        }

        .right{
            text-align:right;
        }

        .summary{

            margin-top:25px;

            width:40%;

            float:right;

        }

        .summary td{

            border:none;

            padding:4px;

        }

        .footer{

            clear: both;
            margin-top: 60px;
            width: 100%;

        }

        .footer td{

            border:none;

        }

    </style>

</head>

<body>

<h1>FRESHSTOCK</h1>

<h2>INVENTORY MANAGEMENT SYSTEM</h2>

<h2>LAPORAN TRANSAKSI BARANG</h2>

<div class="info">

<table>

<tr>

<td width="20%">Periode</td>

<td width="2%">:</td>

<td>

@if(request('tanggal_awal') && request('tanggal_akhir'))

{{ request('tanggal_awal') }} s/d {{ request('tanggal_akhir') }}

@else

Semua Data

@endif

</td>

</tr>

<tr>

<td>Tanggal Cetak</td>

<td>:</td>

<td>{{ now()->format('d F Y H:i') }}</td>

</tr>

<tr>

<td>Dicetak Oleh</td>

<td>:</td>

<td>{{ session('user') }}</td>

</tr>

</table>

</div>

<table>

<thead>

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Nama Barang</th>

<th>Jenis</th>

<th>Jumlah</th>

<th>Keterangan</th>

</tr>

</thead>

<tbody>

@php

$no=1;

$masuk=0;

$keluar=0;

$qtyMasuk=0;

$qtyKeluar=0;

@endphp

@foreach($transaksis as $t)

@if($t->jenis_transaksi=="masuk")

@php

$masuk++;

$qtyMasuk+=$t->jumlah;

@endphp

@else

@php

$keluar++;

$qtyKeluar+=$t->jumlah;

@endphp

@endif

<tr>

<td class="center">{{ $no++ }}</td>

<td class="center">{{ $t->tanggal->format('d-m-Y') }}</td>

<td>{{ $t->barang->nama }}</td>

<td class="center">{{ ucfirst($t->jenis_transaksi) }}</td>

<td class="center">{{ $t->jumlah }}</td>

<td>{{ $t->keterangan }}</td>

</tr>

@endforeach

</tbody>

</table>

<table class="summary">

<tr>

<td>Total Transaksi</td>

<td>: {{ $transaksis->count() }}</td>

</tr>

<tr>

<td>Barang Masuk</td>

<td>: {{ $masuk }}</td>

</tr>

<tr>

<td>Barang Keluar</td>

<td>: {{ $keluar }}</td>

</tr>

<tr>

<td>Total Qty Masuk</td>

<td>: {{ $qtyMasuk }}</td>

</tr>

<tr>

<td>Total Qty Keluar</td>

<td>: {{ $qtyKeluar }}</td>

</tr>

</table>

<table class="footer">

<tr>

<td width="60%"></td>

<td class="center">

Mengetahui,

<br><br><br><br>

<b>{{ session('user') }}</b>

</td>

</tr>

</table>

</body>

</html>