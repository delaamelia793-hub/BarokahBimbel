@extends('layouts.app')
@section('title', 'Data Pengguna')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body {
    background-color: #EDECFF !important;
}

.container {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
}

h1 {
    color: black;
    font-weight: bold;
}

.table {
    border-collapse: collapse;
    width: 100%;
}

.table th,
.table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center !important;
    vertical-align: middle !important;
    font-size: 14px;
    color: black;
}

.table thead th {
    background-color: #9288BC;
    color: white;
}

.btn-primary {
    background-color: #6c63ff;
    border-color: #6c63ff;
}

.btn-warning {
    background-color: #f0ad4e;
    border-color: #f0ad4e;
    color: white;
}

.btn-danger {
    background-color: #d9534f;
    border-color: #d9534f;
}

.alert-success {
    background-color: #cce5b6;
    border-radius: 8px;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #a5cf91;
    color: #173c1d;
    font-weight: bold;
}

.search-box {
    max-width: 400px;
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

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <h1><strong>Data Pengguna</strong></h1>

        <a href="{{ route('pengguna.create') }}" class="btn btn-primary">
            + Tambah Pengguna
        </a>

    </div>

    {{-- ALERT --}}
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


    <div class="card">
        <div class="card-body">

            {{-- SEARCH --}}
            <div class="mb-3 d-flex justify-content-between flex-wrap gap-2">

                <form action="{{ route('pengguna.index') }}"
                      method="GET"
                      class="search-box w-100">

                    <div class="input-group">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari username atau role..."
                               value="{{ request('search') }}">

                        <button class="btn btn-primary" type="submit">
                            <i class="fa fa-search"></i>
                        </button>

                        @if(request('search'))
                            <a href="{{ route('pengguna.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>
                        @endif

                    </div>

                </form>

            </div>


            {{-- TABLE --}}
            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Dibuat Pada</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pengguna as $u)
                        <tr>
                            <td>
                                {{ ($pengguna->currentPage() - 1) * $pengguna->perPage() + $loop->iteration }}
                            </td>
                                                        <td>{{ $u->username }}</td>

                            <td>
                                @if($u->role == 'admin')
                                    <span class="badge bg-primary">Admin</span>
                                @elseif($u->role == 'kepala')
                                    <span class="badge bg-success">Kepala</span>
                                @else
                                    <span class="badge bg-secondary">Tentor</span>
                                @endif
                            </td>

                            <td>{{ $u->created_at->format('d M Y') }}</td>

                            <td>
                                <a href="{{ route('pengguna.edit', $u->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <button type="button"
                                        class="btn btn-danger btn-sm btnHapus"
                                        data-id="{{ $u->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">Tidak ada data ditemukan</td>
                        </tr>
                        @endforelse

                    </tbody>

                    </table>

                    </div>

                    <div class="mt-3 d-flex justify-content-end">
                        {{ $pengguna->links('pagination::bootstrap-5') }}
                    </div>
        </div>
    </div>

</div>


{{-- MODAL HAPUS (SUDAH FIX) --}}
<div class="modal fade" id="hapusModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-body text-center p-4">

                <div class="mb-3">
                    <div style="width:70px;height:70px;background:#ffe5e5;
                        border-radius:50%;display:flex;align-items:center;
                        justify-content:center;margin:auto;">
                        <i class="fas fa-trash text-danger fs-2"></i>
                    </div>
                </div>

                <h4 class="fw-bold mb-2">Hapus Pengguna?</h4>

                <p class="text-muted mb-1">
                    Apakah Anda yakin ingin menghapus pengguna ini?
                </p>

                <p class="small text-secondary mb-4">
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                {{-- FORM FIX --}}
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
                            Ya, Hapus Sekarang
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

    // AUTO REMOVE ALERT
    setTimeout(() => {
        let alert = document.getElementById('success-alert');
        if (alert) alert.remove();
    }, 4000);


    const formHapus = document.getElementById("formHapus");

    document.querySelectorAll(".btnHapus").forEach(btn => {
        btn.addEventListener("click", function () {

            let id = this.dataset.id;
            formHapus.action = `/pengguna/${id}`;

            const modal = bootstrap.Modal.getOrCreateInstance(
                document.getElementById('hapusModal')
            );

            modal.show();
        });
    });

});
</script>
@endsection