<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tentor;
use App\Models\Absensi;
use App\Models\Cuti;
use App\Models\Gaji;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $totalTentor = Tentor::where('status_tentor', 'aktif')->count();

        $absensiHariIni = Absensi::whereDate('tanggal', $today)
                            ->where('status', 'valid')
                            ->count();

        $cutiMenunggu = Cuti::where('status', 'menunggu')->count();

        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        $totalGajiBulanIni = Gaji::where('bulan', $bulan)
                            ->where('tahun', $tahun)
                            ->sum('total_gaji');
        $hadir = Absensi::whereDate('tanggal', $today)->where('status', 'valid')->count();
        $menunggu = Absensi::whereDate('tanggal', $today)->where('status', 'menunggu')->count();
        $ditolak = Absensi::whereDate('tanggal', $today)->where('status', 'ditolak')->count();

        $cutiRaw = Cuti::selectRaw('MONTH(tanggal_mulai) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->pluck('total','bulan');

        $cutiPerBulan = [];
        for ($i = 1; $i <= 12; $i++) {
            $cutiPerBulan[] = $cutiRaw[$i] ?? 0;
        }

        $labelBulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        $absensiPerTentor = Absensi::with('tentor')
            ->where('status', 'valid')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get()
            ->groupBy('id_tentor')
            ->map(function ($items) {
                return [
                    'nama' => $items->first()->tentor->nama_tentor ?? '-',
                    'total' => $items->count()
                ];
            })
            ->values();

        $gajiPerTentor = Gaji::with('tentor')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()
            ->map(function ($item) {
                return [
                    'nama' => $item->tentor->nama_tentor ?? '-',
                    'total' => $item->total_gaji
                ];
            });

        return view('dashboard', compact(
            'totalTentor',
            'absensiHariIni',
            'cutiMenunggu',
            'totalGajiBulanIni',
            'hadir',
            'menunggu',
            'ditolak',
            'cutiPerBulan',
            'labelBulan',
            'absensiPerTentor',
            'gajiPerTentor'
        ));
    }
}