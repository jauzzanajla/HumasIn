<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Menu Panduan Penggunaan menampilkan alur sesuai peran pengguna.
 */
class PanduanPenggunaanTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('panduan.index'))->assertRedirect(route('login'));
    }

    public function test_karyawan_hanya_melihat_alur_pengajuan(): void
    {
        $karyawan = $this->createUserWithRole('KARYAWAN');

        $this->actingAs($karyawan)
            ->get(route('panduan.index'))
            ->assertOk()
            ->assertSee('Meminjam ruangan')
            ->assertSee('Mengajukan dukungan kegiatan')
            ->assertDontSee('Menyetujui peminjaman')
            ->assertDontSee('Mendelegasikan dukungan kegiatan');
    }

    public function test_admin_melihat_alur_pemrosesan_tanpa_alur_super_admin(): void
    {
        $admin = $this->createUserWithRole('ADMIN');

        $this->actingAs($admin)
            ->get(route('panduan.index'))
            ->assertOk()
            ->assertSee('Menyetujui peminjaman')
            ->assertSee('Melihat rekap dan mengunduh laporan')
            ->assertDontSee('Mendelegasikan dukungan kegiatan');
    }

    public function test_super_admin_melihat_alur_delegasi_dan_akun(): void
    {
        $superAdmin = $this->createUserWithRole('SUPER_ADMIN');

        $this->actingAs($superAdmin)
            ->get(route('panduan.index'))
            ->assertOk()
            ->assertSee('Mendelegasikan dukungan kegiatan')
            ->assertSee('Membuat akun pengguna');
    }

    public function test_menu_dan_data_pemandu_tersedia_di_halaman_lain(): void
    {
        $karyawan = $this->createUserWithRole('KARYAWAN');

        $this->actingAs($karyawan)
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertSee('Panduan Penggunaan')
            ->assertSee('humasin.panduan', false)
            ->assertSee('pinjam-ruangan', false);
    }
}
