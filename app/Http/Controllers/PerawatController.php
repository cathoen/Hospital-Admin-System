<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Perawat;
use App\Models\Sertifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PerawatController extends Controller
{
    public function add(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'nama_perawat' => 'required',
            'lama_kerja' => 'required|numeric',
            'username' => 'required|unique:perawats,username',
            'password' => 'required',
        ]);

        if ($validate->fails()) {
            return back()->with('error', $validate->errors()->first());
        }


        Perawat::create([
            'nama_perawat' => $request->nama_perawat,
            'lama_kerja' => $request->lama_kerja,
            'username' => $request->username,
            'password' => bcrypt($request->password),
        ]);

        if ($request->lama_kerja >= 15) {
            Perawat::where('username', $request->username)
                ->update(['senioritas' => 1]);
        }

        $perawat = Perawat::where('nama_perawat', $request->nama_perawat)->first();
        $sertifikasi = $request->input('sertifikasi');
        for ($i = 0; $i < count($sertifikasi); $i++) {
            $perawat->sertifikasis()->syncWithoutDetaching(Sertifikasi::where('nama_sertifikasi', $sertifikasi[$i])->first()->id);
        }

        return back()->with('success', 'Berhasil Menambah Perawat');
    }

    public function get(Perawat $perawat)
    {
        $perawat = Perawat::with('sertifikasis')->where('id', $perawat->id)->first();
        $sertifikasi = $perawat->sertifikasis->toArray();
        return response()->json([
            'perawat' => $perawat,
            'sertifikasis' => $sertifikasi
        ]);
    }

    public function update(Request $request)
    {
        $validate = Validator::make($request->except('password'), [
            'nama_perawat' => 'required',
            'lama_kerja' => 'required|numeric',
            'username' => 'required',
        ]);

        if ($validate->fails()) {
            return back()->with('error', $validate->errors()->first());
        }

        $perawat = Perawat::where('id', $request->id);
        if ($request->password) {
            $perawat->update([
                'nama_perawat' => $request->nama_perawat,
                'lama_kerja' => $request->lama_kerja,
                'username' => $request->username,
                'password' => bcrypt($request->password),
            ]);
        } else {
            $perawat->update([
                'nama_perawat' => $request->nama_perawat,
                'lama_kerja' => $request->lama_kerja,
                'username' => $request->username
            ]);
        }

        $sertifikasi = $request->input('sertifikasi');
        for ($i = 0; $i < count($sertifikasi); $i++) {
            if ($i == 0)
                $perawat->first()->sertifikasis()->sync(Sertifikasi::where('nama_sertifikasi', $sertifikasi[$i])->first()->id);
            else
                $perawat->first()->sertifikasis()->syncWithoutDetaching(Sertifikasi::where('nama_sertifikasi', $sertifikasi[$i])->first()->id);
        }

        return back()->with('success', 'Berhasil Melakukan Update Data !');
    }

    public function delete(Perawat $perawat)
    {
        Perawat::where('id', $perawat->id)->delete();

        return back()->with('success', 'Berhasil menghapus perawat !');
    }
}
