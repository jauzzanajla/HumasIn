<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TC.LGN.005.003.
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_karyawan_cannot_open_admin_or_super_admin_pages(): void
    {
        $karyawan = $this->createUserWithRole('KARYAWAN');

        foreach ([
            '/super-admin/dashboard',
            '/admin/dashboard',
            '/users',
            '/karyawan',
            '/peran',
            '/ruangan',
            '/ruangan/create',
            '/aset',
            '/admin/status-ketersediaan',
            '/monitoring/rekap',
        ] as $url) {
            $this->actingAs($karyawan)->get($url)->assertForbidden();
        }
    }

    public function test_admin_cannot_open_super_admin_pages(): void
    {
        $admin = $this->createUserWithRole('ADMIN');

        foreach (['/super-admin/dashboard', '/users', '/karyawan', '/peran'] as $url) {
            $this->actingAs($admin)->get($url)->assertForbidden();
        }
    }

    public function test_admin_cannot_open_karyawan_dashboard(): void
    {
        $admin = $this->createUserWithRole('ADMIN');

        $this->actingAs($admin)->get('/karyawan/dashboard')->assertForbidden();
    }

    public function test_karyawan_cannot_rename_template_folder(): void
    {
        $karyawan = $this->createUserWithRole('KARYAWAN');

        $this->actingAs($karyawan)
            ->patch('/template/folder/1', ['nama_kategori' => 'Baru'])
            ->assertForbidden();
    }

    public function test_dashboard_redirects_each_role_to_its_own_dashboard(): void
    {
        $this->actingAs($this->createUserWithRole('SUPER_ADMIN'))
            ->get('/dashboard')->assertRedirect(route('super-admin.dashboard'));

        $this->actingAs($this->createUserWithRole('ADMIN'))
            ->get('/dashboard')->assertRedirect(route('admin.dashboard'));

        $this->actingAs($this->createUserWithRole('KARYAWAN'))
            ->get('/dashboard')->assertRedirect(route('karyawan.dashboard'));

        $this->actingAs($this->createUserWithRole('TU_ESELON_II'))
            ->get('/dashboard')->assertRedirect(route('karyawan.dashboard'));
    }
}
