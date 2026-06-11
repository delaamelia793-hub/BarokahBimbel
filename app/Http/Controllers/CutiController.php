<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuti;
use App\Models\Tentor;
use App\Models\Jadwal;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class CutiController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->search;
        $bulan    = $request->bulan;
        $tanggal  = $request->tanggal;

        $cuti = Cuti::with('tentor')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('tentor', function ($t) use ($search) {
                        $t->where('nama_tentor', 'like', "%{$search}%");
                    })
                    ->orWhere('alasan', 'like', "%{$search}%");
                });
            })
            ->when($tanggal, function ($query) use ($tanggal) {
                $query->whereDate('tanggal_mulai', $tanggal);
            })
            ->when(!$tanggal && $bulan, function ($query) use ($bulan) {
                $query->whereMonth('tanggal_mulai', date('m', strtotime($bulan)))
                    ->whereYear('tanggal_mulai', date('Y', strtotime($bulan)));
            })

            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('cuti.index', compact('cuti', 'search', 'bulan', 'tanggal'));
    }

    // ================= PDF =================
    public function cetakPdf(Request $request)
    {
        $bulan = $request->bulan;

        $cuti = Cuti::with('tentor')
            ->when($bulan, function ($query, $bulan) {
                $query->whereMonth('tanggal_mulai', date('m', strtotime($bulan)))
                    ->whereYear('tanggal_mulai', date('Y', strtotime($bulan)));
            })
            ->get();

        $pdf = Pdf::loadView('cuti.pdf', compact('cuti', 'bulan'));

        return $pdf->download('laporan_cuti.pdf');
    }

    public function create()
    {
        // Generate ID Otomatis: CUT001
        $lastCuti = Cuti::orderBy('id_cuti', 'desc')->first();
        if (!$lastCuti) {
            $newId = 'CUT001';
        } else {
            $lastId = substr($lastCuti->id_cuti, 3);
            $newId = 'CUT' . str_pad((int)$lastId + 1, 3, '0', STR_PAD_LEFT);
        }

        $tentor = Tentor::where('status_tentor', 'aktif')->get();
        return view('cuti.create', compact('newId', 'tentor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_cuti' => 'required|unique:cuti,id_cuti',
            'id_tentor' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required'
        ]);

        Cuti::create($request->all());

        return redirect()->route('cuti.index')->with('success', 'Data cuti berhasil ditambahkan.');
    }

    public function getPengganti($id)
    {
        $cuti = Cuti::findOrFail($id);

        // cari jadwal tentor yg cuti
        $jadwal = Jadwal::with('tentor')
            ->whereBetween('tanggal', [
                $cuti->tanggal_mulai,
                $cuti->tanggal_selesai
            ])
            ->whereHas('tentor', function ($q) use ($cuti) {
                $q->where('tentor.id_tentor', $cuti->id_tentor);
            })
            ->first();

        if (!$jadwal) {
            return response()->json([
                'jadwal' => null,
                'tentor' => []
            ]);
        }

        // ===============================
        // TENTOR YANG SUDAH PUNYA JADWAL
        // ===============================
        $tentorDipakai = DB::table('jadwal_tentor')
            ->join('jadwal', 'jadwal.id_jadwal', '=', 'jadwal_tentor.id_jadwal')
            ->where('jadwal.tanggal', $jadwal->tanggal)
            ->pluck('jadwal_tentor.id_tentor')
            ->toArray();

        // ===============================
        // TENTOR KOSONG JADWAL
        // ===============================
        $tentorKosong = Tentor::where('status_tentor', 'aktif')
            ->whereNotIn('id_tentor', $tentorDipakai)
            ->get();

        // ===============================
        // TENTOR CADANGAN DI KELAS YANG SAMA
        // ===============================
        $tentorCadangan = $jadwal->tentor
            ->where('id_tentor', '!=', $cuti->id_tentor);

        // ===============================
        // GABUNGKAN
        // ===============================
        $semuaTentor = $tentorKosong
            ->merge($tentorCadangan)
            ->unique('id_tentor')
            ->values();

        return response()->json([
            'jadwal' => $jadwal->id_jadwal,
            'tentor' => $semuaTentor
        ]);
    }
    public function updateStatus(Request $request, $id)
    {
        $cuti = Cuti::findOrFail($id);

        DB::transaction(function () use ($request, $cuti) {

            $cuti->update([
                'status' => $request->status,
                'id_tentor_pengganti' => $request->id_tentor_pengganti,
                'id_jadwal' => $request->id_jadwal
            ]);

            // hanya jalan jika disetujui dan ada tentor pengganti
            if (
                $request->status == 'disetujui' &&
                !empty($request->id_tentor_pengganti)
            ) {

                // cari semua jadwal tentor yang cuti
                $jadwalCuti = DB::table('jadwal_tentor')
                    ->join('jadwal', 'jadwal.id_jadwal', '=', 'jadwal_tentor.id_jadwal')
                    ->where('jadwal_tentor.id_tentor', $cuti->id_tentor)
                    ->whereBetween('jadwal.tanggal', [
                        $cuti->tanggal_mulai,
                        $cuti->tanggal_selesai
                    ])
                    ->select('jadwal.id_jadwal')
                    ->get();

                foreach ($jadwalCuti as $jadwal) {

                    // hapus tentor yang cuti
                    DB::table('jadwal_tentor')
                        ->where('id_jadwal', $jadwal->id_jadwal)
                        ->where('id_tentor', $cuti->id_tentor)
                        ->delete();

                    // cek apakah pengganti sudah ada
                    $cek = DB::table('jadwal_tentor')
                        ->where('id_jadwal', $jadwal->id_jadwal)
                        ->where('id_tentor', $request->id_tentor_pengganti)
                        ->exists();

                    if (!$cek) {
                        DB::table('jadwal_tentor')
                            ->insert([
                                'id_jadwal' => $jadwal->id_jadwal,
                                'id_tentor' => $request->id_tentor_pengganti,
                                'created_at' => now(),
                                'updated_at' => now()
                            ]);
                    }
                }
            }
        });

        return back()->with(
            'success',
            'Cuti disetujui dan jadwal berhasil diganti.'
        );
    }

    public function destroy($id)
    {
        $cuti = Cuti::findOrFail($id);
        $cuti->delete();
        return back()->with('success', 'Data cuti dihapus.');
    }
}