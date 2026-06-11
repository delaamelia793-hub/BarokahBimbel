@extends('layouts.app')
@section('title', 'Data Jadwal')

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
    text-align:center !important;
    vertical-align:middle !important;
    font-size:14px;
    color:black;
}

.table thead th{
    background-color:#9288BC;
    color:white;
}

.tentor-badge{
    display:inline-block;
    background:#6c63ff;
    color:white;
    padding:3px 8px;
    border-radius:5px;
    font-size:12px;
    margin:2px;
}

.locked{
    color:red;
    font-size:12px;
    font-weight:bold;
}

.tanggal{
    font-size:11px;
    color:#666;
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
}

.custom-alert-danger{
    background:#fde8e8;
    border-left:5px solid #ef4444;
    color:#991b1b;
    padding:14px 18px;
    border-radius:10px;
    margin-bottom:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 6px rgba(0,0,0,0.08);
}

.close-btn{
    background:none;
    border:none;
    font-size:22px;
    cursor:pointer;
    font-weight:bold;
}

.close-btn-success{
    color:#166534;
}

.close-btn-danger{
    color:#991b1b;
}

.modal{
    z-index:1055;
}

.modal-backdrop{
    z-index:1050;
}
</style>
@endsection

@section('content')

<div class="container">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
    <div id="success-alert" class="custom-alert-success">
        <div>
            <i class="fas fa-check-circle me-2"></i>
            <span>{{ session('success') }}</span>
        </div>

        <button class="close-btn close-btn-success"
                onclick="document.getElementById('success-alert').remove()">
            &times;
        </button>
    </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
    <div id="error-alert" class="custom-alert-danger">
        <div>
            <i class="fas fa-exclamation-circle me-2"></i>
            <span>{{ session('error') }}</span>
        </div>

        <button class="close-btn close-btn-danger"
                onclick="document.getElementById('error-alert').remove()">
            &times;
        </button>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Jadwal Mingguan</h1>

        @if(auth()->user()->role == 'admin')
            <a href="{{ route('jadwal.create') }}"
               class="btn btn-primary">
                + Tambah Jadwal
            </a>
        @endif

    </div>

    {{-- FILTER --}}
    <form action="{{ route('jadwal.index') }}"
          method="GET"
          class="row g-2 mb-4">

        <div class="col-md-3">
            <label class="small fw-bold">Dari Tanggal</label>

            <input type="date"
                   name="start_date"
                   class="form-control"
                   value="{{ $start_date }}">
        </div>

        <div class="col-md-3">
            <label class="small fw-bold">Sampai Tanggal</label>

            <input type="date"
                   name="end_date"
                   class="form-control"
                   value="{{ $end_date }}">
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-dark w-100">
                Filter
            </button>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <a href="{{ route('jadwal.index') }}"
               class="btn btn-secondary w-100">
                Reset
            </a>
        </div>

    </form>

    <p class="text-muted small mb-3">
        Menampilkan jadwal dari
        <strong>{{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }}</strong>
        sampai
        <strong>{{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }}</strong>
    </p>

    <div class="table-responsive">

        <table class="table table-bordered">

            <thead>
                <tr>

                    <th>Kelas</th>

                    @foreach($daftar_hari as $hari)
                        <th>{{ ucfirst($hari) }}</th>
                    @endforeach

                </tr>
            </thead>

            <tbody>

            @foreach($kelas as $k)

                <tr>

                    <td>
                        <strong>{{ $k->nama_kelas }}</strong>
                    </td>

                    @foreach($daftar_hari as $hari)

                        @php
                            $item = $matrix[$k->id_kelas][$hari] ?? null;
                        @endphp

                        <td>

                            @if($item)

                                @php
                                    $isPast = \Carbon\Carbon::parse($item->tanggal)
                                                ->lt(\Carbon\Carbon::today());
                                @endphp

                                {{-- TENTOR --}}
                                @foreach($item->tentor as $t)
                                    <span class="tentor-badge">
                                        {{ $t->nama_tentor }}
                                    </span>
                                @endforeach

                                <div class="tanggal">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </div>

                                @if(auth()->user()->role == 'admin')

                                    @if($item->absensi->count() > 0)

                                        <div class="locked">
                                            <i class="fas fa-lock"></i>
                                            Sudah Absen
                                        </div>

                                    @elseif($isPast)

                                        <div class="locked">
                                            <i class="fas fa-lock"></i>
                                            Jadwal Lewat
                                        </div>

                                    @else

                                        <div class="mt-2">

                                            <a href="{{ route('jadwal.edit', $item->id_jadwal) }}"
                                               class="text-warning me-2">

                                                <i class="fas fa-edit"></i>

                                            </a>

                                            <button type="button"
                                                    class="border-0 bg-transparent text-danger btnHapus"
                                                    data-id="{{ $item->id_jadwal }}">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </div>

                                    @endif

                                @endif

                            @else

                                <span class="text-muted"
                                      style="opacity:0.3">
                                    -
                                </span>

                            @endif

                        </td>

                    @endforeach

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

{{-- MODAL HAPUS --}}
<div class="modal fade"
     id="hapusModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-body text-center p-4">

                <div style="width:70px;height:70px;background:#ffe5e5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:auto;">

                    <i class="fas fa-trash text-danger fs-2"></i>

                </div>

                <h4 class="fw-bold mt-3">
                    Hapus Jadwal?
                </h4>

                <p class="text-muted">
                    Data akan dihapus permanen.
                </p>

                <form id="formHapus"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <div class="d-flex justify-content-center gap-2 mt-3">

                        <button type="button"
                                class="btn btn-light"
                                data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button class="btn btn-danger">
                            Hapus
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

document.addEventListener("DOMContentLoaded", function(){

    setTimeout(() => {

        document.getElementById('success-alert')?.remove();
        document.getElementById('error-alert')?.remove();

    }, 4000);

    document.querySelectorAll(".btnHapus").forEach(btn => {

        btn.addEventListener("click", function(){

            let id = this.dataset.id;

            document.getElementById("formHapus").action = `/jadwal/${id}`;

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('hapusModal')
            ).show();

        });

    });

});

</script>
@endsection