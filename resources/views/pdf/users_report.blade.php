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

<h2>LAPORAN DATA PENGGUNA</h2>

<div class="info">

<table>

<tr>

<td width="20%">Tanggal Cetak</td>

<td width="2%">:</td>

<td>{{ now()->format('d F Y H:i') }}</td>

</tr>

<tr>

<td>Dicetak Oleh</td>

<td>:</td>

<td>{{ session('user') }}</td>

</tr>

<tr>

<td>Total Pengguna</td>

<td>:</td>

<td>{{ $users->count() }}</td>

</tr>

</table>

</div>

<table>

<thead>

<tr>

<th>No</th>

<th>Nama</th>

<th>Email</th>

<th>Peran</th>

<th>Status</th>

<th>Tanggal Dibuat</th>

</tr>

</thead>

<tbody>

@php $no = 1; @endphp

@foreach($users as $user)

<tr>

<td class="center">{{ $no++ }}</td>

<td>{{ $user->name }}</td>

<td>{{ $user->email }}</td>

<td class="center">{{ ucfirst($user->role) }}</td>

<td class="center">{{ $user->status ? 'Aktif' : 'Tidak Aktif' }}</td>

<td class="center">{{ $user->created_at->format('d-m-Y H:i') }}</td>

</tr>

@endforeach

</tbody>

</table>

<table class="summary">

<tr>

<td>Total Pengguna</td>

<td>: {{ $users->count() }}</td>

</tr>

<tr>

<td>Admin</td>

<td>: {{ $users->where('role', 'admin')->count() }}</td>

</tr>

<tr>

<td>Staf</td>

<td>: {{ $users->where('role', 'staff')->count() }}</td>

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
