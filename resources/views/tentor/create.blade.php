@extends('layouts.app')
@section('title', 'Tambah Tentor')

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        background-color: #EDECFF !important;
    }

    .form-wrapper {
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

    #preview {
        margin-top: 10px;
        max-height: 120px;
        display: none;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="form-wrapper">
        <h3 class="mb-4">Tambah Data Tentor</h3>

        <div class="card">
            <div class="card-body">

                {{-- Ditambahkan atribut novalidate agar beralih ke validasi Laravel Controller --}}
                <form action="{{ route('tentor.store') }}" 
                      method="POST" 
                      enctype="multipart/form-data"
                      novalidate>

                    @csrf

                    {{-- ID Tentor --}}
                    <div class="mb-3">
                        <label for="id_tentor" class="form-label">ID Tentor</label>
                        <input type="text" 
                               class="form-control @error('id_tentor') is-invalid @enderror" 
                               id="id_tentor" 
                               name="id_tentor" 
                               value="{{ $newId }}" 
                               readonly>
                        @error('id_tentor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama Tentor --}}
                    <div class="mb-3">
                        <label for="nama_tentor" class="form-label">Nama Tentor</label>
                        <input type="text" 
                               name="nama_tentor" 
                               id="nama_tentor"
                               class="form-control @error('nama_tentor') is-invalid @enderror"
                               value="{{ old('nama_tentor') }}"
                               placeholder="Masukkan nama lengkap">
                        @error('nama_tentor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Username --}}
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" 
                               name="username" 
                               id="username"
                               class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username') }}"
                               placeholder="Masukkan username untuk login">
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" 
                               name="password" 
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password login">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- No HP --}}
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No HP</label>
                        <input type="text" 
                               name="no_hp" 
                               id="no_hp"
                               maxlength="15"
                               oninput="this.value=this.value.replace(/[^0-9]/g,'');"
                               class="form-control @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp') }}"
                               placeholder="Contoh: 08123456789">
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
                                  class="form-control @error('alamat') is-invalid @enderror"
                                  placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Foto Profil --}}
                    <div class="mb-3">
                        <label for="foto_profil" class="form-label">Foto Profil</label>
                        <input type="file" 
                               name="foto_profil" 
                               id="foto_profil"
                               accept="image/*"
                               onchange="previewImage(event)"
                               class="form-control @error('foto_profil') is-invalid @enderror">

                        <small class="text-muted d-block mb-2">Format: jpg, jpeg, png. Maksimal 2MB.</small>

                        <img id="preview" class="img-thumbnail mb-2">

                        @error('foto_profil')
                            <div class="text-danger d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status_tentor" 
                                class="form-control @error('status_tentor') is-invalid @enderror">
                            <option value="">-- Pilih Status --</option>
                            <option value="aktif" {{ old('status_tentor','aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status_tentor') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status_tentor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>

                        <a href="{{ route('tentor.index') }}" 
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event){
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = "block";
}
</script>
@endsection