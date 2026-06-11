@extends('layouts.app')
@section('title', 'Data Kelas')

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
    font-weight: bold;
    color: black;
}

.table th, .table td {
    text-align: center;
    vertical-align: middle;
}

.table thead th {
    background-color: #9288BC;
    color: white;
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

</style>
@endsection


@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1>Data Kelas</h1>

        @if(auth()->user()->role == 'admin')
            <a href="{{ route('kelas.create') }}" class="btn btn-primary">
                + Tambah Kelas
            </a>
        @endif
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
            <form method="GET" class="mb-3 search-box">
                <div class="input-group">

                    <input type="text" name="search" class="form-control"
                           placeholder="Cari...."
                           value="{{ request('search') }}">

                    <button class="btn btn-primary">
                        <i class="fa fa-search"></i>
                    </button>

                    @if(request('search'))
                        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    @endif

                </div>
            </form>


            {{-- TABLE --}}
            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kelas</th>
                            <th>Tarif Per Hadir</th>
                            @if(auth()->user()->role == 'admin')
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kelas as $k)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $k->nama_kelas }}</td>
                            <td>Rp {{ number_format($k->tarif_per_hadir, 0, ',', '.') }}</td>

                            @if(auth()->user()->role == 'admin')
                            <td>

                                <a href="{{ route('kelas.edit', $k->id_kelas) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <button type="button"
                                        class="btn btn-danger btn-sm btnHapus"
                                        data-id="{{ $k->id_kelas }}">
                                    Hapus
                                </button>

                            </td>
                            @endif

                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role == 'admin' ? 4 : 3 }}">
                                Data tidak ditemukan
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>


{{-- MODAL HAPUS (FIX SAMA DENGAN PENGGUNA & JADWAL) --}}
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

                <h4 class="fw-bold mb-2">Hapus Kelas?</h4>

                <p class="text-muted mb-1">
                    Apakah Anda yakin ingin menghapus kelas ini?
                </p>

                <p class="small text-secondary mb-4">
                    Data yang dihapus tidak dapat dikembalikan.
                </p>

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

    // AUTO REMOVE ALERT
    setTimeout(() => {
        let el = document.getElementById('success-alert');
        if(el) el.remove();
    }, 4000);


    const formHapus = document.getElementById("formHapus");

    document.querySelectorAll(".btnHapus").forEach(btn => {
        btn.addEventListener("click", function () {

            let id = this.dataset.id;
            formHapus.action = `/kelas/${id}`;

            const modal = bootstrap.Modal.getOrCreateInstance(
                document.getElementById('hapusModal')
            );

            modal.show();

        });
    });

});
</script>
@endsection