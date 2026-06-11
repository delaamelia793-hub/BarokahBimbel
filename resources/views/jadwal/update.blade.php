@extends('layouts.app')
@section('title', 'Edit Jadwal')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body { background-color: #EDECFF !important; }
    .container {
        background-color: white;
        padding: 25px;
        border-radius: 12px;
        margin-top: 20px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
</style>
@endsection

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>
            <i class="fas fa-edit text-warning me-2"></i>
            Edit Jadwal
        </h3>

        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </div>

    <form action="{{ route('jadwal.update', $jadwal->id_jadwal) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>ID Jadwal</label>
                <input type="text"
                       class="form-control bg-light"
                       value="{{ $jadwal->id_jadwal }}"
                       readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label>Tanggal</label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       value="{{ old('tanggal', $jadwal->tanggal->format('Y-m-d')) }}">
            </div>

        </div>

        <div class="mb-3">
            <label>Kelas</label>
            <select name="id_kelas" class="form-control">
                @foreach($kelas as $k)
                    <option value="{{ $k->id_kelas }}"
                        {{ $jadwal->id_kelas == $k->id_kelas ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label>Daftar Tentor</label>

            <div class="p-3 border rounded bg-light">
                <div class="row">
                    @foreach($tentor as $t)
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="id_tentor[]"
                                       value="{{ $t->id_tentor }}"
                                       id="t_{{ $t->id_tentor }}"
                                       {{ in_array($t->id_tentor, $selectedTentors) ? 'checked' : '' }}>

                                <label class="form-check-label">
                                    {{ $t->nama_tentor }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary px-5">
            Simpan Perubahan
        </button>

    </form>
</div>
@endsection