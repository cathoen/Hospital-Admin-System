<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as Controller;
use Illuminate\Http\Request;
use App\Models\Perawat;
use App\Models\Jadwal;
use App\Models\Bangsal;

class UserController extends Controller
{
    public function index()
    {
        $id_perawat = session('perawat');
        $nama = Perawat::where('id', $id_perawat)->first()->nama_perawat;

        return view('perawat.index', [
            'title' => 'Home',
            'nama' => $nama
        ]);
    }
    public function jadwal()
    {
        $dates = Jadwal::select('tanggal')->distinct()->pluck('tanggal');

        return view('perawat.jadwal', [
            'title' => 'Jadwal Perawat',
            'dates' => $dates,
        ]);
    }


    public function getJadwalByDate(Request $request)
    {
        $perawatId = session('perawat');

        $jadwals = Jadwal::where('tanggal', $request->date)
            ->whereHas('perawats', function ($query) use ($perawatId) {
                $query->where('perawat_id', $perawatId)
                    ->whereIn('cuti', [0, 1, 2, 4]);
            })
            ->with(['perawats' => function ($query) use ($perawatId) {
                $query->where('perawat_id', $perawatId)
                    ->withPivot('bangsal_id', 'cuti', 'kepala');
            }])
            ->get();

        $bangsals = Bangsal::all()->keyBy('id');
        $jadwals->each(function ($jadwal) use ($bangsals, $perawatId) {
            $jadwal->perawats = $jadwal->perawats->filter(function ($perawat) use ($perawatId) {
                return $perawat->id == $perawatId;
            });
            $jadwal->perawats->each(function ($perawat) use ($bangsals) {
                $perawat->pivot->nama_bangsal = $bangsals->get($perawat->pivot->bangsal_id)->nama_bangsal ?? 'Unknown';
            });
        });

        return response()->json($jadwals);
    }

    public function bangsal()
    {
        $perawatId = session('perawat');
        $dates = Jadwal::select('tanggal')->pluck('tanggal');

        // Retrieve all distinct bangsal_ids for the logged-in nurse
        $bangsal = Jadwal::join('jadwal_perawat', 'jadwals.id', '=', 'jadwal_perawat.jadwal_id')
            ->where('jadwal_perawat.perawat_id', $perawatId)
            ->select('jadwal_perawat.bangsal_id')
            ->distinct()
            ->pluck('jadwal_perawat.bangsal_id')
            ->toArray();

        // Store bangsal_ids in session
        session(['bangsal_ids' => $bangsal]);

        return view('perawat.bangsal', [
            'title' => 'Jadwal Bangsal',
            'dates' => $dates,
            'perawatId' => $perawatId,
            'bangsals' => $bangsal,
        ]);
    }



    public function getBangsalByDate(Request $request)
    {
        $perawatId = session('perawat');
        $bangsalIds = session('bangsal_ids');

        // Find the bangsal_id and shift for the logged-in user on the given date
        $jadwalPerawat = Jadwal::join('jadwal_perawat', 'jadwals.id', '=', 'jadwal_perawat.jadwal_id')
            ->where('jadwals.tanggal', $request->date)
            ->where('jadwal_perawat.perawat_id', $perawatId)
            ->select('jadwal_perawat.bangsal_id', 'jadwals.shift')
            ->first();

        if (!$jadwalPerawat) {
            return response()->json([]);
        }

        $bangsalId = $jadwalPerawat->bangsal_id;
        $shift = $jadwalPerawat->shift;

        // Fetch other nurses working on the same bangsal and shift
        $jadwals = Jadwal::where('tanggal', $request->date)
            ->where('shift', $shift)
            ->whereHas('perawats', function ($query) use ($bangsalId) {
                $query->where('bangsal_id', $bangsalId);
            })
            ->with(['perawats' => function ($query) use ($perawatId, $bangsalId) {
                $query->where('bangsal_id', $bangsalId)
                    ->withPivot('bangsal_id', 'cuti', 'kepala');
            }])
            ->get();

        $bangsal = Bangsal::find($bangsalId);

        // Attach bangsal names to perawats
        $jadwals->each(function ($jadwal) use ($bangsal) {
            $jadwal->perawats->each(function ($perawat) use ($bangsal) {
                $perawat->pivot->nama_bangsal = $bangsal->nama_bangsal ?? 'Unknown';
            });
        });

        return response()->json($jadwals);
    }


    public function cuti()
    {
        $dates = Jadwal::select('tanggal')->distinct()->pluck('tanggal');

        $perawatId = session('perawat');

        $jadwals = Jadwal::whereHas('perawats', function ($query) use ($perawatId) {
            $query->where('perawat_id', $perawatId)
                ->whereIn('cuti', [1, 2, 3]);
        })->with(['perawats' => function ($query) use ($perawatId) {
            $query->where('perawat_id', $perawatId)
                ->withPivot('bangsal_id', 'cuti', 'kepala');
        }])->get();

        $bangsals = Bangsal::all()->keyBy('id');
        $jadwals->each(function ($jadwal) use ($bangsals, $perawatId) {
            $jadwal->perawats = $jadwal->perawats->filter(function ($perawat) use ($perawatId) {
                return $perawat->id == $perawatId;
            });
            $jadwal->perawats->each(function ($perawat) use ($bangsals) {
                $perawat->pivot->nama_bangsal = $bangsals->get($perawat->pivot->bangsal_id)->nama_bangsal ?? 'Unknown';
            });
        });

        return view('perawat.cuti', [
            'title' => 'Request Cuti',
            'dates' => $dates,
            'jadwals' => $jadwals
        ]);
    }

    public function getJadwalForReqCuti(Request $request)
    {
        $perawatId = session('perawat');

        $jadwals = Jadwal::where('tanggal', $request->date)
            ->whereIn('shift', [1, 2, 3])
            ->whereHas('perawats', function ($query) use ($perawatId) {
                $query->where('perawat_id', $perawatId)
                    ->whereIn('cuti', [0, 4]);
            })
            ->with(['perawats' => function ($query) use ($perawatId) {
                $query->where('perawat_id', $perawatId)
                    ->withPivot('bangsal_id', 'cuti', 'kepala');
            }])
            ->get();

        $bangsals = Bangsal::all()->keyBy('id');
        $jadwals->each(function ($jadwal) use ($bangsals, $perawatId) {
            $jadwal->perawats = $jadwal->perawats->filter(function ($perawat) use ($perawatId) {
                return $perawat->id == $perawatId;
            });
            $jadwal->perawats->each(function ($perawat) use ($bangsals) {
                $perawat->pivot->nama_bangsal = $bangsals->get($perawat->pivot->bangsal_id)->nama_bangsal ?? 'Unknown';
            });
        });

        return response()->json($jadwals);
    }

    public function ajukanCuti(Request $request)
    {
        $jadwalId = $request->input('jadwal_id');
        $perawatId = session('perawat');

        $perawat = Perawat::find($perawatId);

        if ($perawat) {
            if ($perawat->sisa_cuti == 0) {
                return response()->json(['status' => 'failure', 'message' => 'Sisa cuti tidak mencukupi'], 400);
            }

            $perawat->jadwals()->updateExistingPivot($jadwalId, ['cuti' => 1]);

            $perawat->decrement('sisa_cuti');

            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'failure', 'message' => 'Perawat not found'], 404);
    }
}
