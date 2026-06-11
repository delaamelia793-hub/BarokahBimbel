<!DOCTYPE html>
<html>
<head>
    <title>Laporan Cuti</title>
    <style>
        body { font-family: sans-serif; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            font-size: 12px;
        }

        th {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<h3>Laporan Cuti Bulan {{ $bulan ?? '-' }}</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID Cuti</th>
            <th>Nama Tentor</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Alasan</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($cuti as $i => $c)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $c->id_cuti }}</td>
            <td>{{ $c->tentor->nama_tentor }}</td>
            <td>{{ $c->tanggal_mulai }}</td>
            <td>{{ $c->tanggal_selesai }}</td>
            <td>{{ $c->alasan }}</td>
            <td>{{ ucfirst($c->status) }}</td>
        </tr>
        @endforeach
    </tbody>

</table>

</body>
</html>