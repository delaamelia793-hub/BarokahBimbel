<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $kelas = Kelas::when($search, function ($query, $search) {
            $query->where('nama_kelas', 'like', "%{$search}%")
                ->orWhere('tarif_per_hadir', 'like', "%{$search}%");
        })->get();

        return view('kelas.index', compact('kelas', 'search'));
    }

    public function create()
    {
        // Logika ID Otomatis K001, K002...
        $lastKelas = Kelas::orderBy('id_kelas', 'desc')->first();
        if (!$lastKelas) {
            $newId = 'K001';
        } else {
            $lastId = substr($lastKelas->id_kelas, 1);
            $newId = 'K' . str_pad((int)$lastId + 1, 3, '0', STR_PAD_LEFT);
        }

        return view('kelas.create', compact('newId'));
    }

    public function store(Request $request)
    {
        // 1. Aturan Validasi Tambah Kelas
        $rules = [
            'id_kelas' => 'required|unique:kelas,id_kelas',
            'nama_kelas' => 'required|unique:kelas,nama_kelas',
            'tarif_per_hadir' => 'required|numeric'
        ];

        // 2. Pesan Error Bahasa Indonesia (Tambah Kelas)
        $messages = [
            'id_kelas.required'        => 'ID Kelas wajib diisi.',
            'id_kelas.unique'          => 'ID Kelas sudah digunakan, silakan gunakan ID lain.',
            'nama_kelas.required'      => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah terdaftar.',
            'tarif_per_hadir.required' => 'Tarif per kehadiran wajib diisi.',
            'tarif_per_hadir.numeric'  => 'Tarif per kehadiran harus berupa nominal angka.'
        ];

        $request->validate($rules, $messages);

        Kelas::create($request->all());
        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        return view('kelas.update', compact('kelas'));
    }

    public function update(Request $request, $id)
    {
        // 1. Aturan Validasi Edit Kelas
        $rules = [
            'nama_kelas' => [
                'required',
                Rule::unique('kelas', 'nama_kelas')->ignore($id, 'id_kelas')
            ],
            'tarif_per_hadir' => 'required|numeric'
        ];

        // 2. Pesan Error Bahasa Indonesia (Edit Kelas)
        $messages = [
            'nama_kelas.required'      => 'Nama kelas wajib diisi.',
            'nama_kelas.unique' => 'Nama kelas sudah terdaftar.',
            'tarif_per_hadir.required' => 'Tarif per kehadiran wajib diisi.',
            'tarif_per_hadir.numeric'  => 'Tarif per kehadiran harus berupa nominal angka.'
        ];

        $request->validate($rules, $messages);

        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());

        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return redirect()->route('kelas.index')->with('success', 'Data Kelas berhasil dihapus');
    }
}