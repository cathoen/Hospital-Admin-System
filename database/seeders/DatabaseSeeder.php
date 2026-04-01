<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Admin;
use App\Models\Bangsal;
use App\Models\Jadwal;
use App\Models\Perawat;
use App\Models\Sertifikasi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // ================================ Seeding Perawat ===========================================
        Perawat::factory(343)->create();

        // ================================ Seeding bangsal ===========================================
        for ($i = 1; $i <= 3; $i++) {
            Bangsal::create([
                'nama_bangsal' => 'ICU ' . $i,
                'capacity' => 4
            ]);
        }

        Bangsal::create([
            'nama_bangsal' => 'Bayi',
            'capacity' => 8
        ]);

        Bangsal::create([
            'nama_bangsal' => 'Klinik Gigi',
            'capacity' => 2
        ]);

        for ($i = 1; $i <= 6; $i++) {
            Bangsal::create([
                'nama_bangsal' => 'Penyakit Menular ' . $i,
                'capacity' => 4
            ]);
        }

        for ($i = 1; $i <= 3; $i++) {
            Bangsal::create([
                'nama_bangsal' => 'Penyakit Dalam Tidak Menular ' . $i,
                'capacity' => 2
            ]);
        }

        Bangsal::create([
            'nama_bangsal' => 'Ibu Melahirkan',
            'capacity' => 4
        ]);

        for ($i = 1; $i <= 2; $i++) {
            Bangsal::create([
                'nama_bangsal' => 'Klinik Umum ' . $i,
                'capacity' => 2
            ]);
        }

        Bangsal::create([
            'nama_bangsal' => 'IGD',
            'capacity' => 8
        ]);

        // ================================ Update senioritas based on lama_kerja ===============================
        Perawat::where('lama_kerja', '>=', '15')->update(['senioritas' => 1]);

        Sertifikasi::create([
            'nama_sertifikasi' => 'ICU'
        ]);

        Sertifikasi::create([
            'nama_sertifikasi' => 'Bayi'
        ]);

        Sertifikasi::create([
            'nama_sertifikasi' => 'Klinik Gigi'
        ]);

        // ================================= Assign sertifikasi =================================================
        $perawats = Perawat::all();
        foreach ($perawats as $perawat) {
            $random_jumlah = rand(1, 3);

            $random_sebelum = 0;
            for ($i = 0; $i <= $random_jumlah; $i++) {
                $random_sertifikasi = rand(1, 3);
                if ($random_sertifikasi == 1 && $random_sertifikasi != $random_sebelum) {
                    $random_sebelum = 1;
                    $perawat->sertifikasis()->syncWithoutDetaching(Sertifikasi::where('nama_sertifikasi', 'ICU')->first()->id);
                } else if ($random_sertifikasi == 2 && $random_sertifikasi != $random_sebelum) {
                    $random_sebelum = 2;
                    $perawat->sertifikasis()->syncWithoutDetaching(Sertifikasi::where('nama_sertifikasi', 'Bayi')->first()->id);
                } else if ($random_sertifikasi == 3 && $random_sertifikasi != $random_sebelum) {
                    $random_sebelum = 3;
                    $perawat->sertifikasis()->syncWithoutDetaching(Sertifikasi::where('nama_sertifikasi', 'Klinik Gigi')->first()->id);
                }
            }
            
            // $random_sertifikasi = rand(1, 3);
            // if ($random_sertifikasi == 1) {
            //     $random_sebelum = 1;
            //     $perawat->sertifikasis()->syncWithoutDetaching(Sertifikasi::where('nama_sertifikasi', 'ICU')->first()->id);
            // } else if ($random_sertifikasi == 2) {
            //     $random_sebelum = 2;
            //     $perawat->sertifikasis()->syncWithoutDetaching(Sertifikasi::where('nama_sertifikasi', 'Bayi')->first()->id);
            // } else if ($random_sertifikasi == 3) {
            //     $random_sebelum = 3;
            //     $perawat->sertifikasis()->syncWithoutDetaching(Sertifikasi::where('nama_sertifikasi', 'Klinik Gigi')->first()->id);
            // }
        }

        // ====================================== Assign Jadwal ================================================
        for ($i = 1; $i <= 30; $i++) {
            for ($j = 1; $j <= 4; $j++) {
                Jadwal::create([
                    'tanggal' => Carbon::createFromFormat('Y-m-d', '2025-01-' . $i),
                    'shift' => $j,
                ]);
            }
        }

        // ==================================== Assign Admin ==================================================
        Admin::create([
            'username' => 'admin',
            'password' => bcrypt('12345678')
        ]);

        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
