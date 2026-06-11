<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tentor;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class TentorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $tentor = Tentor::with('user')
        ->when($search, function ($query, $search) {
            $query->where('nama_tentor', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%");
        })
        ->paginate(10)
        ->withQueryString();

        return view('tentor.index', compact('tentor', 'search'));
    }


    // ==========================
    // Form tambah tentor
    // ==========================
    public function create()
    {
        $lastTentor = Tentor::orderBy('id_tentor', 'desc')->first();

        if ($lastTentor) {
            $number = intval(substr($lastTentor->id_tentor, 1)) + 1;
            $newId = 'T' . str_pad($number, 3, '0', STR_PAD_LEFT);
        } else {
            $newId = 'T001';
        }

        return view('tentor.create', compact('newId'));
    }


    // ==========================
    // Simpan tentor baru
    // ==========================
    public function store(Request $request)
    {
        // 1. Aturan Validasi Tambah Data
        $rules = [
            'id_tentor'     => 'required|string|unique:tentor,id_tentor',
            'nama_tentor'   => 'required|string|max:255',
            'username'      => 'required|unique:users,username',
            'password'      => 'required|min:6',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'required|regex:/^[0-9]+$/|digits_between:10,15',
            'foto_profil'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status_tentor' => 'required|in:aktif,nonaktif'
        ];

        // 2. Pesan Error Kustom Bahasa Indonesia
        $messages = [
            'id_tentor.required'     => 'ID Tentor wajib diisi.',
            'id_tentor.unique'       => 'ID Tentor sudah digunakan, silakan gunakan ID lain.',
            'nama_tentor.required'   => 'Nama tentor wajib diisi.',
            'nama_tentor.max'        => 'Nama tentor maksimal :max karakter.',
            
            'username.required'      => 'Username untuk akun login wajib diisi.',
            'username.unique'        => 'Username sudah digunakan, silakan pilih username lain.',
            
            'password.required'      => 'Password wajib diisi.',
            'password.min'           => 'Password minimal harus :min karakter.',
            
            'no_hp.required'         => 'Nomor HP wajib diisi.',
            'no_hp.regex'            => 'Nomor HP harus berupa angka.',
            'no_hp.digits_between'   => 'Nomor HP harus berukuran antara :min sampai :max digit.',
            
            'foto_profil.image'      => 'File yang diunggah harus berupa gambar.',
            'foto_profil.mimes'      => 'Format gambar yang diperbolehkan hanya: jpg, jpeg, atau png.',
            'foto_profil.max'        => 'Ukuran gambar maksimal adalah 2MB.',
            
            'status_tentor.required' => 'Status aktif/nonaktif tentor wajib dipilih.',
            'status_tentor.in'       => 'Status tentor yang dipilih tidak valid.'
        ];

        $request->validate($rules, $messages);


        DB::beginTransaction();

        try {

            // ======================
            // Buat user login
            // ======================
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'tentor'
            ]);


            // ======================
            // Data tentor
            // ======================
            $data = [
                'id_tentor' => $request->id_tentor,
                'id_user' => $user->id,
                'nama_tentor' => $request->nama_tentor,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'status_tentor' => $request->status_tentor
            ];


            // ======================
            // Upload foto profil
            // ======================
            if ($request->hasFile('foto_profil')) {
                $data['foto_profil'] = $request->file('foto_profil')->store('tentor','public');
            }


            Tentor::create($data);

            DB::commit();

            return redirect()->route('tentor.index')
                ->with('success','Data tentor dan akun login berhasil ditambahkan');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error','Gagal menambahkan data');
        }
    }



    // ==========================
    // Form edit tentor
    // ==========================
    public function edit($id)
    {
        $tentor = Tentor::with('user')->findOrFail($id);
        return view('tentor.update', compact('tentor'));
    }



    // ==========================
    // Update tentor
    // ==========================
    public function update(Request $request, $id)
    {
        $tentor = Tentor::findOrFail($id);

        // 1. Aturan Validasi Edit Data
        $rules = [
            'nama_tentor'   => 'required|string|max:255',
            'alamat'        => 'nullable|string',
            'no_hp'         => 'required|regex:/^[0-9]+$/|digits_between:10,15',
            'foto_profil'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status_tentor' => 'required|in:aktif,nonaktif'
        ];

        // 2. Pesan Error Kustom Bahasa Indonesia (Edit)
        $messages = [
            'nama_tentor.required'   => 'Nama tentor wajib diisi.',
            'nama_tentor.max'        => 'Nama tentor maksimal :max karakter.',
            
            'no_hp.required'         => 'Nomor HP wajib diisi.',
            'no_hp.regex'            => 'Nomor HP harus berupa angka.',
            'no_hp.digits_between'   => 'Nomor HP harus berukuran antara :min sampai :max digit.',
            
            'foto_profil.image'      => 'File yang diunggah harus berupa gambar.',
            'foto_profil.mimes'      => 'Format gambar yang diperbolehkan hanya: jpg, jpeg, atau png.',
            'foto_profil.max'        => 'Ukuran gambar maksimal adalah 2MB.',
            
            'status_tentor.required' => 'Status aktif/nonaktif tentor wajib dipilih.',
            'status_tentor.in'       => 'Status tentor yang dipilih tidak valid.'
        ];

        $request->validate($rules, $messages);


        $data = $request->only([
            'nama_tentor',
            'alamat',
            'no_hp',
            'status_tentor'
        ]);


        // ======================
        // Update foto profil
        // ======================
        if ($request->hasFile('foto_profil')) {

            if ($tentor->foto_profil && Storage::disk('public')->exists($tentor->foto_profil)) {
                Storage::disk('public')->delete($tentor->foto_profil);
            }

            $data['foto_profil'] = $request->file('foto_profil')->store('tentor','public');
        }


        $tentor->update($data);

        return redirect()->route('tentor.index')
            ->with('success','Data tentor berhasil diperbarui');
    }



    // ==========================
    // Hapus tentor
    // ==========================
    public function destroy($id)
    {
        $tentor = Tentor::findOrFail($id);

        if ($tentor->foto_profil && Storage::disk('public')->exists($tentor->foto_profil)) {
            Storage::disk('public')->delete($tentor->foto_profil);
        }

        // hapus user login
        if ($tentor->id_user) {
            User::where('id',$tentor->id_user)->delete();
        }

        $tentor->delete();

        return redirect()->route('tentor.index')
            ->with('success','Data tentor berhasil dihapus');
    }

    // cetakpdf
    public function cetakPdf(Request $request)
    {
        $search = $request->search;

        $tentor = Tentor::when($search, function ($query, $search) {
            $query->where('nama_tentor', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%");
        })->get();

        $pdf = Pdf::loadView('tentor.pdf', compact('tentor', 'search'));

        return $pdf->download('laporan_tentor.pdf');
    }
}