@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>Edit Pengguna</h3>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('pengguna.update', $user->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}">
                </div>
                <div class="mb-3">
                    <label>Password Baru (Kosongkan jika tidak ingin ganti)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kepala" {{ $user->role == 'kepala' ? 'selected' : '' }}>Kepala</option>
                        <option value="tentor" {{ $user->role == 'tentor' ? 'selected' : '' }}>Tentor</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Perbarui</button>
                <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection