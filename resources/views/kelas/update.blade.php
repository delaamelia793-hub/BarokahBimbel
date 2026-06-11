@extends('layouts.app')
@section('title', 'Edit Kelas')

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

    .preview-img {
        max-width: 150px;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 2px solid #ddd;
    }
</style>
@endsection

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Data Kelas</h3>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('kelas.update', $kelas->id_kelas) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>ID Kelas</label>
                    <input type="text" class="form-control" value="{{ $kelas->id_kelas }}" readonly>
                </div>
                <div class="mb-3">
                    <label>Nama Kelas</label>
                    <input type="text" name="nama_kelas" class="form-control @error('nama_kelas') is-invalid @enderror" value="{{ old('nama_kelas', $kelas->nama_kelas) }}">
                    @error('nama_kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label>Tarif Per Hadir (Rp)</label>
                    <input type="number" name="tarif_per_hadir" class="form-control @error('tarif_per_hadir') is-invalid @enderror" value="{{ old('tarif_per_hadir', $kelas->tarif_per_hadir) }}">
                    @error('tarif_per_hadir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection