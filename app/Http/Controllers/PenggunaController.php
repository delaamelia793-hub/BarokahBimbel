<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $pengguna = User::when($search, function ($query, $search) {
            return $query->where('username', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%");
        })
        ->paginate(10)
        ->withQueryString();

        return view('pengguna.index', compact('pengguna', 'search'));
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        // 1. Aturan Validasi
        $rules = [
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,kepala,tentor'
        ];

        // 2. Kustom Pesan Error Bahasa Indonesia
        $messages = [
            'username.required' => 'Kolom username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan, silakan pilih username lain.',
            'password.required' => 'Kolom password wajib diisi.',
            'password.min'      => 'Password minimal harus :min karakter.',
            'role.required'     => 'Silakan pilih role pengguna.',
            'role.in'           => 'Role yang dipilih tidak valid.'
        ];

        $request->validate($rules, $messages);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password), // Enkripsi password
            'role'     => $request->role
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('pengguna.update', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // 1. Aturan Validasi (Update)
        $rules = [
            'username' => 'required|unique:users,username,' . $id,
            'role'     => 'required|in:admin,kepala,tentor'
        ];

        // Tambah validasi password jika user mencoba mengubah password saat edit
        if ($request->filled('password')) {
            $rules['password'] = 'min:6';
        }

        // 2. Kustom Pesan Error Bahasa Indonesia (Update)
        $messages = [
            'username.required' => 'Kolom username wajib diisi.',
            'username.unique'   => 'Username sudah digunakan, silakan pilih username lain.',
            'password.min'      => 'Password minimal harus :min karakter.',
            'role.required'     => 'Silakan pilih role pengguna.',
            'role.in'           => 'Role yang dipilih tidak valid.'
        ];

        $request->validate($rules, $messages);

        $user->username = $request->username;
        $user->role = $user->role;

        // Jika password diisi, maka update passwordnya
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus');
    }
}