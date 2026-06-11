@extends('layouts.app')
@section('title', 'Verifikasi Absensi')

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

.img-bukti{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
    border:1px solid #ccc;
}

.img-bukti:hover{
    transform:scale(1.05);
}

.modal-body img{
    width:100%;
    border-radius:12px;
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

/* FILTER UI */
.filter-wrapper{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    margin-top:10px;
}

.filter-card{
    display:flex;
    align-items:center;
    gap:8px;
    background:#f8f9fa;
    padding:10px;
    border-radius:8px;
}

.filter-card input{
    min-width:160px;
}

.filter-card button{
    white-space:nowrap;
}

.filter-pdf{
    background:#ffeaea;
}

.catatan-box{
    max-width:200px;
    white-space:normal;
    word-break:break-word;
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

        <h1>
            <strong>Validasi Absensi Tentor</strong>
        </h1>

        <div class="filter-wrapper">

            {{-- FILTER TANGGAL --}}
            <form action="{{ route('absensi.index') }}"
                  method="GET"
                  class="filter-card">

                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ $tanggal }}">

                <button class="btn btn-primary">

                    <i class="fa fa-calendar"></i>
                    Filter

                </button>

            </form>

            {{-- SEARCH --}}
            <form method="GET"
                  class="filter-card">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari tentor / kelas..."
                       value="{{ request('search') }}">

                <button class="btn btn-primary">

                    <i class="fa fa-search"></i>

                </button>

            </form>

            {{-- PDF --}}
            <form action="{{ route('absensi.pdf') }}"
                  method="GET"
                  class="filter-card filter-pdf">

                <input type="month"
                       name="bulan"
                       class="form-control">

                <button class="btn btn-danger">

                    <i class="fa fa-file-pdf"></i>
                    PDF

                </button>

            </form>

        </div>

    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))

    <div id="success-alert"
         class="alert alert-success d-flex justify-content-between align-items-center">

        <span>
            {{ session('success') }}
        </span>

        <button type="button"
                onclick="document.getElementById('success-alert').remove()"
                style="background:none;border:none;font-size:20px;font-weight:bold;">

            &times;

        </button>

    </div>

    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Jam Masuk</th>
                    <th>Nama Tentor</th>
                    <th>Kelas</th>

                    <th>Foto Bukti</th>
                    <th>Foto Kegiatan</th>

                    <th>Catatan</th>

                    <th>Status Lokasi</th>
                    <th>Status</th>

                    @if(auth()->user()->role == 'admin')
                        <th width="200">Aksi</th>
                    @endif

                </tr>

            </thead>

            <tbody>

                @forelse($absensi as $a)

                <tr>
                    <td>
                        {{ ($absensi->currentPage() - 1) * $absensi->perPage() + $loop->iteration }}
                    </td>
                    {{-- JAM --}}
                    <td>
                        <strong>
                            {{ $a->jam_masuk }}
                        </strong>
                    </td>

                    {{-- NAMA TENTOR --}}
                    <td>
                        {{ $a->tentor->nama_tentor }}
                    </td>

                    {{-- KELAS --}}
                    <td>
                        {{ $a->jadwal->kelas->nama_kelas }}
                    </td>

                    {{-- FOTO BUKTI --}}
                    <td>

                        @if($a->foto_bukti)

                            <img src="{{ asset('foto_absensi/' . $a->foto_bukti) }}"
                                 class="img-bukti"
                                 data-bs-toggle="modal"
                                 data-bs-target="#modalFoto{{ $a->id_absensi }}">

                            {{-- MODAL FOTO --}}
                            <div class="modal fade"
                                 id="modalFoto{{ $a->id_absensi }}"
                                 tabindex="-1"
                                 aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered modal-lg">

                                    <div class="modal-content border-0 rounded-4">

                                        <div class="modal-header">

                                            <h5 class="modal-title">
                                                Foto Bukti Absensi
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                            </button>

                                        </div>

                                        <div class="modal-body text-center">

                                            <img src="{{ asset('foto_absensi/' . $a->foto_bukti) }}"
                                                 class="img-fluid rounded-3"
                                                 style="max-height:80vh; object-fit:contain;">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @else

                            <span class="text-muted">
                                Tidak ada
                            </span>

                        @endif

                    </td>

                    {{-- FOTO KEGIATAN --}}
                    <td>

                        @if($a->foto_kegiatan)

                            <img src="{{ asset('foto_kegiatan/' . $a->foto_kegiatan) }}"
                                 class="img-bukti"
                                 data-bs-toggle="modal"
                                 data-bs-target="#modalKegiatan{{ $a->id_absensi }}">

                            {{-- MODAL FOTO KEGIATAN --}}
                            <div class="modal fade"
                                 id="modalKegiatan{{ $a->id_absensi }}"
                                 tabindex="-1"
                                 aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered modal-lg">

                                    <div class="modal-content border-0 rounded-4">

                                        <div class="modal-header">

                                            <h5 class="modal-title">
                                                Foto Kegiatan
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                            </button>

                                        </div>

                                        <div class="modal-body text-center">

                                            <img src="{{ asset('foto_kegiatan/' . $a->foto_kegiatan) }}"
                                                 class="img-fluid rounded-3"
                                                 style="max-height:80vh; object-fit:contain;">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @else

                            <span class="text-muted">
                                Tidak ada
                            </span>

                        @endif

                    </td>

                    {{-- CATATAN --}}
                    <td class="catatan-box">

                        @if($a->catatan)

                            {{ $a->catatan }}

                        @else

                            <span class="text-muted">
                                Tidak ada catatan
                            </span>

                        @endif

                    </td>

                    {{-- STATUS LOKASI --}}
                    <td>

                        @if($a->status_lokasi == 'sesuai')

                            <span class="badge bg-success">

                                <i class="fa fa-location-dot"></i>
                                Sesuai

                            </span>

                            <br>

                            <small>
                                {{ $a->jarak }} meter
                            </small>

                        @else

                            <span class="badge bg-danger">

                                <i class="fa fa-location-crosshairs"></i>
                                Diluar Area

                            </span>

                            <br>

                            <small>
                                {{ $a->jarak }} meter
                            </small>

                        @endif

                    </td>

                    {{-- STATUS --}}
                    <td>

                        @if($a->status == 'menunggu')

                            <span class="badge bg-warning text-dark">
                                Menunggu
                            </span>

                        @elseif($a->status == 'valid')

                            <span class="badge bg-success">
                                Valid
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Ditolak
                            </span>

                        @endif

                    </td>

                    {{-- AKSI ADMIN --}}
                    @if(auth()->user()->role == 'admin')

                    <td>

                        @if($a->status == 'menunggu')

                            {{-- VALID --}}
                            <form action="{{ route('absensi.updateStatus',$a->id_absensi) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="status"
                                       value="valid">

                                <button class="btn btn-success btn-sm"
                                        onclick="return confirm('Validasi absen ini?')">

                                    <i class="fas fa-check"></i>

                                </button>

                            </form>

                            {{-- TOLAK --}}
                            <form action="{{ route('absensi.updateStatus',$a->id_absensi) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="status"
                                       value="ditolak">

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tolak absen ini?')">

                                    <i class="fas fa-times"></i>

                                </button>

                            </form>

                        @else

                            <span class="text-muted">
                                Sudah diproses
                            </span>

                        @endif

                    </td>

                    @endif

                </tr>

                @empty

                <tr>

                    <td colspan="{{ auth()->user()->role == 'admin' ? 9 : 8 }}"
                        class="text-center">

                        Tidak ada data absensi untuk tanggal ini

                    </td>

                </tr>

                @endforelse

            </tbody>

</table>

</div>

<div class="mt-3 d-flex justify-content-end">
    {{ $absensi->links('pagination::bootstrap-5') }}
</div>

</div>

{{-- AUTO HILANG ALERT --}}
<script>

document.addEventListener("DOMContentLoaded", function () {

    setTimeout(function () {

        var alertNode = document.getElementById('success-alert');

        if (alertNode) {

            alertNode.classList.remove('show');

            setTimeout(function () {

                alertNode.remove();

            }, 500);

        }

    }, 5000);

});

</script>

@endsection