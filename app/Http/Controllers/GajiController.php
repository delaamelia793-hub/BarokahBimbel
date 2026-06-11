<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;
use App\Models\Absensi;
use App\Models\Tentor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class GajiController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?: date('m');
        $tahun = $request->tahun ?: date('Y');
        $search = $request->search;

        $absensiValid = Absensi::with(['jadwal.kelas'])
            ->where('status', 'valid')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get()
            ->groupBy('id_tentor');

        foreach ($absensiValid as $id_tentor => $daftarAbsen) {

            $totalHadir = $daftarAbsen->count();
            $totalGaji = 0;

            foreach ($daftarAbsen as $absen) {

                $totalGaji += $absen->jadwal->kelas->tarif_per_hadir ?? 0;
            }

            $id_gaji = "G-" . $id_tentor . "-" . $bulan . $tahun;

            $existing = Gaji::where('id_gaji', $id_gaji)->first();

            Gaji::updateOrCreate(
                ['id_gaji' => $id_gaji],
                [
                    'id_tentor' => $id_tentor,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'total_hadir' => $totalHadir,
                    'total_gaji' => $totalGaji,

                    'status_pembayaran' =>
                        $existing ? $existing->status_pembayaran : 'menunggu',
                    'tanggal_bayar' =>
                        $existing ? $existing->tanggal_bayar : null,
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA GAJI
        |--------------------------------------------------------------------------
        */

        $gaji = Gaji::with('tentor')
            ->when($search, function ($query, $search) {
                $query->whereHas('tentor', function ($q) use ($search) {
                    $q->where('nama_tentor', 'like', "%{$search}%");
                });
            })
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->paginate(10)
            ->withQueryString();

        return view('gaji.index', compact(
            'gaji',
            'bulan',
            'tahun',
            'search'
        ));
    }

    public function pdf(Request $request)
    {
        $bulan = $request->bulan ?: date('m');
        $tahun = $request->tahun ?: date('Y');

        $gaji = Gaji::with('tentor')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get();

        $pdf = Pdf::loadView('gaji.pdf', compact('gaji', 'bulan', 'tahun'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('laporan_gaji_'.$bulan.'_'.$tahun.'.pdf');
    }

    /**
     * Logika Hitung Gaji Otomatis
     */
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required',
            'tahun' => 'required',
        ]);

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $cek = Gaji::where('bulan', $bulan)
                  ->where('tahun', $tahun)
                  ->exists();

        if ($cek) {
            return back()->with('error', 'Gaji bulan ini sudah digenerate!');
        }

        // Ambil data absensi valid yang belum pernah digenerate gajinya (opsional) atau update existing
        $absensiValid = Absensi::with(['jadwal.kelas'])
            ->where('status', 'valid')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get()
            ->groupBy('id_tentor');

        if ($absensiValid->isEmpty()) {
            return back()->with('error', 'Tidak ada data absensi valid untuk bulan ini.');
        }

        DB::transaction(function () use ($absensiValid, $bulan, $tahun) {
            foreach ($absensiValid as $id_tentor => $daftarAbsen) {
                $totalHadir = $daftarAbsen->count();
                $totalGaji = 0;

                foreach ($daftarAbsen as $absen) {
                    // Ambil tarif dari kelas terkait
                    $totalGaji += $absen->jadwal->kelas->tarif_per_hadir;
                }

                // Buat ID Gaji unik, misal: G-T001-022026
                $id_gaji = "G-" . $id_tentor . "-" . $bulan . $tahun;

                $existing = Gaji::where('id_gaji', $id_gaji)->first();
                Gaji::updateOrCreate(
                    ['id_gaji' => $id_gaji],
                    [
                        'id_tentor' => $id_tentor,
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'total_hadir' => $totalHadir,
                        'total_gaji' => $totalGaji,
                        'status_pembayaran' => $existing ? $existing->status_pembayaran : 'menunggu'
                    ]
                );
            }
        });

        return back()->with('success', 'Gaji bulan ini berhasil dihitung otomatis!');
    }

    /**
     * Konfirmasi Pembayaran (Hanya role kepala/admin)
     */
    public function update(Request $request, string $id)
    {
        if(auth()->user()->role != 'kepala'){
            abort(403, 'Akses ditolak');
        }

        $gaji = Gaji::findOrFail($id);

        $gaji->update([
            'status_pembayaran' => 'dibayar',
            'tanggal_bayar' => now()
        ]);

        return back()->with('success', 'Pembayaran gaji berhasil dikonfirmasi.');
    }

    public function bayarSemua(Request $request)
    {
        if(auth()->user()->role != 'kepala'){
            abort(403, 'Akses ditolak');
        }

        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $updated = Gaji::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('status_pembayaran', 'menunggu')
            ->update([
                'status_pembayaran' => 'dibayar',
                'tanggal_bayar' => now()
            ]);

        if($updated == 0){
            return back()->with('error', 'Tidak ada gaji yang perlu dibayar.');
        }

        return back()->with('success', 'Semua gaji berhasil dibayar.');
    }

    public function slip($id)
    {
        $gaji = Gaji::with('tentor')->findOrFail($id);

        $detail = Absensi::with(['jadwal.kelas'])
            ->where('id_tentor', $gaji->id_tentor)
            ->where('status', 'valid')
            ->whereMonth('tanggal', $gaji->bulan)
            ->whereYear('tanggal', $gaji->tahun)
            ->whereDate('tanggal', '<=', $gaji->tanggal_bayar)
            ->get();

        $totalGaji = $detail->sum(function ($item) {
            return $item->jadwal->kelas->tarif_per_hadir ?? 0;
        });

        $totalHadir = $detail->count();

        $pdf = Pdf::loadView(
            'gaji.slip',
            compact('gaji', 'detail', 'totalGaji', 'totalHadir')
        );

        return $pdf->download(
            'Slip-Gaji-' . $gaji->tentor->nama_tentor . '.pdf'
        );
    }
}