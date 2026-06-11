<!DOCTYPE html>
<html>
<head>
    <title>Laporan Gaji</title>
    <style>
        body {
            font-family: sans-serif;
        }

        h3 {
            text-align: center;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            margin-bottom: 15px;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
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

        .text-left {
            text-align: left;
        }

        .total {
            font-weight: bold;
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h3>LAPORAN GAJI TENTOR</h3>

<div class="periode">
    Bulan {{ date('F', mktime(0,0,0,$bulan,1)) }} Tahun {{ $tahun }}
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Tentor</th>
            <th>Total Hadir</th>
            <th>Total Gaji</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>

        @php $grandTotal = 0; @endphp

        @foreach($gaji as $i => $g)
        <tr>
            <td>{{ $i+1 }}</td>

            <td class="text-left">
                {{ $g->tentor->nama_tentor }}
            </td>

            <td>{{ $g->total_hadir }}</td>

            <td>
                Rp {{ number_format($g->total_gaji,0,',','.') }}
            </td>

            <td>
                {{ strtoupper($g->status_pembayaran) }}
            </td>
        </tr>

        @php $grandTotal += $g->total_gaji; @endphp

        @endforeach

        {{-- TOTAL --}}
        <tr class="total">
            <td colspan="3">TOTAL</td>
            <td colspan="2">
                Rp {{ number_format($grandTotal,0,',','.') }}
            </td>
        </tr>

    </tbody>
</table>

<br><br>

{{-- TANDA TANGAN --}}
<table width="100%" style="border:none;">
    <tr style="border:none;">
        <td style="border:none;"></td>
        <td style="border:none; text-align:center;">
            <p>Mengetahui,</p>
            <br><br><br>
            <p><strong>Kepala Bimbel</strong></p>
        </td>
    </tr>
</table>

</body>
</html>