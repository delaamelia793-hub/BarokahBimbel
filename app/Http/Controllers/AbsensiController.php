<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiController extends Controller
{
    // =========================
    // LIST ABSENSI
    // =========================
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?: now()->format('Y-m-d');
        $search  = $request->search;

        $absensi = Absensi::with(['tentor', 'jadwal.kelas'])
            ->whereDate('tanggal', $tanggal)

            ->when($search, function ($query, $search) {

                $query->whereHas('tentor', function ($q) use ($search) {

                    $q->where(
                        'nama_tentor',
                        'like',
                        "%{$search}%"
                    );

                })->orWhereHas('jadwal.kelas', function ($q) use ($search) {

                    $q->where(
                        'nama_kelas',
                        'like',
                        "%{$search}%"
                    );

                });

            })

            ->orderBy('jam_masuk', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view(
            'absensi.index',
            compact('absensi', 'tanggal', 'search')
        );
    }

    // =========================
    // UPDATE STATUS ABSENSI
    // =========================
    public function updateStatus(Request $request, $id)
    {
        if (auth()->user()->role != 'admin') {

            abort(403, 'Akses ditolak');
        }

        $request->validate([
            'status' => 'required|in:valid,ditolak'
        ]);

        $absensi = Absensi::findOrFail($id);

        $absensi->update([
            'status' => $request->status
        ]);

        return back()->with(
            'success',

            $request->status == 'valid'
                ? 'Absensi berhasil divalidasi'
                : 'Absensi berhasil ditolak'
        );
    }

    // =========================
    // CETAK PDF
    // =========================
    public function cetakPdf(Request $request)
    {
        $bulan = $request->bulan ?: now()->format('Y-m');

        $absensi = Absensi::with([
                'tentor',
                'jadwal.kelas'
            ])

            ->whereMonth(
                'tanggal',
                date('m', strtotime($bulan))
            )

            ->whereYear(
                'tanggal',
                date('Y', strtotime($bulan))
            )

            ->get();

        $pdf = Pdf::loadView(
            'absensi.pdf',
            compact('absensi', 'bulan')
        );

        return $pdf->download(
            'laporan-absensi-' . $bulan . '.pdf'
        );
    }
}