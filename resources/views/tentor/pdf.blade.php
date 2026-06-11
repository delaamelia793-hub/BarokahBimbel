<!DOCTYPE html>
<html>
<head>
    <title>Laporan Tentor</title>
    <style>
        body { font-family: sans-serif; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid black; padding:8px; text-align:center; }
        th { background:#eee; }
    </style>
</head>
<body>

<h2 style="text-align:center;">LAPORAN DATA TENTOR</h2>
<p>Tanggal: {{ date('d-m-Y') }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tentor as $t)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $t->nama_tentor }}</td>
            <td>{{ $t->no_hp }}</td>
            <td>{{ $t->alamat }}</td>
            <td>{{ $t->status_tentor }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>