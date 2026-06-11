<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi</title>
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

<h3>Laporan Absensi Bulan {{ $bulan }}</h3>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Jam Masuk</th>
            <th>Nama Tentor</th>
            <th>Kelas</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($absensi as $i => $a)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $a->tanggal }}</td>
            <td>{{ $a->jam_masuk }}</td>
            <td>{{ $a->tentor->nama_tentor }}</td>
            <td>{{ $a->jadwal->kelas->nama_kelas }}</td>
            <td>{{ $a->status }}</td>
        </tr>
        @endforeach
    </tbody>

</table>

</body>
</html>