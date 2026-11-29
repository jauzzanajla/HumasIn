<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * TC.LGN.004.002 dan TC.LGN.005.002.
 */
class AuthProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        foreach (['/admin/dashboard', '/super-admin/dashboard', '/karyawan/dashboard', '/dashboard', '/ruangan', '/aset', '/users', '/karyawan', '/media-djpk'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_public_pages_remain_accessible_for_guest(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/aktivasi-akun')->assertOk();
    }

    public function test_protected_pages_send_no_cache_headers(): void
    {
        $admin = $this->createUserWithRole('ADMIN');

        $response = $this->actingAs($admin)->get('/ruangan');

        $response->assertOk();
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-cache', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('must-revalidate', $response->headers->get('Cache-Control'));
        $response->assertHeader('Pragma', 'no-cache');
        $response->assertHeader('Expires', '0');
    }

    public function test_user_cannot_open_dashboard_after_logout(): void
    {
        $admin = $this->createUserWithRole('ADMIN');

        $this->actingAs($admin)->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }
}
