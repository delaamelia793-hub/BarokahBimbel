@extends('layouts.app')
@section('title', 'Tambah Jadwal')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        background-color: #EDECFF !important;
    }

    .container {
        background-color: white;
        padding: 25px;
        border-radius: 12px;
        margin-top: 20px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    h3 {
        color: black;
        font-weight: bold;
    }

    .btn-primary {
        background-color: #6c63ff;
        border-color: #6c63ff;
    }

    .tentor-box {
        max-height: 200px;
        overflow-y: auto;
    }

    .loading-text {
        color: #6c757d;
        font-style: italic;
    }
</style>
@endsection

@section('content')
<div class="container bg-white p-4 rounded mt-4">

    <h3>Tambah Jadwal</h3>
    <hr>

    <form action="{{ route('jadwal.store') }}" method="POST" novalidate>
        @csrf

        <div class="row">

            {{-- ID Jadwal --}}
            <div class="col-md-6 mb-3">
                <label class="fw-bold">ID Jadwal</label>

                <input type="text"
                       name="id_jadwal"
                       class="form-control bg-light"
                       value="{{ $newId }}"
                       readonly>
            </div>

            {{-- Tanggal --}}
            <div class="col-md-6 mb-3">
                <label class="fw-bold">Tanggal</label>

                <input type="date"
                       name="tanggal"
                       id="tanggal"
                       class="form-control shadow-sm @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal') }}">

                @error('tanggal')
                    <div class="invalid-feedback fw-semibold mt-1">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        {{-- Pilih Kelas --}}
        <div class="mb-3">

            <label class="fw-bold">Pilih Kelas</label>

            <select name="id_kelas"
                id="kelas"
                class="form-control shadow-sm @error('id_kelas') is-invalid @enderror">

                <option value="" disabled {{ old('id_kelas') ? '' : 'selected' }}>
                    -- Pilih Kelas --
                </option>

                @foreach($kelas as $k)
                    <option value="{{ $k->id_kelas }}"
                        {{ old('id_kelas') == $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach

            </select>

            @error('id_kelas')
                <div class="invalid-feedback fw-semibold mt-1">
                    {{ $message }}
                </div>
            @enderror

        </div>

        {{-- Pilih Tentor --}}
        <div class="mb-3">

            <label class="fw-bold d-block mb-2">
                Pilih Tentor
            </label>

            <div class="p-3 border rounded bg-light tentor-box @error('id_tentor') border-danger @enderror">

                <div class="row" id="tentor-list">

                    {{-- Default awal --}}
                    @foreach($tentor as $t)

                        <div class="col-md-4 mb-2">

                            <div class="form-check">

                                <input class="form-check-input"
                                       type="checkbox"
                                       name="id_tentor[]"
                                       value="{{ $t->id_tentor }}"
                                       id="t_{{ $t->id_tentor }}"
                                       {{ is_array(old('id_tentor')) && in_array($t->id_tentor, old('id_tentor')) ? 'checked' : '' }}>

                                <label class="form-check-label"
                                       for="t_{{ $t->id_tentor }}">

                                    {{ $t->nama_tentor }}

                                </label>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

            @error('id_tentor')
                <div class="text-danger small fw-semibold mt-1 d-block">
                    {{ $message }}
                </div>
            @enderror

        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-primary px-5 mt-3">
            Simpan
        </button>

        <a href="{{ route('jadwal.index') }}"
           class="btn btn-secondary mt-3">
            Kembali
        </a>

    </form>

</div>
@endsection


@section('scripts')
<script>

document.getElementById('tanggal').addEventListener('change', function () {

    let tanggal = this.value;

    if (!tanggal) {
        return;
    }

    // =========================
    // LOAD TENTOR
    // =========================
    document.getElementById('tentor-list').innerHTML = `
        <div class="col-12">
            <span class="loading-text">
                Memuat data tentor...
            </span>
        </div>
    `;

    fetch(`/jadwal/tentor-by-tanggal?tanggal=${tanggal}`)
        .then(response => response.json())
        .then(data => {

            let html = '';

            if (data.length === 0) {

                html = `
                    <div class="col-12">
                        <span class="text-danger fw-semibold">
                            Semua tentor sudah memiliki jadwal pada tanggal ini.
                        </span>
                    </div>
                `;

            } else {

                data.forEach(tentor => {

                    html += `
                        <div class="col-md-4 mb-2">

                            <div class="form-check">

                                <input class="form-check-input"
                                       type="checkbox"
                                       name="id_tentor[]"
                                       value="${tentor.id_tentor}"
                                       id="t_${tentor.id_tentor}">

                                <label class="form-check-label"
                                       for="t_${tentor.id_tentor}">

                                    ${tentor.nama_tentor}

                                </label>

                            </div>

                        </div>
                    `;
                });

            }

            document.getElementById('tentor-list').innerHTML = html;

        })
        .catch(error => {

            console.log(error);

            document.getElementById('tentor-list').innerHTML = `
                <div class="col-12">
                    <span class="text-danger">
                        Gagal memuat data tentor.
                    </span>
                </div>
            `;

        });

    // =========================
    // LOAD KELAS
    // =========================
    fetch(`/jadwal/kelas-by-tanggal?tanggal=${tanggal}`)
        .then(response => response.json())
        .then(data => {

            let html = `
                <option value="">
                    -- Pilih Kelas --
                </option>
            `;

            if (data.length === 0) {

                html += `
                    <option disabled>
                        Semua kelas sudah memiliki jadwal
                    </option>
                `;

            } else {

                data.forEach(kelas => {

                    html += `
                        <option value="${kelas.id_kelas}">
                            ${kelas.nama_kelas}
                        </option>
                    `;
                });

            }

            document.getElementById('kelas').innerHTML = html;

        })
        .catch(error => {
            console.log(error);
        });

});

</script>
@endsection