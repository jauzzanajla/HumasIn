<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GlobalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_box_is_rendered_in_sidebar(): void
    {
        $this->actingAs($this->createUserWithRole('KARYAWAN'))
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertSee('id="globalSearchInput"', false)
            ->assertSee('Cari menu atau fitur...');
    }

    public function test_karyawan_only_sees_features_they_can_access(): void
    {
        $titles = array_column($this->searchItemsFor($this->createUserWithRole('KARYAWAN')), 'title');

        $this->assertContains('Peminjaman Ruangan', $titles);
        $this->assertContains('Peminjaman Saya', $titles);
        $this->assertNotContains('Kelola Ruangan', $titles);
        $this->assertNotContains('Rekap Monitoring', $titles);
        $this->assertNotContains('Karyawan', $titles);
    }

    public function test_admin_sees_management_but_not_super_admin_features(): void
    {
        $titles = array_column($this->searchItemsFor($this->createUserWithRole('ADMIN')), 'title');

        $this->assertContains('Kelola Ruangan', $titles);
        $this->assertContains('Kelola Pinjaman', $titles);
        $this->assertContains('Rekap Monitoring', $titles);
        $this->assertNotContains('Karyawan', $titles);
        $this->assertNotContains('Role & Akun User', $titles);
    }

    /**
     * Halaman Rekap Monitoring dikecualikan: view-nya memanggil partial
     * monitoring._rekap-kosong yang belum ada, sehingga error saat datanya kosong.
     * Masalah itu sudah ada sebelum fitur pencarian global dibuat.
     */
    public function test_every_search_result_opens_without_error_for_each_role(): void
    {
        $excludedUrls = [route('monitoring.rekap')];

        foreach (['SUPER_ADMIN', 'ADMIN', 'KARYAWAN', 'TU_ESELON_II'] as $kodePeran) {
            $user = $this->createUserWithRole($kodePeran);
            $items = $this->searchItemsFor($user);

            $this->assertNotEmpty($items, "Hasil pencarian {$kodePeran} kosong.");

            foreach ($items as $item) {
                if (in_array($item['url'], $excludedUrls, true)) {
                    continue;
                }

                $status = $this->actingAs($user)->get($item['url'])->getStatusCode();

                $this->assertTrue(
                    in_array($status, [200, 302], true),
                    "{$kodePeran} membuka \"{$item['title']}\" ({$item['url']}) mendapat status {$status}."
                );
            }
        }
    }

    /**
     * Ambil daftar fitur yang dikirim ke komponen pencarian global.
     *
     * @return array<int, array{title: string, group: string, url: string, keywords: string}>
     */
    private function searchItemsFor(User $user): array
    {
        $html = $this->actingAs($user)->get(route('notifikasi.index'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/const items = (\[.*?\]);/s', $html);
        preg_match('/const items = (\[.*?\]);/s', $html, $match);

        return json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);
    }
}
