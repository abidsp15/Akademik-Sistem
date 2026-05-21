<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Siswa;
use App\Models\MataPelajaran;
use App\Models\Ujian;
use App\Models\Peserta;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // =========================
        // SISWA
        // =========================

        Siswa::create([
            'nis' => '1001',
            'nama' => 'Budi',
            'alamat' => 'Jakarta'
        ]);

        Siswa::create([
            'nis' => '1002',
            'nama' => 'Andi',
            'alamat' => 'Bandung'
        ]);

        Siswa::create([
            'nis' => '1003',
            'nama' => 'Siti',
            'alamat' => 'Surabaya'
        ]);

        // =========================
        // MATA PELAJARAN
        // =========================

        MataPelajaran::create([
            'nama_matpel' => 'Matematika'
        ]);

        MataPelajaran::create([
            'nama_matpel' => 'Bahasa Inggris'
        ]);

        // =========================
        // UJIAN
        // =========================

        Ujian::create([
            'nama_ujian' => 'UTS Matematika',
            'id_matpel' => 1,
            'tanggal' => now()
        ]);

        Ujian::create([
            'nama_ujian' => 'UAS Bahasa Inggris',
            'id_matpel' => 2,
            'tanggal' => now()
        ]);

        // =========================
        // PESERTA
        // =========================

        Peserta::create([
            'id_ujian' => 1,
            'nis' => '1001',
            'nilai' => 90,
            'status' => 'LULUS'
        ]);

        Peserta::create([
            'id_ujian' => 1,
            'nis' => '1002',
            'nilai' => 60,
            'status' => 'TIDAK LULUS'
        ]);

        Peserta::create([
            'id_ujian' => 2,
            'nis' => '1003',
            'nilai' => 85,
            'status' => 'LULUS'
        ]);
    }
}