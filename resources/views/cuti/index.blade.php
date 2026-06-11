@extends('layouts.app')
@section('title', 'Daftar Cuti Tentor')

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

.custom-alert-success{
    background:#dcfce7;
    border:1px solid #86efac;
    color:#166534;
    padding:14px 18px;
    border-radius:12px;
    margin-bottom:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    animation:fadeIn .4s ease;
    font-weight:600;
}

.custom-alert-success i{
    font-size:18px;
}

.close-btn{
    background:none;
    border:none;
    font-size:22px;
    color:#166534;
    cursor:pointer;
    font-weight:bold;
}

.bukti-img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
    border:1px solid #ccc;
    transition:0.3s;
    cursor:pointer;
}

.bukti-img:hover{
    transform:scale(1.05);
}

.modal-body img{
    width:100%;
    border-radius:12px;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(-10px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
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
        <h1><strong>Data Surat Izin Tentor</strong></h1>

        <div class="filter-wrapper">

            <form action="{{ route('cuti.index') }}" method="GET" class="filter-card">
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}">

                <button class="btn btn-primary">
                    <i class="fa fa-calendar"></i> Filter
                </button>
            </form>

            <form method="GET" class="filter-card">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari tentor / alasan..."
                       value="{{ request('search') }}">

                <button class="btn btn-primary">
                    <i class="fa fa-search"></i>
                </button>
            </form>

            <form action="{{ route('cuti.pdf') }}"
                  method="GET"
                  class="filter-card filter-pdf">

                <input type="month"
                       name="bulan"
                       class="form-control">

                <button class="btn btn-danger">
                    <i class="fa fa-file-pdf"></i> PDF
                </button>
            </form>

        </div>
    </div>

    @if(session('success'))
    <div id="success-alert" class="custom-alert-success">

        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-2"></i>

            <span>
                {{ session('success') }}
            </span>
        </div>

        <button type="button"
                class="close-btn"
                onclick="document.getElementById('success-alert').remove()">
            &times;
        </button>

    </div>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>Nama Tentor</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Alasan</th>
                    <th>Bukti</th>
                    <th>Pengganti</th>
                    <th>Status</th>

                    @if(auth()->user()->role == 'admin')
                        <th width="200">Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>

                @forelse($cuti as $c)

                <tr>

                    <td>
                        {{ $c->tentor->nama_tentor }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($c->tanggal_mulai)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($c->tanggal_selesai)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $c->alasan }}
                    </td>

                    <td>

                        @if($c->bukti)

                            <img src="{{ asset('bukti_cuti/' . $c->bukti) }}"
                                 class="bukti-img"
                                 data-bs-toggle="modal"
                                 data-bs-target="#modalBukti{{ $c->id_cuti }}">

                            <div class="modal fade"
                                 id="modalBukti{{ $c->id_cuti }}"
                                 tabindex="-1"
                                 aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered modal-lg">

                                    <div class="modal-content border-0 rounded-4">

                                        <div class="modal-header">

                                            <h5 class="modal-title">
                                                Bukti Surat Izin
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal">
                                            </button>

                                        </div>

                                        <div class="modal-body text-center">

                                            <img src="{{ asset('bukti_cuti/' . $c->bukti) }}"
                                                 class="img-fluid rounded-3"
                                                 style="max-height:80vh; object-fit:contain;">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @else

                            <span class="text-muted">
                                Tidak ada bukti
                            </span>

                        @endif

                    </td>

                    <td>
                        {{ $c->pengganti->nama_tentor ?? '-' }}
                    </td>

                    <td>

                        @if($c->status == 'menunggu')

                            <span class="badge bg-warning text-dark">
                                Menunggu
                            </span>

                        @elseif($c->status == 'disetujui')

                            <span class="badge bg-success">
                                Disetujui
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Ditolak
                            </span>

                        @endif

                    </td>

                    @if(auth()->user()->role == 'admin')

                    <td>

                        @if($c->status == 'menunggu')

                            <button type="button"
                                    class="btn btn-success btn-sm btnSetujui"
                                    data-id="{{ $c->id_cuti }}">

                                <i class="fas fa-check"></i>

                            </button>

                            <form action="{{ route('cuti.updateStatus',$c->id_cuti) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="status"
                                       value="ditolak">

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tolak cuti ini?')">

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

                    <td colspan="8">
                        Tidak ada data cuti
                    </td>

                </tr>

                @endforelse

            </tbody>

</table>

</div>

<div class="mt-3 d-flex justify-content-end">
    {{ $cuti->links('pagination::bootstrap-5') }}
</div>

</div>

{{-- MODAL PILIH PENGGANTI --}}
<div class="modal fade" id="modalPengganti" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form id="formPengganti" method="POST">

                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title">
                        Pilih Tentor Pengganti
                    </h5>
                </div>

                <div class="modal-body">

                    <input type="hidden"
                           name="status"
                           value="disetujui">

                    <input type="hidden"
                           name="id_jadwal"
                           id="id_jadwal">

                    <select name="id_tentor_pengganti"
                            id="tentor_pengganti"
                            class="form-control"
                            required>

                        <option value="">
                            -- Pilih Tentor --
                        </option>

                    </select>

                </div>

                <div class="modal-footer">

                    <button class="btn btn-success">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

document.addEventListener("DOMContentLoaded", function(){

    setTimeout(function(){

        var alertNode = document.getElementById('success-alert');

        if(alertNode){

            alertNode.style.opacity = "0";

            setTimeout(function(){
                alertNode.remove();
            },500);

        }

    }, 5000);

});

document.querySelectorAll('.btnSetujui').forEach(btn => {

    btn.addEventListener('click', function () {

        let id = this.dataset.id;

        fetch('/cuti/pengganti/' + id)

        .then(res => res.json())

        .then(data => {

            let select =
                document.getElementById('tentor_pengganti');

            select.innerHTML =
                '<option value="">-- Pilih Tentor --</option>';

            data.tentor.forEach(t => {

                select.innerHTML += `
                    <option value="${t.id_tentor}">
                        ${t.nama_tentor}
                    </option>
                `;

            });

            document.getElementById('id_jadwal').value =
                data.jadwal;

            document.getElementById('formPengganti').action =
                '/cuti/' + id + '/status';

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modalPengganti')
            ).show();

        });

    });

});

</script>

@endsection