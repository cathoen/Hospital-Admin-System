<?php

namespace App\Http\Controllers;

use App\Models\Perawat;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Storage;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function index(Request $request)
    {
        ini_set('max_execution_time', 3600);

        $data = "I'm from PHP file.";
        $content = shell_exec("python " . app_path() . "/http/controllers/Python/fixingpso.py " . escapeshellarg($data));

        // dd($content);
        return redirect()->route('admin.tes')->with('test', $content); //hrse ke index
    }

    public function test()
    {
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

        Storage::disk('local')->put('public/test.txt', $content); //jgn lupa storage link

        return redirect()->route('admin.tes'); //hrse ke index
    }
}
