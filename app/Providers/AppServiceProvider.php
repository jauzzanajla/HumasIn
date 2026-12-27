<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'panduan.index'], function ($view): void {
            $view->with('alurPanduan', $this->alurPanduanUntukPengguna());
        });
    }

    /**
     * Alur panduan (config/panduan.php) yang berlaku untuk peran pengguna yang login,
     * dengan nama route diubah menjadi URL dan pola path siap dipakai di browser.
     *
     * @return list<array{id: string, kelompok: string, judul: string, ringkas: string, langkah: list<array<string, mixed>>}>
     */
    private function alurPanduanUntukPengguna(): array
    {
        $peran = auth()->user()?->peran?->kode_peran;

        if ($peran === null) {
            return [];
        }

        $gantiUrl = fn (string $teks): string => preg_replace_callback(
            '/\{url:([a-z0-9_.-]+)\}/i',
            fn (array $cocok): string => route($cocok[1]),
            $teks
        );

        $alur = [];

        foreach (config('panduan.alur', []) as $item) {
            if (! in_array($peran, $item['peran'], true)) {
                continue;
            }

            $langkah = [];

            foreach ($item['langkah'] as $step) {
                $hasil = ['judul' => $step['judul'], 'teks' => $step['teks']];

                if (isset($step['menu'])) {
                    $url = route($step['menu']);
                    $hasil['el'] = '#appSidebar a[href="'.$url.'"]';
                    $hasil['klik'] = true;
                    $hasil['url'] = $url;
                } else {
                    if (isset($step['rute'])) {
                        $hasil['url'] = route($step['rute']);
                        $hasil['pola'] = '^'.preg_quote(rtrim(parse_url($hasil['url'], PHP_URL_PATH) ?: '/', '/'), '/').'/?$';
                    }

                    if (isset($step['pola'])) {
                        $hasil['pola'] = $step['pola'];
                    }

                    if (isset($step['el'])) {
                        $hasil['el'] = $gantiUrl($step['el']);
                    }

                    if (isset($step['klik'])) {
                        $hasil['klik'] = is_string($step['klik']) ? $gantiUrl($step['klik']) : (bool) $step['klik'];
                    }
                }

                $langkah[] = $hasil;
            }

            $alur[] = [
                'id' => $item['id'],
                'kelompok' => $item['kelompok'],
                'judul' => $item['judul'],
                'ringkas' => $item['ringkas'],
                'langkah' => $langkah,
            ];
        }

        return $alur;
    }
}
