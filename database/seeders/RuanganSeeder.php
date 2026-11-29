<?php

namespace Database\Seeders;

use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    /**
     * Data awal ruangan. Kapasitas, kuota, dan durasi memakai nilai standar
     * dan dapat diubah melalui menu Kelola Ruangan.
     * Aman dijalankan ulang: ruangan yang namanya sudah ada tidak diubah atau digandakan.
     */
    public function run(): void
    {
        $standar = [
            'kapasitas' => 20,
            'kuota' => 1,
            'durasi_maksimal' => 4,
            'satuan_durasi' => 'JAM',
            'status' => 'TERSEDIA',
        ];

        $daftarRuangan = [
            ['nama_ruangan' => 'Ruang VCon', 'lokasi' => 'Lantai 3'],
            ['nama_ruangan' => 'Bioskop', 'lokasi' => null],
            ['nama_ruangan' => 'Ruang Kolaborasi', 'lokasi' => null],
            ['nama_ruangan' => 'Area Kolaborasi Lantai 3', 'lokasi' => 'Lantai 3'],
            ['nama_ruangan' => 'Podcast', 'lokasi' => null],
            ['nama_ruangan' => 'Studio Foto', 'lokasi' => null],
        ];

        foreach ($daftarRuangan as $ruangan) {
            Ruangan::firstOrCreate(
                ['nama_ruangan' => $ruangan['nama_ruangan']],
                [...$standar, 'lokasi' => $ruangan['lokasi']],
            );
        }
    }
}
