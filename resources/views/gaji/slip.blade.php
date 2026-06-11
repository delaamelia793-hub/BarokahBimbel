<!DOCTYPE html>
<html>
<head>
    <title>Slip Gaji</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        .container {
            padding: 20px;
        }
        h2, h4 {
            text-align: center;
            margin: 0;
        }
        .logo {
            text-align: center;
            margin-bottom: 10px;
        }
        .info-table td {
            padding: 6px;
        }
        .table-detail {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table-detail th,
        .table-detail td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        .total {
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- LOGO -->
    <div class="logo">
        <img src="{{ public_path('images/logo.png') }}" width="70">
    </div>

    <h2>SLIP GAJI TENTOR</h2>
    <h4>
        {{ date('F', mktime(0,0,0,$gaji->bulan,1)) }} {{ $gaji->tahun }}
    </h4>

    <!-- DATA UTAMA -->
    <table class="info-table" width="100%">
        <tr>
            <td width="150">Nama</td>
            <td>: {{ $gaji->tentor->nama_tentor }}</td>
        </tr>
        <tr>
            <td>Total Hadir</td>
            <td>: {{ $totalHadir }} Sesi</td>
        </tr>
    </table>

    <hr>

    <!-- RINCIAN PERTEMUAN -->
    <h4>Rincian Pertemuan</h4>

    <table class="table-detail">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kelas</th>
                <th>Tarif</th>
            </tr>
        </thead>
        <tbody>
            @forelse($detail as $i => $d)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($d->tanggal)->format('d-m-Y') }}</td>
                <td>{{ $d->jadwal->kelas->nama_kelas ?? '-' }}</td>
                <td>
                    Rp {{ number_format($d->jadwal->kelas->tarif_per_hadir ?? 0, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

    <!-- TOTAL -->
    <table width="100%">
        <tr>
            <td width="150">Total Gaji</td>
            <td class="total">
                : Rp {{ number_format($totalGaji, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Status</td>
            <td>: {{ strtoupper($gaji->status_pembayaran) }}</td>
        </tr>

        <tr>
            <td>Tanggal Bayar</td>
            <td>:
                {{ $gaji->tanggal_bayar
                    ? \Carbon\Carbon::parse($gaji->tanggal_bayar)->format('d M Y')
                    : '-' }}
            </td>
        </tr>
    </table>

    <!-- TANDA TANGAN -->
    <div class="footer">
        <p>Disetujui oleh,</p>
        <br><br>
        <p><strong>Kepala Bimbel</strong></p>
    </div>

</div>

</body>
</html>