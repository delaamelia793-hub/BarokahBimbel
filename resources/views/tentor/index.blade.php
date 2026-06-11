@extends('layouts.app')
@section('title', 'Data Tentor')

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

/* FILTER STYLE */
.filter-wrapper{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
    margin-top:10px;
    justify-content:space-between;
}

.filter-left{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.filter-right{
    display:flex;
    gap:10px;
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
    min-width:180px;
}

.filter-pdf{
    background:#ffeaea;
}

/* FIX MODAL CLICK */
.modal {
    z-index: 1055;
}

.modal-backdrop {
    z-index: 1050;
}

.custom-alert-success{
    background:#e8f5e9;
    border-left:5px solid #22c55e;
    color:#166534;
    padding:14px 18px;
    border-radius:10px;
    margin-bottom:20px;

    display:flex;
    justify-content:space-between;
    align-items:center;

    box-shadow:0 2px 6px rgba(0,0,0,0.08);

    animation:fadeIn .4s ease;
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
        <h1><strong>Data Tentor</strong></h1>

        <div class="filter-wrapper">

            {{-- KIRI --}}
            <div class="filter-left">

                <form method="GET" class="filter-card">

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari tentor..."
                           value="{{ request('search') }}">

                    <button class="btn btn-primary">
                        <i class="fa fa-search"></i>
                    </button>

                </form>

            </div>

            {{-- KANAN --}}
            <div class="filter-right">

                <a href="{{ route('tentor.pdf', ['search' => request('search')]) }}"
                   class="btn btn-outline-danger filter-card">
                    <i class="fa fa-file-pdf"></i> PDF
                </a>

                @if(auth()->user()->role == 'admin')
                <a href="{{ route('tentor.create') }}"
                   class="btn btn-outline-primary filter-card">
                    <i class="fa fa-plus"></i> Tambah
                </a>
                @endif

            </div>

        </div>
    </div>


    {{-- ALERT SUCCESS --}}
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


    {{-- TABLE --}}
    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Foto</th>
                    <th>Status</th>

                    @if(auth()->user()->role == 'admin')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>

                @forelse($tentor as $t)
                <tr>

                    <td>
                        {{ ($tentor->currentPage() - 1) * $tentor->perPage() + $loop->iteration }}
                    </td>

                    <td>{{ $t->nama_tentor }}</td>

                    <td>{{ $t->no_hp }}</td>

                    <td>{{ $t->alamat }}</td>

                    <td>
                        @if($t->foto_profil)
                            <img src="{{ asset('storage/'.$t->foto_profil) }}"
                                 width="55"
                                 height="55"
                                 style="object-fit:cover;border-radius:6px;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>
                        @if($t->status_tentor == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>

                    @if(auth()->user()->role == 'admin')
                    <td>

                        {{-- EDIT --}}
                        <a href="{{ route('tentor.edit', $t->id_tentor) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        {{-- HAPUS --}}
                        <button type="button"
                                class="btn btn-danger btn-sm btnHapus"
                                data-id="{{ $t->id_tentor }}">
                            Hapus
                        </button>

                    </td>
                    @endif

                </tr>

                @empty
                <tr>
                    <td colspan="7">
                        Data tidak ditemukan
                    </td>
                </tr>
                @endforelse

            </tbody>

        </table>

    </div>

        {{-- PAGINATION --}}
        <div class="mt-3 d-flex justify-content-end">
            {{ $tentor->links('pagination::bootstrap-5') }}
        </div>
</div>


{{-- MODAL HAPUS --}}
<div class="modal fade" id="hapusModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-body text-center p-4">

                {{-- ICON --}}
                <div class="mb-3">

                    <div style="
                        width:70px;
                        height:70px;
                        background:#ffe5e5;
                        border-radius:50%;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        margin:auto;
                    ">

                        <i class="fas fa-trash text-danger fs-2"></i>

                    </div>

                </div>

                {{-- TITLE --}}
                <h4 class="fw-bold mb-2">
                    Hapus Tentor?
                </h4>

                {{-- TEXT --}}
                <p class="text-muted mb-1">
                    Apakah Anda yakin ingin menghapus data tentor ini?
                </p>

                <p class="small text-secondary mb-4">
                    Data yang dihapus tidak dapat dikembalikan.
                </p>

                {{-- FORM --}}
                <form id="formHapus" method="POST">

                    @csrf
                    @method('DELETE')

                    <div class="d-flex justify-content-center gap-2">

                        <button type="button"
                                class="btn btn-light px-4"
                                data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit"
                                class="btn btn-danger px-4 rounded-pill">
                            Ya, Hapus
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection


@section('scripts')
<script>

document.addEventListener("DOMContentLoaded", function () {

    // AUTO HILANG ALERT
    setTimeout(() => {

        let el = document.getElementById('success-alert');

        if(el){
            el.remove();
        }

    }, 4000);


    // MODAL HAPUS
    const formHapus = document.getElementById("formHapus");

    document.querySelectorAll(".btnHapus").forEach(btn => {

        btn.addEventListener("click", function () {

            let id = this.dataset.id;

            formHapus.action = `/tentor/${id}`;

            const modal = bootstrap.Modal.getOrCreateInstance(
                document.getElementById('hapusModal')
            );

            modal.show();

        });

    });

});

</script>
@endsection