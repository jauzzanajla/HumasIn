<?php

namespace Tests\Feature;

use App\Models\Peminjaman;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * TC.RNG.004.003.
 */
class RuanganDestroyTest extends TestCase
{
    use RefreshDatabase;

    private function buatRuangan(array $atribut = []): Ruangan
    {
        return Ruangan::create(array_merge([
            'nama_ruangan' => 'Ruang Rapat A',
            'lokasi' => 'Lantai 2',
            'kapasitas' => 20,
            'kuota' => 1,
            'durasi_maksimal' => 3,
            'satuan_durasi' => 'JAM',
            'status' => 'TERSEDIA',
        ], $atribut));
    }

    private function buatPeminjaman(Ruangan $ruangan, User $user, string $status, string $statusPengembalian): Peminjaman
    {
        return Peminjaman::create([
            'user_id' => $user->id,
            'ruangan_id' => $ruangan->id,
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00',
            'tanggal_selesai' => now()->addDay()->toDateString(),
            'jam_selesai' => '11:00',
            'jumlah' => 1,
            'keperluan' => 'Rapat',
            'status' => $status,
            'status_pengembalian' => $statusPengembalian,
        ]);
    }

    public function test_room_without_active_loan_is_deleted_with_its_photo(): void
    {
        Storage::fake('public');
        $foto = UploadedFile::fake()->image('ruang.jpg')->store('ruangan', 'public');
        $ruangan = $this->buatRuangan(['foto' => $foto]);
        $superAdmin = $this->createUserWithRole('SUPER_ADMIN');

        $this->actingAs($superAdmin)
            ->delete(route('ruangan.destroy', $ruangan))
            ->assertRedirect(route('ruangan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('ruangan', ['id' => $ruangan->id]);
        Storage::disk('public')->assertMissing($foto);
    }

    public function test_room_without_photo_is_deleted(): void
    {
        Storage::fake('public');
        $ruangan = $this->buatRuangan(['foto' => null]);

        $this->actingAs($this->createUserWithRole('SUPER_ADMIN'))
            ->delete(route('ruangan.destroy', $ruangan))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('ruangan', ['id' => $ruangan->id]);
    }

    public function test_room_with_returned_loan_is_deleted_but_history_is_kept(): void
    {
        Storage::fake('public');
        $ruangan = $this->buatRuangan();
        $superAdmin = $this->createUserWithRole('SUPER_ADMIN');
        $riwayat = $this->buatPeminjaman($ruangan, $superAdmin, 'DISETUJUI', 'DIKEMBALIKAN');

        $this->actingAs($superAdmin)
            ->delete(route('ruangan.destroy', $ruangan))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('ruangan', ['id' => $ruangan->id]);
        $this->assertDatabaseHas('peminjamans', ['id' => $riwayat->id]);
    }

    public function test_room_with_active_loan_is_not_deleted(): void
    {
        foreach (['PENDING', 'DISETUJUI'] as $status) {
            Storage::fake('public');
            $foto = UploadedFile::fake()->image('ruang.jpg')->store('ruangan', 'public');
            $ruangan = $this->buatRuangan(['foto' => $foto]);
            $superAdmin = $this->createUserWithRole('SUPER_ADMIN');
            $this->buatPeminjaman($ruangan, $superAdmin, $status, 'BELUM_DIKEMBALIKAN');

            $this->actingAs($superAdmin)
                ->delete(route('ruangan.destroy', $ruangan))
                ->assertRedirect(route('ruangan.index'))
                ->assertSessionHas('error');

            $this->assertDatabaseHas('ruangan', ['id' => $ruangan->id]);
            Storage::disk('public')->assertExists($foto);
        }
    }
}
