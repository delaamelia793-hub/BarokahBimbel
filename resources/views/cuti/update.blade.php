<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuti;

class CutiController extends Controller
{
    public function index()
    {
        // Menampilkan daftar pengajuan cuti yang masuk dari Android
        $cuti = Cuti::with('tentor')->orderBy('created_at', 'desc')->get();
        return view('cuti.index', compact('cuti'));
    }

    // Fungsi untuk menyetujui atau menolak cuti dari Web Admin
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak'
        ]);

        $cuti = Cuti::findOrFail($id);
        $cuti->update(['status' => $request->status]);

        $pesan = $request->status == 'disetujui' ? 'Cuti disetujui.' : 'Cuti ditolak.';
        return back()->with('success', $pesan);
    }

    public function destroy($id)
    {
        $cuti = Cuti::findOrFail($id);
        $cuti->delete();
        return back()->with('success', 'Data cuti berhasil dihapus.');
    }
}