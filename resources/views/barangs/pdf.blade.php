<!DOCTYPE html>
<html>

<head>

    <title>Data Barang</title>

    <style>

        body{

            font-family: Arial;

            font-size:12px;

        }

        table{

            width:100%;

            border-collapse:collapse;

        }

        table, th, td{

            border:1px solid black;

        }

        th{

            background:#eeeeee;

        }

        th,td{

            padding:8px;

            text-align:left;

        }

        h2{

            text-align:center;

        }

    </style>

</head>

<body>

<h2>Data Barang</h2>

<table>

    <thead>

        <tr>

            <th>No</th>

            <th>Nama Barang</th>

            <th>Harga</th>

            <th>Stok</th>

        </tr>

    </thead>

    <tbody>

    @foreach($barangs as $barang)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>{{ $barang->nama_barang }}</td>

            <td>Rp {{ number_format($barang->harga,0,',','.') }}</td>

            <td>{{ $barang->stok }}</td>

        </tr>

    @endforeach

    </tbody>

</table>

</body>

</html>