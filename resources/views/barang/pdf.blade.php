<!DOCTYPE html>
<html>

<head>

    <title>Laporan Barang</title>

    <style>

        body{
            font-family: Arial;
            font-size:12px;
        }

        table{

            width:100%;
            border-collapse:collapse;

        }

        table,th,td{

            border:1px solid black;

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

<h2>LAPORAN DATA BARANG</h2>

<table>

<thead>

<tr>

<th>No</th>

<th>Kode</th>

<th>Nama Barang</th>

<th>Kategori</th>

<th>Supplier</th>

<th>Stok</th>

<th>Harga</th>

<th>Satuan</th>

</tr>

</thead>

<tbody>

@foreach($barang as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->kode_barang }}</td>

<td>{{ $item->nama_barang }}</td>

<td>{{ $item->kategori->nama_kategori }}</td>

<td>{{ $item->supplier->nama_supplier }}</td>

<td>{{ $item->stok }}</td>

<td>Rp {{ number_format($item->harga,0,',','.') }}</td>

<td>{{ $item->satuan }}</td>

</tr>

@endforeach

</tbody>

</table>

</body>

</html>