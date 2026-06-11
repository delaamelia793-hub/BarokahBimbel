<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Tentor;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();

        $start_date = $request->start_date
            ?: $now->copy()->startOfWeek(Carbon::MONDAY)->format('Y-m-d');

        $end_date = $request->end_date
            ?: $now->copy()->startOfWeek(Carbon::MONDAY)->addDays(5)->format('Y-m-d');

        $kelas = Kelas::all();

        $jadwalRaw = Jadwal::with(['kelas', 'tentor', 'absensi'])
            ->whereBetween('tanggal', [$start_date, $end_date])
            ->get();

        // MATRIX
        $matrix = [];

        foreach ($jadwalRaw as $j) {
            $matrix[$j->id_kelas][$j->hari] = $j;
        }

        // HARI DINAMIS BERDASARKAN FILTER
        $hariIndonesia = [
            'Monday'    => 'senin',
            'Tuesday'   => 'selasa',
            'Wednesday' => 'rabu',
            'Thursday'  => 'kamis',
            'Friday'    => 'jumat',
            'Saturday'  => 'sabtu',
        ];

        $daftar_hari = [];

        $periode = CarbonPeriod::create($start_date, $end_date);

        foreach ($periode as $tanggal) {

            $hariEnglish = $tanggal->format('l');

            if (isset($hariIndonesia[$hariEnglish])) {
                $daftar_hari[] = $hariIndonesia[$hariEnglish];
            }
        }

        $daftar_hari = array_unique($daftar_hari);

        return view('jadwal.index', compact(
            'matrix',
            'kelas',
            'daftar_hari',
            'start_date',
            'end_date'
        ));
    }

    public function create()
    {
        $lastJadwal = Jadwal::orderBy('id_jadwal', 'desc')->first();

        if (!$lastJadwal) {
            $newId = 'JAD001';
        } else {
            $lastId = substr($lastJadwal->id_jadwal, 3);
            $newId = 'JAD' . str_pad((int)$lastId + 1, 3, '0', STR_PAD_LEFT);
        }

        $kelas = Kelas::all();

        $tentor = Tentor::where('status_tentor', 'aktif')->get();

        return view('jadwal.create', compact('newId', 'kelas', 'tentor'));
    }

    public function getTentorByTanggal(Request $request)
    {
        $tanggal = $request->tanggal;

        $tentorDipakai = DB::table('jadwal_tentor')
            ->join('jadwal', 'jadwal.id_jadwal', '=', 'jadwal_tentor.id_jadwal')
            ->where('jadwal.tanggal', $tanggal)
            ->pluck('jadwal_tentor.id_tentor');

        $tentor = Tentor::where('status_tentor', 'aktif')
            ->whereNotIn('id_tentor', $tentorDipakai)
            ->get();

        return response()->json($tentor);
    }

    public function getKelasByTanggal(Request $request)
    {
        $tanggal = $request->tanggal;

        $kelasDipakai = Jadwal::where('tanggal', $tanggal)
            ->pluck('id_kelas');

        $kelas = Kelas::whereNotIn('id_kelas', $kelasDipakai)
            ->get();

        return response()->json($kelas);
    }

    public function store(Request $request)
    {
        $rules = [
            'id_jadwal' => 'required|unique:jadwal,id_jadwal',
            'id_kelas'  => 'required',
            'tanggal'   => 'required|date',
            'id_tentor' => 'required|array'
        ];

        $messages = [
            'id_jadwal.required' => 'ID Jadwal wajib diisi.',
            'id_jadwal.unique'   => 'ID Jadwal sudah digunakan.',
            'id_kelas.required'  => 'Silakan pilih kelas.',
            'tanggal.required'   => 'Tanggal wajib diisi.',
            'tanggal.date'       => 'Format tanggal tidak valid.',
            'id_tentor.required' => 'Pilih minimal satu tentor.'
        ];

        $request->validate($rules, $messages);

        DB::transaction(function () use ($request) {

            $hari = Carbon::parse($request->tanggal)
                ->locale('id')
                ->translatedFormat('l');

            $jadwal = Jadwal::create([
                'id_jadwal' => $request->id_jadwal,
                'id_kelas'  => $request->id_kelas,
                'hari'      => strtolower($hari),
                'tanggal'   => $request->tanggal,
            ]);

            $jadwal->tentor()->attach($request->id_tentor);
        });

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $jadwal = Jadwal::with(['tentor', 'absensi'])->findOrFail($id);

        if ($jadwal->absensi()->exists()) {
            return redirect()->route('jadwal.index')
                ->with('error', 'Tidak bisa edit, tentor sudah absensi');
        }

        $kelas = Kelas::all();

        $tentor = Tentor::where('status_tentor', 'aktif')->get();

        $selectedTentors = $jadwal->tentor
            ->pluck('id_tentor')
            ->toArray();

        return view('jadwal.update', compact(
            'jadwal',
            'kelas',
            'tentor',
            'selectedTentors'
        ));
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        if ($jadwal->absensi()->exists()) {
            return redirect()->back()
                ->with('error', 'Tidak bisa diubah, tentor sudah absensi');
        }

        $rules = [
            'id_kelas'  => 'required',
            'tanggal'   => 'required|date',
            'id_tentor' => 'required|array'
        ];

        $messages = [
            'id_kelas.required' => 'Silakan pilih kelas.',
            'tanggal.required'  => 'Tanggal wajib diisi.',
            'tanggal.date'      => 'Format tanggal tidak valid.',
            'id_tentor.required'=> 'Pilih minimal satu tentor.'
        ];

        $request->validate($rules, $messages);

        DB::transaction(function () use ($request, $jadwal) {

            $hari = Carbon::parse($request->tanggal)
                ->locale('id')
                ->translatedFormat('l');

            $jadwal->update([
                'id_kelas' => $request->id_kelas,
                'hari'     => strtolower($hari),
                'tanggal'  => $request->tanggal,
            ]);

            $jadwal->tentor()->sync($request->id_tentor);
        });

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        if ($jadwal->absensi()->exists()) {
            return redirect()->back()
                ->with('error', 'Tidak bisa dihapus, tentor sudah absensi');
        }

        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}