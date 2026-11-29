<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TC.USR.001.003.
 */
class UserRoleFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_filter_shows_only_accounts_with_that_role(): void
    {
        $superAdmin = $this->createUserWithRole('SUPER_ADMIN');
        $admin = $this->createUserWithRole('ADMIN');
        $tu = $this->createUserWithRole('TU_ESELON_II');
        $karyawan = $this->createUserWithRole('KARYAWAN');

        $semua = [$superAdmin, $admin, $tu, $karyawan];

        foreach ($semua as $target) {
            $response = $this->actingAs($superAdmin)
                ->get(route('users.index', ['role' => $target->id_peran]));

            $response->assertOk();

            $ditampilkan = $response->viewData('users')->pluck('id')->all();

            $this->assertSame([$target->id], $ditampilkan, "Filter {$target->peran->kode_peran} salah.");
        }
    }

    public function test_default_list_without_filter_still_shows_admin_and_tu_only(): void
    {
        $superAdmin = $this->createUserWithRole('SUPER_ADMIN');
        $admin = $this->createUserWithRole('ADMIN');
        $tu = $this->createUserWithRole('TU_ESELON_II');
        $this->createUserWithRole('KARYAWAN');

        $ditampilkan = $this->actingAs($superAdmin)
            ->get(route('users.index'))
            ->viewData('users')
            ->pluck('id')
            ->sort()
            ->values()
            ->all();

        $this->assertSame(
            collect([$admin->id, $tu->id])->sort()->values()->all(),
            $ditampilkan
        );
    }

    public function test_role_filter_options_include_all_four_roles(): void
    {
        $superAdmin = $this->createUserWithRole('SUPER_ADMIN');
        $this->createUserWithRole('ADMIN');
        $this->createUserWithRole('TU_ESELON_II');
        $this->createUserWithRole('KARYAWAN');

        $kode = $this->actingAs($superAdmin)
            ->get(route('users.index'))
            ->viewData('roles')
            ->pluck('kode_peran')
            ->sort()
            ->values()
            ->all();

        $this->assertSame(['ADMIN', 'KARYAWAN', 'SUPER_ADMIN', 'TU_ESELON_II'], $kode);
    }
}
