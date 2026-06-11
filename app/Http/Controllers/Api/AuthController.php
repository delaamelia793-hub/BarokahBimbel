<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Absensi;
use App\Models\Cuti;
use App\Models\Tentor;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Gaji;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // ===============================
    // LOGIN TENTOR
    // ===============================
    public function loginTentor(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $user = User::where('username', $request->username)
            ->where('role', 'tentor')
            ->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ]);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Password salah'
            ]);
        }

        $tentor = Tentor::where('id_user', $user->id)->first();

        if (!$tentor) {
            return response()->json([
                'status' => false,
                'message' => 'Data tentor tidak ditemukan'
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'data' => [
                'id_user' => $user->id,
                'id_tentor' => $tentor->id_tentor,
                'nama_tentor' => $tentor->nama_tentor,
                'foto_profil' => $tentor->foto_profil
                    ? url('storage/'.$tentor->foto_profil)
                    : null
            ]
        ]);
    }

    // ===============================
    // DASHBOARD TENTOR 
    // ===============================
    public function dashboardTentor($id)
    {
        $today = date('Y-m-d');
        $bulan = date('m');
        $tahun = date('Y');

        // ======================
        // TOTAL JADWAL BULAN INI
        // ======================
        $totalJadwal = DB::table('jadwal_tentor')
            ->join('jadwal', 'jadwal.id_jadwal', '=', 'jadwal_tentor.id_jadwal')
            ->where('jadwal_tentor.id_tentor', $id)
            ->whereMonth('jadwal.tanggal', $bulan)
            ->whereYear('jadwal.tanggal', $tahun)
            ->whereDate('jadwal.tanggal', '<=', $today)

            ->count();

        // ======================
        // HADIR (VALID)
        // ======================
        $hadir = Absensi::where('id_tentor', $id)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->where('status', 'valid')
            ->count();

        // ======================
        // CUTI (RANGE TANGGAL)
        // ======================
        $cuti = Cuti::where('id_tentor', $id)
            ->where('status', 'disetujui')
            ->where(function($q) use ($bulan, $tahun) {
                $q->whereMonth('tanggal_mulai', $bulan)
                ->whereYear('tanggal_mulai', $tahun)
                ->orWhereMonth('tanggal_selesai', $bulan)
                ->whereYear('tanggal_selesai', $tahun);
            })
            ->count();

        // ======================
        // TIDAK HADIR 
        // ======================
        $tidak_hadir = $totalJadwal - $hadir - $cuti;

        if ($tidak_hadir < 0) {
            $tidak_hadir = 0;
        }

        // ======================
        // TOTAL GAJI BULAN INI
        // ======================
        $total_gaji = DB::table('absensi')
            ->join('jadwal','jadwal.id_jadwal','=','absensi.id_jadwal')
            ->join('kelas','kelas.id_kelas','=','jadwal.id_kelas')
            ->where('absensi.id_tentor',$id)
            ->whereMonth('absensi.tanggal', $bulan)
            ->whereYear('absensi.tanggal', $tahun)
            ->where('absensi.status','valid')
            ->sum('kelas.tarif_per_hadir');

        // ======================
        // JADWAL HARI INI (SAJA)
        // ======================
        $jadwalHariIni = DB::table('jadwal_tentor')
            ->join('jadwal', 'jadwal.id_jadwal', '=', 'jadwal_tentor.id_jadwal')
            ->join('kelas', 'kelas.id_kelas', '=', 'jadwal.id_kelas')
            ->where('jadwal_tentor.id_tentor', $id)
            ->whereDate('jadwal.tanggal', $today)
            ->select(
                'jadwal.id_jadwal',
                'kelas.nama_kelas',
                'jadwal.hari',
                'jadwal.tanggal'
            )
            ->get();

        return response()->json([
            'status' => true,
            'data' => [
                'hadir' => $hadir,
                'tidak_hadir' => $tidak_hadir,
                'cuti' => $cuti,
                'total_gaji' => $total_gaji ?? 0,
                'jadwal_hari_ini' => $jadwalHariIni
            ]
        ]);
    }

    // ===============================
    // PROFIL TENTOR
    // ===============================
    public function profilTentor($id)
    {
        $tentor = Tentor::where('id_tentor', $id)->first();

        if (!$tentor) {
            return response()->json([
                'status' => false,
                'message' => 'Data tentor tidak ditemukan'
            ]);
        }

        $user = User::find($tentor->id_user);

        return response()->json([
            'status' => true,
            'data' => [
                'id_tentor'           => $tentor->id_tentor,
                'nama_tentor'         => $tentor->nama_tentor,
                'alamat'              => $tentor->alamat,
                'no_hp'               => $tentor->no_hp,
                'status_tentor'       => $tentor->status_tentor,
                'foto_profil'         => $tentor->foto_profil
                                            ? url('storage/' . $tentor->foto_profil)
                                            : null,
                'is_default_password' => $user ? (bool) $user->is_default_password : false, 
            ]
        ]);
    }

    // ===============================
    // UPDATE PROFIL TENTOR
    // ===============================
    public function updateProfil(Request $request, $id)
    {
        $tentor = Tentor::where('id_tentor', $id)->first();

        if (!$tentor) {
            return response()->json([
                'status' => false,
                'message' => 'Data tentor tidak ditemukan'
            ]);
        }

        $user = User::find($tentor->id_user);

        // Update data tentor
        if ($request->has('nama_tentor')) $tentor->nama_tentor = $request->nama_tentor;
        if ($request->has('alamat'))      $tentor->alamat      = $request->alamat;
        if ($request->has('no_hp'))       $tentor->no_hp       = $request->no_hp;

        // Upload foto — konsisten dengan cara project (storage/public)
        if ($request->hasFile('foto_profil')) {
            if ($tentor->foto_profil && \Storage::disk('public')->exists($tentor->foto_profil)) {
                \Storage::disk('public')->delete($tentor->foto_profil);
            }
            $tentor->foto_profil = $request->file('foto_profil')->store('tentor', 'public');
        }

        $tentor->save();

        // Update password jika diisi
        if ($request->filled('password')) {
            if ($user) {
                $user->password = Hash::make($request->password);
                $user->is_default_password = false; 
                $user->save();
            }
        }

        return response()->json([
            'status'  => true,
            'message' => 'Profil berhasil diupdate'
        ]);
    }

    // ===============================
    // JADWAL TENTOR 
    // ===============================
    public function jadwalTentor($id)
    {
        $today = now()->setTimezone('Asia/Jakarta');
        //$today = \Carbon\Carbon::parse('2026-06-02');
        $start = $today->copy()->startOfDay();
        $end = $today->copy()->endOfWeek();
        $jadwal = DB::table('jadwal_tentor')
            ->join('jadwal', 'jadwal.id_jadwal', '=', 'jadwal_tentor.id_jadwal')
            ->join('kelas', 'kelas.id_kelas', '=', 'jadwal.id_kelas')
            ->leftJoin('absensi', function ($join) use ($id, $today) {
                $join->on('absensi.id_jadwal', '=', 'jadwal.id_jadwal')
                    ->where('absensi.id_tentor', '=', $id)
                    ->whereDate('absensi.tanggal', '=', $today);
            })
            ->where('jadwal_tentor.id_tentor', $id)

            //FILTER JADWAL 
            ->whereDate('jadwal.tanggal', '>=', $start)
            ->whereDate('jadwal.tanggal', '<=', $end)

            ->select(
                'jadwal.id_jadwal',
                'kelas.nama_kelas',
                'jadwal.hari',
                'jadwal.tanggal',
                DB::raw("
                    CASE
                        WHEN absensi.id_absensi IS NULL THEN 'belum'
                        WHEN absensi.status = 'menunggu' THEN 'menunggu'
                        WHEN absensi.status = 'valid' THEN 'valid'
                        WHEN absensi.status = 'ditolak' THEN 'ditolak'
                    END as status_absen
                ")
            )

            ->orderBy('jadwal.tanggal','asc')
            ->get();

        return response()->json([
            'status'=>true,
            'data'=>$jadwal
        ]);
    }

    // ===============================
    // ABSENSI
    // ===============================
    public function absensi(Request $request)
    {
        $request->validate([
            'id_tentor'      => 'required',
            'id_jadwal'      => 'required',
            'foto_bukti'     => 'required|image',
            'foto_kegiatan'  => 'required|image',
            'catatan'        => 'nullable|string',
            'latitude'       => 'required',
            'longitude'      => 'required'
        ]);

        $tanggal = now()->toDateString();
        //$tanggal = "2026-06-02";
        $jamAsli = now()->format('H:i:s');
        // JAM
        $jamSekarang = "14:40:00";

        $jamMulai = "14:00:00";
        $jamSelesai = "16:00:00";

        if ($jamSekarang < $jamMulai || $jamSekarang > $jamSelesai) {
            return response()->json([
                'status' => false,
                'message' => 'Diluar Jam Absensi',
                'jam_sekarang' => $jamSekarang
            ], 403);
        }

        // ===============================
        // KOORDINAT BIMBEL
        // ===============================
        //Kampus
        $latitudeBimbel = -7.802123;
        $longitudeBimbel = 111.980087;

        //rumah
        //$latitudeBimbel = -7.645660;
        //$longitudeBimbel = 111.883910;

        // ===============================
        // HITUNG JARAK
        // ===============================
        $earthRadius = 6371000;
        $latFrom = deg2rad($latitudeBimbel);
        $lonFrom = deg2rad($longitudeBimbel);
        $latTo = deg2rad($request->latitude);
        $lonTo = deg2rad($request->longitude);
        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;
        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) *
            pow(sin($lonDelta / 2), 2)
        ));
        $jarak = $angle * $earthRadius;

        // ===============================
        // VALIDASI LOKASI
        // ===============================
        $maksimalJarak = 100;
        if ($jarak > $maksimalJarak) {
            return response()->json([
                'status' => false,
                'message' => 'Anda berada terlalu jauh dari lokasi bimbel',
                'jarak' => round($jarak) . ' meter'
            ], 403);
        }
        $statusLokasi = 'sesuai';
        // ===============================
        // CEK JADWAL HARI INI
        // ===============================
        $jadwal = DB::table('jadwal_tentor')
            ->join(
                'jadwal',
                'jadwal.id_jadwal',
                '=',
                'jadwal_tentor.id_jadwal'
            )
            ->where(
                'jadwal_tentor.id_tentor',
                $request->id_tentor
            )
            ->where(
                'jadwal.id_jadwal',
                $request->id_jadwal
            )
            ->whereDate(
                'jadwal.tanggal',
                $tanggal
            )
            ->select('jadwal.*')
            ->first();
        if (!$jadwal) {
            return response()->json([
                'status' => false,
                'message' => 'Tidak ada jadwal hari ini'
            ], 403);
        }
        // ===============================
        // CEK SUDAH ABSEN
        // ===============================
        $cek = Absensi::where(
                'id_tentor',
                $request->id_tentor
            )
            ->where(
                'id_jadwal',
                $request->id_jadwal
            )
            ->whereDate(
                'tanggal',
                $tanggal
            )
            ->first();
        if ($cek) {
            return response()->json([
                'status' => false,
                'message' => 'Anda sudah absen hari ini'
            ]);
        }
        // ===============================
        // GENERATE ID
        // ===============================
        $last = Absensi::orderBy(
            'id_absensi',
            'desc'
        )->first();
        if (!$last) {
            $id = "ABS001";
        } else {
            $num = (int) substr(
                $last->id_absensi,
                3
            ) + 1;
            $id = "ABS" .
                str_pad(
                    $num,
                    3,
                    "0",
                    STR_PAD_LEFT
                );
        }
        // ===============================
        // UPLOAD FOTO BUKTI
        // ===============================
        $fotoBukti = null;
        if ($request->hasFile('foto_bukti')) {
            $foto = $request->file('foto_bukti');
            $fotoBukti =
                time() .
                '_bukti.' .
                $foto->getClientOriginalExtension();
            $foto->move(
                public_path('foto_absensi'),
                $fotoBukti
            );
        }
        // ===============================
        // UPLOAD FOTO KEGIATAN
        // ===============================
        $fotoKegiatan = null;
        if ($request->hasFile('foto_kegiatan')) {

            $foto2 = $request->file('foto_kegiatan');

            $fotoKegiatan =
                time() .
                '_kegiatan.' .
                $foto2->getClientOriginalExtension();

            $foto2->move(
                public_path('foto_kegiatan'),
                $fotoKegiatan
            );
        }

        // ===============================
        // SIMPAN ABSENSI
        // ===============================
        $absensi = Absensi::create([
            'id_absensi'     => $id,
            'id_tentor'      => $request->id_tentor,
            'id_jadwal'      => $request->id_jadwal,
            'tanggal'        => $tanggal,
            'jam_masuk'      => $jamSekarang,
            'foto_bukti'     => $fotoBukti,
            'foto_kegiatan'  => $fotoKegiatan,
            'catatan'        => $request->catatan,
            'status'         => 'menunggu',
            'latitude'       => $request->latitude,
            'longitude'      => $request->longitude,
            'jarak'          => round($jarak),
            'status_lokasi'  => $statusLokasi
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Absensi berhasil dikirim',
            'data' => $absensi
        ]);
    }
    // ===============================
    // CEK ABSENSI HARI INI
    // ===============================
    public function cekAbsensiHariIni($id)
    {
        $tanggal = now()->toDateString();

        $absensi = Absensi::where('id_tentor', $id)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if (!$absensi) {

            return response()->json([
                'status' => false,
                'message' => 'Belum absen',
                'data' => null
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Sudah absen',
            'data' => $absensi
        ]);
    }

    // ===============================
    // RIWAYAT ABSENSI
    // ===============================
    public function riwayatAbsensi(Request $request, $id)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
        ]);

        $query = DB::table('absensi')
            ->join('jadwal','jadwal.id_jadwal','=','absensi.id_jadwal')
            ->join('kelas','kelas.id_kelas','=','jadwal.id_kelas')
            ->where('absensi.id_tentor',$id);

        if (!empty($request->tanggal_mulai) && !empty($request->tanggal_selesai)) {
            $query->whereBetween('absensi.tanggal', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ]);
        }

        $data = $query->select(
            'absensi.id_absensi',
            'kelas.nama_kelas',
            'jadwal.hari',
            'absensi.tanggal',
            'absensi.jam_masuk',
            'absensi.status',
            DB::raw("CONCAT('".url('/foto_absensi')."/', absensi.foto_bukti) as foto_bukti")
        )
        ->orderBy('absensi.tanggal','desc')
        ->get();

        return response()->json([
            'status'=>true,
            'data'=>$data
        ]);
    }
    // ===============================
    // CUTI
    // ===============================
    public function ajukanCuti(Request $request)
    {
        $request->validate([
            'id_tentor' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'alasan' => 'required',
            'bukti' => 'nullable|image|max:2048' // 🔥 support upload
        ]);

        // ===============================
        // VALIDASI TANGGAL
        // ===============================
        if ($request->tanggal_selesai < $request->tanggal_mulai) {
            return response()->json([
                'status' => false,
                'message' => 'Tanggal selesai tidak boleh sebelum tanggal mulai'
            ]);
        }

        // ===============================
        // CEK BENTROK
        // ===============================
        $cek = Cuti::where('id_tentor', $request->id_tentor)
            ->where(function($q) use ($request) {
                $q->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai]);
            })
            ->first();

        if ($cek) {
            return response()->json([
                'status' => false,
                'message' => 'Tanggal cuti bentrok'
            ]);
        }

        // ===============================
        // GENERATE ID
        // ===============================
        $last = Cuti::orderBy('id_cuti','desc')->first();

        if (!$last) {
            $id = "CUT001";
        } else {
            $num = (int) substr($last->id_cuti,3) + 1;
            $id = "CUT".str_pad($num,3,"0",STR_PAD_LEFT);
        }

        // ===============================
        // UPLOAD BUKTI
        // ===============================
        $buktiPath = null;

        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');

            $namaFile = time().'_'.$file->getClientOriginalName();

            // simpan ke public/bukti_cuti
            $file->move(public_path('bukti_cuti'), $namaFile);

            $buktiPath = $namaFile;
        }

        // ===============================
        // SIMPAN DATA
        // ===============================
        $cuti = Cuti::create([
            'id_cuti' => $id,
            'id_tentor' => $request->id_tentor,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            'bukti' => $buktiPath,
            'status' => 'menunggu'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pengajuan cuti berhasil',
            'data' => [
                'id_cuti' => $cuti->id_cuti,
                'tanggal_mulai' => $cuti->tanggal_mulai,
                'tanggal_selesai' => $cuti->tanggal_selesai,
                'alasan' => $cuti->alasan,
                'status' => $cuti->status,
                'bukti_url' => $buktiPath 
                    ? url('bukti_cuti/'.$buktiPath) 
                    : null
            ]
        ]);
    }

    // ===============================
    // RIWAYAT CUTI
    // ===============================
    public function riwayatCuti($id)
    {
        $data = Cuti::where('id_tentor', $id)
            ->orderBy('tanggal_mulai','desc')
            ->get()
            ->map(function($item){

                return [
                    'id_cuti' => $item->id_cuti,
                    'tanggal_mulai' => $item->tanggal_mulai,
                    'tanggal_selesai' => $item->tanggal_selesai,
                    'alasan' => $item->alasan,
                    'status' => $item->status,
                    'bukti_url' => $item->bukti 
                        ? url('bukti_cuti/'.$item->bukti) 
                        : null
                ];
            });

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    // ===============================
    // GAJI
    // ===============================
    public function gajiTentor(Request $request, $id)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $gaji = DB::table('gaji')
            ->where('id_tentor', $id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        $detail = DB::table('absensi')
            ->join('jadwal','jadwal.id_jadwal','=','absensi.id_jadwal')
            ->join('kelas','kelas.id_kelas','=','jadwal.id_kelas')
            ->where('absensi.id_tentor',$id)
            ->where('absensi.status','valid')
            ->whereMonth('absensi.tanggal', $bulan)
            ->whereYear('absensi.tanggal', $tahun)
            ->select(
                'absensi.tanggal',
                'kelas.nama_kelas',
                'kelas.tarif_per_hadir'
            )
            ->orderBy('absensi.tanggal','asc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'total_hadir' => $gaji->total_hadir ?? 0,
                'total_gaji' => $gaji->total_gaji ?? 0,
                'status_pembayaran' => $gaji->status_pembayaran ?? 'menunggu',
                'tanggal_bayar' => $gaji->tanggal_bayar ?? null,
                'tanggal_diterima' => $gaji->tanggal_diterima ?? null,
                'detail' => $detail
            ]
        ]);
    }
    // GAJI
    public function slipApi(Request $request, $id)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        $gaji = Gaji::with('tentor')
            ->where('id_tentor', $id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if (!$gaji) {
            return response()->json([
                'status' => false,
                'message' => 'Data gaji tidak ditemukan'
            ], 404);
        }

        $detail = Absensi::with(['jadwal.kelas'])
            ->where('id_tentor', $id)
            ->where('status', 'valid')
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->whereDate('tanggal', '<=', $gaji->tanggal_bayar)
            ->get();

        $totalHadir = $detail->count();

        $totalGaji = $detail->sum(function ($item) {
            return $item->jadwal->kelas->tarif_per_hadir ?? 0;
        });

        $pdf = Pdf::loadView(
            'gaji.slip',
            compact(
                'gaji',
                'detail',
                'totalHadir',
                'totalGaji'
            )
        );

        return response(
            $pdf->output(),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="slip-gaji.pdf"'
            ]
        );
    }

    //KonfirmasiGaji
    public function konfirmasiGaji($id)
    {
        $gaji = Gaji::find($id);

        if (!$gaji) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        // hanya bisa kalau sudah dibayar
        if ($gaji->status_pembayaran != 'dibayar') {
            return response()->json([
                'status' => false,
                'message' => 'Gaji belum dibayar'
            ]);
        }

        $gaji->update([
            'status_pembayaran' => 'diterima',
            'tanggal_diterima' => now()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Gaji berhasil dikonfirmasi'
        ]);
    }
}