@extends('layouts.app')
@section('title', 'Tambah Kelas')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        background-color: #EDECFF !important;
    }

    .container {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        margin-top: 20px;
    }

    h3 {
        color: black;
        font-weight: bold;
    }

    .btn-primary {
        background-color: #6c63ff;
        border-color: #6c63ff;
    }

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .text-danger {
        font-size: 0.85rem;
    }
</style>
@endsection

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Data Kelas</h3>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label>ID Kelas</label>
                    <input type="text" name="id_kelas" class="form-control" value="{{ $newId }}" readonly>
                </div>
                <div class="mb-3">
                    <label>Nama Kelas</label>
                    <input type="text" name="nama_kelas" class="form-control @error('nama_kelas') is-invalid @enderror" value="{{ old('nama_kelas') }}" placeholder="Contoh: 1 SD">
                    @error('nama_kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label>Tarif Per Hadir (Rp)</label>
                    <input type="number" name="tarif_per_hadir" class="form-control @error('tarif_per_hadir') is-invalid @enderror" value="{{ old('tarif_per_hadir') }}">
                    @error('tarif_per_hadir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection