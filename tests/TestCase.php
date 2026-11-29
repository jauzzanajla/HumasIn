<?php

namespace Tests;

use App\Models\Karyawan;
use App\Models\Peran;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        /*
         * Query cek bentrok jadwal memakai CONCAT() (tersedia di MySQL & PostgreSQL).
         * SQLite yang dipakai saat pengujian belum tentu punya, jadi didaftarkan di sini.
         */
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::connection()->getPdo()->sqliteCreateFunction(
                'CONCAT',
                fn (...$bagian): string => implode('', $bagian),
            );
        }
    }

    /**
     * Buat user aktif lengkap dengan data karyawan dan peran berdasarkan kode_peran.
     */
    protected function createUserWithRole(string $kodePeran): User
    {
        $peran = Peran::firstOrCreate(
            ['kode_peran' => $kodePeran],
            ['nama_peran' => Str::title(str_replace('_', ' ', $kodePeran)), 'aktif' => true],
        );

        $unit = Unit::firstOrCreate(
            ['kode_unit' => 'TEST'],
            ['nama_unit' => 'Unit Pengujian', 'aktif' => true],
        );

        $email = fake()->unique()->safeEmail();

        $karyawan = Karyawan::forceCreate([
            'unit_id' => $unit->id,
            'nip' => (string) fake()->unique()->numerify('19##############'),
            'nama' => fake()->name(),
            'email' => $email,
            'aktif' => true,
        ]);

        return User::factory()->create([
            'karyawan_id' => $karyawan->id,
            'id_peran' => $peran->id,
            'email' => $email,
        ]);
    }
}
