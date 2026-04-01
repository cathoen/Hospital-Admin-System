<?php

namespace App\Http\Controllers;

use App\Models\Perawat;
use App\Models\Jadwal;
use App\Models\Bangsal;
use DateTime;
use Illuminate\Routing\Controller as Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $perawats = Perawat::with('sertifikasis')->orderBy('lama_kerja', 'DESC')->get();

        return view('admin.index', [
            'title' => 'Homepage',
            'perawats' => $perawats,
        ]);
    }

    public function jadwal()
    {
        $dates = Jadwal::select('tanggal')->distinct()->pluck('tanggal');

        return view('admin.jadwal', [
            'title' => 'Jadwal Perawat',
            'dates' => $dates,
        ]);
    }

    public function getListJadwal(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $jadwals = Jadwal::with(['perawats' => function ($query) {
            $query->withPivot('bangsal_id', 'cuti', 'kepala');
        }])->where('tanggal', $request->date)->get();

        $bangsals = Bangsal::all()->keyBy('id');

        $jadwals->each(function ($jadwal) use ($bangsals) {
            $jadwal->perawats->each(function ($perawat) use ($bangsals) {
                $perawat->pivot->nama_bangsal = $bangsals->get($perawat->pivot->bangsal_id)->nama_bangsal ?? 'Unknown';
            });
        });

        return response()->json($jadwals);
    }

    public function cuti()
    {
        $perawats = Perawat::with(['jadwals'])->get();
        $bangsals = Bangsal::all()->keyBy('id');
        return view('admin.cuti', [
            'title' => 'Validasi Cuti',
            'perawats' => $perawats,
            'bangsals' => $bangsals,
        ]);
    }

    public function getSubstitute(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'bangsal_id' => 'required|exists:bangsals,id',
        ], [
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.date' => 'Tanggal harus berupa format tanggal yang valid.',
            'bangsal_id.required' => 'Bangsal ID harus diisi.',
            'bangsal_id.exists' => 'Bangsal tidak valid.',
        ]);


        $tanggal = $request->tanggal;
        $bangsalId = $request->bangsal_id;
        $kepala = $request->kepala;

        if ($kepala == 1) {
            $perawats = Perawat::whereHas('jadwals', function ($query) use ($tanggal, $bangsalId) {
                $query->where('tanggal', $tanggal)
                    ->where('bangsal_id', $bangsalId)
                    ->where('shift', 4)
                    ->where('kepala', 1);
            })->get();
        } else {
            $perawats = Perawat::whereHas('jadwals', function ($query) use ($tanggal, $bangsalId) {
                $query->where('tanggal', $tanggal)
                    ->where('bangsal_id', $bangsalId)
                    ->where('shift', 4);
            })->get();
        }

        return response()->json($perawats);
    }

    public function substitutePerawat(Request $request)
    {
        try {
            $jadwal_baru = $request->jadwal_baru;
            $perawat_id = $request->perawat_id;
            $tanggal = $request->tanggal;
            $bangsalId = $request->bangsal_id;
            $perawat_cuti = $request->perawat_cuti;
            $kepala = $request->kepala;

            $perawat = Perawat::findOrFail($perawat_id);
            $perawat_cuti_id = Perawat::findOrFail($perawat_cuti);

            $jadwal_lama = $perawat->jadwals()->where('tanggal', $tanggal)
                ->wherePivot('bangsal_id', $bangsalId)
                ->where('shift', 4)
                ->first();

            $jadwal = $perawat_cuti_id->jadwals()->where('jadwal_id', $jadwal_baru)
                ->first();

            if ($jadwal_lama) {
                if ($kepala == 0) {
                    $perawat->jadwals()->updateExistingPivot($jadwal_lama->id, [
                        'kepala' => 0,
                    ]);
                }

                $perawat->jadwals()->updateExistingPivot($jadwal_lama->id, [
                    'jadwal_id' => $jadwal_baru,
                    'cuti' => 4
                ]);

                $perawat_cuti_id->jadwals()->updateExistingPivot($jadwal->id, [
                    'cuti' => 3
                ]);

                $perawat_cuti_id->decrement('sisa_cuti', 1);

                return response()->json(['success' => true]);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function tolakCuti(Request $request)
    {
        try {
            $perawat = $request->perawat;
            $jadwal = $request->jadwal;

            $perawat = Perawat::findOrFail($perawat);

            $jadwal = $perawat->jadwals()->where('jadwal_id', $jadwal)
                ->first();

            if ($jadwal) {
                $perawat->jadwals()->updateExistingPivot($jadwal->id, [
                    'cuti' => 2
                ]);

                return response()->json(['success' => true]);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function generateJadwal(Request $request)
    {
        ini_set('max_execution_time', '300');
        $awal = new DateTime('01-' . $request->bulan . '-' . $request->tahun);
        $akhir = new DateTime('30-' . $request->bulan . '-' . $request->tahun);

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('jadwal_perawat')->truncate();
        Jadwal::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        for ($i = $awal; $i <= $akhir; $i->modify('+1 day')) {
            for ($j = 1; $j <= 4; $j++) {
                Jadwal::create([
                    'tanggal' => $i->format('Y-m-d'),
                    'shift' => $j
                ]);
            }
        }


        $perawats = Perawat::with('sertifikasis')->get();
        $data = [];

        foreach ($perawats as $perawat) {
            $sertifikasi = $perawat->sertifikasis->toArray();
            if (count($sertifikasi) == 1) {
                $data[] = $perawat->id . ',' . $perawat->nama_perawat . ',' . $perawat->lama_kerja . ',' . $perawat->senioritas . ',' . $sertifikasi[0]['nama_sertifikasi'];
            } elseif (count($sertifikasi) == 2) {
                $data[] = $perawat->id . ',' . $perawat->nama_perawat . ',' . $perawat->lama_kerja . ',' . $perawat->senioritas . ',' . $sertifikasi[0]['nama_sertifikasi'] . '-' . $sertifikasi[1]['nama_sertifikasi'];
            } elseif (count($sertifikasi) == 3) {
                $data[] = $perawat->id . ',' . $perawat->nama_perawat . ',' . $perawat->lama_kerja . ',' . $perawat->senioritas . ',' . $sertifikasi[0]['nama_sertifikasi'] . '-' . $sertifikasi[1]['nama_sertifikasi'] . '-' . $sertifikasi[2]['nama_sertifikasi'];
            }
        }

        $content = implode("\n", $data);

        Storage::disk('local')->put('public/test.txt', $content);

        $content = shell_exec("python " . app_path() . "/http/controllers/Python/fixingpso.py");

        return redirect()->route('admin.jadwal')->with('success', 'Berhasil melakukan generate jadwal !');
    }
}
