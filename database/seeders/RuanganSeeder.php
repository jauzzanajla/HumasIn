<?php

namespace Database\Seeders;

use App\Models\Ruangan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class RuanganSeeder extends Seeder
{
    /**
     * Data awal ruangan. Kapasitas, kuota, dan durasi memakai nilai standar
     * dan dapat diubah melalui menu Kelola Ruangan.
     * Aman dijalankan ulang: ruangan yang namanya sudah ada tidak digandakan,
     * dan foto bawaan hanya diisi jika ruangan belum memiliki foto.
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
            ['nama_ruangan' => 'Ruang VCon', 'lokasi' => 'Lantai 3', 'foto' => 'ruang-vcon.jpg'],
            ['nama_ruangan' => 'Bioskop', 'lokasi' => null, 'foto' => 'bioskop.jpg'],
            ['nama_ruangan' => 'Ruang Kolaborasi', 'lokasi' => null, 'foto' => 'ruang-kolaborasi.jpg'],
            ['nama_ruangan' => 'Area Kolaborasi Lantai 3', 'lokasi' => 'Lantai 3', 'foto' => 'area-kolaborasi-lantai-3.jpg'],
            ['nama_ruangan' => 'Podcast', 'lokasi' => null, 'foto' => 'podcast.jpg'],
            ['nama_ruangan' => 'Studio Foto', 'lokasi' => null, 'foto' => 'studio-foto.jpg'],
        ];

        foreach ($daftarRuangan as $data) {
            $ruangan = Ruangan::firstOrCreate(
                ['nama_ruangan' => $data['nama_ruangan']],
                [...$standar, 'lokasi' => $data['lokasi']],
            );

            if (blank($ruangan->foto)) {
                $ruangan->update(['foto' => $this->salinFotoBawaan($data['foto'])]);
            }
        }
    }

    /**
     * Salin foto bawaan dari folder seeder ke disk public dan kembalikan path-nya.
     */
    private function salinFotoBawaan(string $namaFile): ?string
    {
        $sumber = database_path('seeders/images/ruangan/'.$namaFile);

        if (! is_file($sumber)) {
            return null;
        }

        $tujuan = 'ruangan/'.$namaFile;

        Storage::disk('public')->put($tujuan, file_get_contents($sumber));

        return $tujuan;
    }
}
