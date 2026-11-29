<?php

namespace Tests\Feature;

use App\Models\Peminjaman;
use App\Models\Ruangan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TC.PJM.006.005.
 */
class PeminjamanRuanganDurasiTest extends TestCase
{
    use RefreshDatabase;

    private function buatRuangan(int $durasi = 3, string $satuan = 'JAM'): Ruangan
    {
        return Ruangan::create([
            'nama_ruangan' => 'Ruang Rapat B',
            'kapasitas' => 10,
            'kuota' => 1,
            'durasi_maksimal' => $durasi,
            'satuan_durasi' => $satuan,
            'status' => 'TERSEDIA',
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function dataPengajuan(string $jamMulai, string $jamSelesai): array
    {
        $besok = now()->addDay()->toDateString();

        return [
            'tanggal_mulai' => $besok,
            'jam_mulai' => $jamMulai,
            'tanggal_selesai' => $besok,
            'jam_selesai' => $jamSelesai,
            'keperluan' => 'Rapat koordinasi',
            'no_hp' => '081234567890',
            'syarat_ketentuan' => '1',
        ];
    }

    public function test_request_longer_than_room_limit_is_rejected(): void
    {
        $ruangan = $this->buatRuangan();

        $this->actingAs($this->createUserWithRole('KARYAWAN'))
            ->post(route('peminjaman.ruangan.store', $ruangan->id), $this->dataPengajuan('09:00', '14:00'))
            ->assertSessionHasErrors([
                'jam_selesai' => 'Durasi peminjaman melebihi batas maksimal ruangan (3 jam).',
            ]);

        $this->assertDatabaseCount('peminjamans', 0);
    }

    public function test_request_within_room_limit_is_accepted(): void
    {
        $ruangan = $this->buatRuangan();

        $this->actingAs($this->createUserWithRole('KARYAWAN'))
            ->post(route('peminjaman.ruangan.store', $ruangan->id), $this->dataPengajuan('09:00', '12:00'))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('peminjaman.ruangan'));

        $this->assertDatabaseHas('peminjamans', ['ruangan_id' => $ruangan->id, 'status' => 'PENDING']);
    }

    public function test_duration_across_days_is_counted_from_date_and_time(): void
    {
        $ruangan = $this->buatRuangan(1, 'HARI');
        $data = $this->dataPengajuan('09:00', '10:00');
        $data['tanggal_selesai'] = now()->addDays(2)->toDateString();

        $this->actingAs($this->createUserWithRole('KARYAWAN'))
            ->post(route('peminjaman.ruangan.store', $ruangan->id), $data)
            ->assertSessionHasErrors('jam_selesai');
    }

    public function test_time_in_twelve_hour_format_is_rejected(): void
    {
        $ruangan = $this->buatRuangan();

        $this->actingAs($this->createUserWithRole('KARYAWAN'))
            ->post(route('peminjaman.ruangan.store', $ruangan->id), $this->dataPengajuan('09:00 AM', '11:00 AM'))
            ->assertSessionHasErrors(['jam_mulai', 'jam_selesai']);
    }

    public function test_admin_cannot_approve_request_longer_than_room_limit(): void
    {
        $ruangan = $this->buatRuangan();
        $karyawan = $this->createUserWithRole('KARYAWAN');
        $besok = now()->addDay()->toDateString();

        $peminjaman = Peminjaman::create([
            'user_id' => $karyawan->id,
            'ruangan_id' => $ruangan->id,
            'tanggal_mulai' => $besok,
            'jam_mulai' => '09:00',
            'tanggal_selesai' => $besok,
            'jam_selesai' => '14:00',
            'jumlah' => 1,
            'keperluan' => 'Data lama',
            'status' => 'PENDING',
            'status_pengembalian' => 'BELUM_DIKEMBALIKAN',
        ]);

        $this->actingAs($this->createUserWithRole('ADMIN'))
            ->patch(route('peminjaman.approve', $peminjaman->id), ['status' => 'DISETUJUI'])
            ->assertSessionHasErrors('status');

        $this->assertSame('PENDING', $peminjaman->fresh()->status);
    }
}
