@extends('layouts.app')
@section('title', 'Edit Tentor')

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
    <h3 class="mb-4">Edit Data Tentor</h3>

    <div class="card">
        <div class="card-body">

            {{-- Form Edit Data --}}
            <form action="{{ route('tentor.update', $tentor->id_tentor) }}" 
                  method="POST" 
                  enctype="multipart/form-data">

                @csrf
                @method('PUT') {{-- Wajib ada untuk proses Update --}}

                {{-- ID Tentor (Readonly) --}}
                <div class="mb-3">
                    <label for="id_tentor" class="form-label">ID Tentor</label>
                    <input type="text" 
                           class="form-control" 
                           id="id_tentor" 
                           value="{{ $tentor->id_tentor }}" 
                           readonly>
                    <small class="text-muted text-italic">*ID tidak dapat diubah</small>
                </div>

                {{-- Nama Tentor --}}
                <div class="mb-3">
                    <label for="nama_tentor" class="form-label">Nama Tentor</label>
                    <input type="text" 
                           name="nama_tentor" 
                           id="nama_tentor"
                           class="form-control @error('nama_tentor') is-invalid @enderror"
                           value="{{ old('nama_tentor', $tentor->nama_tentor) }}">
                    @error('nama_tentor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- No HP --}}
                <div class="mb-3">
                    <label for="no_hp" class="form-label">No HP</label>
                    <input type="text" 
                           name="no_hp" 
                           id="no_hp"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp', $tentor->no_hp) }}">
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" 
                              id="alamat"
                              rows="3"
                              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $tentor->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Foto Profil --}}
                <div class="mb-3">
                    <label for="foto_profil" class="form-label">Foto Profil</label>
                    <div class="mb-2">
                        @if($tentor->foto_profil)
                            <p class="small text-muted mb-1">Foto saat ini:</p>
                            <img src="{{ asset('storage/' . $tentor->foto_profil) }}" class="preview-img" alt="Foto Profil">
                        @else
                            <p class="small text-muted">Belum ada foto.</p>
                        @endif
                    </div>
                    <input type="file" 
                           name="foto_profil" 
                           id="foto_profil"
                           class="form-control @error('foto_profil') is-invalid @enderror">
                    <small class="text-muted">Pilih file baru jika ingin mengganti foto.</small>
                    @error('foto_profil')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status_tentor" class="form-control">
                        <option value="">-- Pilih Status --</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

                {{-- Tombol Aksi --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Perbarui Data
                    </button>

                    <a href="{{ route('tentor.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection