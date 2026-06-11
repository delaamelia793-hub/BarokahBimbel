@extends('layouts.app')
@section('title', 'Gaji Tentor')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    background-color:#EDECFF !important;
}

.container{
    background-color:white;
    padding:20px;
    border-radius:10px;
}

h1{
    font-weight:bold;
    color:black;
}

.table{
    border-collapse:collapse;
    width:100%;
}

.table th,
.table td{
    border:1px solid #ccc;
    padding:10px;
    text-align:center;
    vertical-align:middle;
    font-size:14px;
}

.table thead th{
    background-color:#9288BC;
    color:white;
}

.alert-success{
    background-color:#cce5b6;
    border-radius:8px;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #a5cf91;
    color:#173c1d;
    font-weight:bold;
}

.alert-danger{
    background-color:#f8d7da;
    border-radius:8px;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #f5c2c7;
    color:#842029;
    font-weight:bold;
}

.filter-wrapper{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    margin-top:10px;
    align-items:center;
}

.filter-card{
    display:flex;
    align-items:center;
    gap:8px;
    background:#f8f9fa;
    padding:10px;
    border-radius:8px;
}

.filter-card input,
.filter-card select{
    min-width:120px;
}

.filter-card button{
    white-space:nowrap;
}

.filter-pdf{
    background:#ffeaea;
}

.filter-bayar{
    background:#e8fff1;
}

.btn-bayar-semua{
    background:#1dbf73;
    border:none;
    color:white;
    font-weight:bold;
}

.btn-bayar-semua:hover{
    background:#17a765;
    color:white;
}

.badge-menunggu{
    background:#ffc107;
    color:black;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.badge-dibayar{
    background:#20c997;
    color:white;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.badge-diterima{
    background:#0d6efd;
    color:white;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.pagination{
    margin-bottom:0;
}

.page-link{
    color:#9288BC;
}

.page-item.active .page-link{
    background-color:#9288BC;
    border-color:#9288BC;
}
</style>
@endsection


@section('content')

<div class="container">

    <div class="mb-4">
        <h1><strong>Manajemen Gaji Tentor</strong></h1>

        {{-- FILTER AREA --}}
        <div class="filter-wrapper">

            {{-- FILTER BULAN & TAHUN --}}
            <form method="GET" class="filter-card">

                <select name="bulan" class="form-control">
                    @foreach(range(1,12) as $m)
                        <option value="{{ sprintf('%02d',$m) }}"
                            {{ $bulan == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endforeach
                </select>

                <input type="number"
                       name="tahun"
                       class="form-control"
                       value="{{ $tahun }}">

                <button class="btn btn-primary">
                    <i class="fa fa-calendar"></i>
                </button>
            </form>


            {{-- SEARCH --}}
            <form method="GET" class="filter-card">

                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari tentor..."
                       value="{{ request('search') }}">

                <button class="btn btn-primary">
                    <i class="fa fa-search"></i>
                </button>
            </form>


            {{-- PDF --}}
            <form action="{{ route('gaji.pdf') }}"
                  method="GET"
                  class="filter-card filter-pdf">

                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">

                <button class="btn btn-danger">
                    <i class="fa fa-file-pdf"></i> PDF
                </button>
            </form>


            {{-- BAYAR SEMUA --}}
            @if(auth()->user()->role == 'kepala')

            <form action="{{ route('gaji.bayarSemua') }}"
                  method="POST"
                  class="filter-card filter-bayar">

                @csrf

                <input type="hidden" name="bulan" value="{{ $bulan }}">
                <input type="hidden" name="tahun" value="{{ $tahun }}">

                <button type="submit"
                        class="btn btn-bayar-semua"
                        onclick="return confirm('Bayar semua gaji bulan ini?')">

                    <i class="fas fa-money-check-alt"></i>
                    Bayar Semua
                </button>
            </form>

            @endif

        </div>
    </div>


    {{-- ALERT --}}
    @if(session('success'))
        <div id="success-alert"
             class="alert alert-success d-flex justify-content-between align-items-center">

            <span>{{ session('success') }}</span>

            <button onclick="document.getElementById('success-alert').remove()"
                    style="background:none;border:none;font-size:20px;font-weight:bold;">
                &times;
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif


    {{-- TABLE --}}
    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Tentor</th>
                    <th>Total Hadir</th>
                    <th>Total Gaji</th>
                    <th>Status</th>
                    <th>Tanggal Bayar</th>
                    <th>Tanggal Konfirmasi</th>
                    <th width="230">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($gaji as $g)

                <tr>

                    {{-- NO --}}
                    <td>
                        {{ ($gaji->currentPage() - 1) * $gaji->perPage() + $loop->iteration }}
                    </td>

                    {{-- NAMA --}}
                    <td>
                        <strong>{{ $g->tentor->nama_tentor }}</strong>
                    </td>


                    {{-- TOTAL HADIR --}}
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $g->total_hadir }} Sesi
                        </span>
                    </td>


                    {{-- TOTAL GAJI --}}
                    <td>
                        <strong>
                            Rp {{ number_format($g->total_gaji,0,',','.') }}
                        </strong>
                    </td>


                    {{-- STATUS --}}
                    <td>

                        @if($g->status_pembayaran == 'menunggu')

                            <span class="badge-menunggu">
                                Menunggu
                            </span>

                        @elseif($g->status_pembayaran == 'dibayar')

                            <span class="badge-dibayar">
                                Dibayar
                            </span>

                        @elseif($g->status_pembayaran == 'diterima')

                            <span class="badge-diterima">
                                Diterima
                            </span>

                        @endif

                    </td>


                    {{-- TANGGAL BAYAR --}}
                    <td>

                        @if($g->tanggal_bayar)

                            <small class="text-success fw-bold">
                                {{ \Carbon\Carbon::parse($g->tanggal_bayar)->format('d M Y') }}
                            </small>

                        @else

                            <small class="text-muted">-</small>

                        @endif

                    </td>


                    {{-- TANGGAL KONFIRMASI --}}
                    <td>

                        @if($g->tanggal_diterima)

                            <small class="text-primary fw-bold">
                                {{ \Carbon\Carbon::parse($g->tanggal_diterima)->format('d M Y H:i') }}
                            </small>

                        @else

                            <small class="text-muted">Belum dikonfirmasi</small>

                        @endif

                    </td>


                    {{-- AKSI --}}
                    <td>

                        {{-- SLIP --}}
                        <a href="{{ route('gaji.slip', $g->id_gaji) }}"
                           class="btn btn-primary btn-sm mb-1">

                            Slip
                        </a>
                </tr>

                @empty

                <tr>
                    <td colspan="8" class="text-center">
                        Data gaji belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>
    @if($gaji->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $gaji->links('pagination::bootstrap-5') }}
    </div>
    @endif

</div>


{{-- AUTO HILANG ALERT --}}
<script>

setTimeout(() => {

    let el = document.getElementById('success-alert');

    if(el){
        el.remove();
    }

}, 5000);

</script>

@endsection