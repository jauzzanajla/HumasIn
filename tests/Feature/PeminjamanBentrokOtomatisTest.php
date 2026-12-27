<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Saat satu pengajuan disetujui, pengajuan lain yang bentrok ditolak otomatis.
 */
class PeminjamanBentrokOtomatisTest extends TestCase
{
    use RefreshDatabase;

    private function buatRuangan(): Ruangan
    {
        return Ruangan::create([
            'nama_ruangan' => 'Ruang Rapat B',
            'kapasitas' => 10,
            'kuota' => 1,
            'durasi_maksimal' => 8,
            'satuan_durasi' => 'JAM',
            'status' => 'TERSEDIA',
        ]);
    }

    /**
     * @param  array<string, mixed>  $tambahan
     */
    private function ajukan(User $user, array $tambahan, string $jamMulai, string $jamSelesai): Peminjaman
    {
        $besok = now()->addDay()->toDateString();

        return Peminjaman::create($tambahan + [
            'user_id' => $user->id,
            'tanggal_mulai' => $besok,
            'jam_mulai' => $jamMulai,
            'tanggal_selesai' => $besok,
            'jam_selesai' => $jamSelesai,
            'jumlah' => 1,
            'keperluan' => 'Rapat koordinasi',
            'status' => 'PENDING',
            'status_pengembalian' => 'BELUM_DIKEMBALIKAN',
        ]);
    }

    public function test_approving_a_room_request_rejects_overlapping_pending_requests(): void
    {
        $ruangan = $this->buatRuangan();
        $karyawan = $this->createUserWithRole('KARYAWAN');

        $disetujui = $this->ajukan($karyawan, ['ruangan_id' => $ruangan->id], '09:00', '11:00');
        $bentrok = $this->ajukan($karyawan, ['ruangan_id' => $ruangan->id], '10:00', '12:00');
        $tidakBentrok = $this->ajukan($karyawan, ['ruangan_id' => $ruangan->id], '11:00', '13:00');

        $this->actingAs($this->createUserWithRole('ADMIN'))
            ->patch(route('peminjaman.approve', $disetujui->id), ['status' => 'DISETUJUI'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Pengajuan peminjaman berhasil disetujui. 1 pengajuan lain yang jadwalnya bentrok ditolak otomatis.');

        $this->assertSame('DISETUJUI', $disetujui->fresh()->status);
        $this->assertSame('DITOLAK', $bentrok->fresh()->status);
        $this->assertStringStartsWith('Ditolak otomatis: jadwal bentrok', $bentrok->fresh()->alasan_penolakan);
        $this->assertSame('PENDING', $tidakBentrok->fresh()->status);
        $this->assertDatabaseHas('notifikasis', ['user_id' => $karyawan->id, 'judul' => 'Peminjaman ditolak otomatis']);
    }

    public function test_pending_requests_for_other_rooms_are_not_touched(): void
    {
        $ruanganA = $this->buatRuangan();
        $ruanganB = $this->buatRuangan();
        $karyawan = $this->createUserWithRole('KARYAWAN');

        $disetujui = $this->ajukan($karyawan, ['ruangan_id' => $ruanganA->id], '09:00', '11:00');
        $ruanganLain = $this->ajukan($karyawan, ['ruangan_id' => $ruanganB->id], '09:00', '11:00');

        $this->actingAs($this->createUserWithRole('ADMIN'))
            ->patch(route('peminjaman.approve', $disetujui->id), ['status' => 'DISETUJUI'])
            ->assertSessionHasNoErrors();

        $this->assertSame('PENDING', $ruanganLain->fresh()->status);
    }

    public function test_asset_requests_are_rejected_only_when_remaining_stock_is_not_enough(): void
    {
        $aset = Aset::create([
            'nama_aset' => 'Kamera',
            'jumlah' => 3,
            'kondisi' => 'BAIK',
            'status' => 'TERSEDIA',
        ]);
        $karyawan = $this->createUserWithRole('KARYAWAN');

        $disetujui = $this->ajukan($karyawan, ['aset_id' => $aset->id, 'jumlah' => 2], '09:00', '11:00');
        $masihMuat = $this->ajukan($karyawan, ['aset_id' => $aset->id, 'jumlah' => 1], '10:00', '12:00');
        $kelebihan = $this->ajukan($karyawan, ['aset_id' => $aset->id, 'jumlah' => 2], '10:00', '12:00');

        $this->actingAs($this->createUserWithRole('ADMIN'))
            ->patch(route('peminjaman.approve', $disetujui->id), ['status' => 'DISETUJUI'])
            ->assertSessionHasNoErrors();

        $this->assertSame('PENDING', $masihMuat->fresh()->status);
        $this->assertSame('DITOLAK', $kelebihan->fresh()->status);
    }

    public function test_rejecting_a_request_does_not_reject_others(): void
    {
        $ruangan = $this->buatRuangan();
        $karyawan = $this->createUserWithRole('KARYAWAN');

        $ditolak = $this->ajukan($karyawan, ['ruangan_id' => $ruangan->id], '09:00', '11:00');
        $lain = $this->ajukan($karyawan, ['ruangan_id' => $ruangan->id], '10:00', '12:00');

        $this->actingAs($this->createUserWithRole('ADMIN'))
            ->patch(route('peminjaman.reject', $ditolak->id), ['status' => 'DITOLAK', 'alasan_penolakan' => 'Tidak sesuai'])
            ->assertSessionHasNoErrors();

        $this->assertSame('PENDING', $lain->fresh()->status);
    }

    public function test_schedule_json_includes_room_id_for_live_conflict_check(): void
    {
        $ruangan = $this->buatRuangan();
        $karyawan = $this->createUserWithRole('KARYAWAN');
        $this->ajukan($karyawan, ['ruangan_id' => $ruangan->id, 'status' => 'DISETUJUI'], '09:00', '11:00');

        $this->actingAs($karyawan)
            ->getJson(route('peminjaman.jadwal.kalender', ['bulan' => now()->addDay()->format('Y-m')]))
            ->assertOk()
            ->assertJsonPath('events.0.ruangan_id', $ruangan->id)
            ->assertJsonPath('events.0.status', 'DISETUJUI');
    }
}
