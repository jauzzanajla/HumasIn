@extends('layouts.app')

@section('title', 'Panduan Penggunaan | HumasIn')
@section('page-title', 'Panduan Penggunaan')
@section('page-description', 'Langkah-langkah memakai HumasIn sesuai peran Anda')

@section('content')

@php
    $namaPeran = auth()->user()?->peran?->nama_peran ?? 'Pengguna';
    $kelompok = config('panduan.kelompok', []);
    $perKelompok = collect($alurPanduan ?? [])->groupBy('kelompok');
    $warna = ['ungu', 'biru', 'kuning', 'pink'];
@endphp

<style>
    .gd-page {
        --gd-accent: #6c63f6; --gd-text: #1d1d1f; --gd-muted: #55556a; --gd-line: rgba(76,60,190,.13);
        --gd-shadow: 0 1px 2px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.05);
        width: 100%; color: var(--gd-text);
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Inter", "Segoe UI", sans-serif;
        -webkit-font-smoothing: antialiased;
    }
    .gd-page *, .gd-page *::before, .gd-page *::after { box-sizing: border-box; }

    .gd-hero {
        position: relative; overflow: hidden; border-radius: 22px; padding: 28px 32px; margin-bottom: 28px; color: #fff;
        background: linear-gradient(135deg, #7c6cf6 0%, #6a7ff0 55%, #5b9cf0 100%);
        box-shadow: 0 14px 34px rgba(108,99,246,.28);
    }
    .gd-hero::after { content: ""; position: absolute; right: -60px; top: -80px; width: 280px; height: 280px; border-radius: 50%; background: rgba(255,255,255,.12); }
    .gd-hero-peran { display: inline-block; margin-bottom: 10px; padding: 5px 12px; border-radius: 999px; background: rgba(255,255,255,.2); font-size: 12px; font-weight: 700; letter-spacing: .04em; }
    .gd-hero h2 { margin: 0 0 8px; font-size: 24px; font-weight: 700; letter-spacing: -.02em; }
    .gd-hero p { margin: 0; max-width: 720px; font-size: 14px; line-height: 1.6; color: rgba(255,255,255,.92); }
    .gd-cara { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
    .gd-cara span { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 12px; background: rgba(255,255,255,.16); font-size: 13px; font-weight: 600; }
    .gd-cara b { display: grid; place-items: center; width: 22px; height: 22px; border-radius: 50%; background: #fff; color: #5b4bc9; font-size: 12px; }

    .gd-group { margin-bottom: 30px; }
    .gd-group-title { margin: 0 0 14px; font-size: 13px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #6c63f6; }
    .gd-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px; }

    .gd-card { display: flex; flex-direction: column; gap: 12px; padding: 22px; border-radius: 20px; background: #fff; border: 1px solid var(--gd-line); box-shadow: var(--gd-shadow); transition: transform .15s ease, box-shadow .15s ease; }
    .gd-card:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(108,99,246,.14); }
    .gd-card-top { display: flex; align-items: center; gap: 12px; }
    .gd-ikon { flex: none; display: grid; place-items: center; width: 44px; height: 44px; border-radius: 14px; color: #fff; font-size: 15px; font-weight: 800; }
    .gd-ikon.ungu { background: linear-gradient(135deg, #a78bfa, #7c6cf6); }
    .gd-ikon.biru { background: linear-gradient(135deg, #7aa7ff, #5b7ff0); }
    .gd-ikon.kuning { background: linear-gradient(135deg, #fcd34d, #f59e0b); }
    .gd-ikon.pink { background: linear-gradient(135deg, #f9a8d4, #ec4899); }
    .gd-card h3 { margin: 0; font-size: 16px; font-weight: 700; line-height: 1.3; }
    .gd-jumlah { font-size: 12px; color: var(--gd-muted); }
    .gd-ringkas { margin: 0; font-size: 13.5px; line-height: 1.55; color: var(--gd-muted); }

    .gd-langkah { border-radius: 12px; background: #f7f5ff; }
    .gd-langkah summary { cursor: pointer; list-style: none; padding: 10px 14px; font-size: 13px; font-weight: 600; color: #5b4bc9; display: flex; justify-content: space-between; align-items: center; }
    .gd-langkah summary::-webkit-details-marker { display: none; }
    .gd-langkah summary svg { width: 14px; height: 14px; transition: transform .2s; }
    .gd-langkah[open] summary svg { transform: rotate(180deg); }
    .gd-langkah ol { margin: 0; padding: 0 14px 12px 34px; font-size: 13px; line-height: 1.6; color: #3d3b63; }
    .gd-langkah li { margin-bottom: 4px; }
    .gd-langkah li span { display: block; color: var(--gd-muted); font-size: 12.5px; }

    .gd-mulai { margin-top: auto; display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 42px; border: 0; border-radius: 12px; cursor: pointer; font: inherit; font-size: 14px; font-weight: 700; color: #fff; background: linear-gradient(135deg, #7c6cf6, #5b8def); box-shadow: 0 6px 16px rgba(108,99,246,.28); }
    .gd-mulai:hover { filter: brightness(1.06); }
    .gd-mulai svg { width: 16px; height: 16px; }

    .gd-kosong { padding: 40px; text-align: center; border-radius: 20px; background: #fff; border: 1px dashed var(--gd-line); color: var(--gd-muted); }

    @media (max-width: 700px) {
        .gd-hero { padding: 22px 20px; border-radius: 18px; }
        .gd-hero h2 { font-size: 20px; }
        .gd-cara span { width: 100%; }
        .gd-grid { grid-template-columns: 1fr; gap: 14px; }
        .gd-card { padding: 18px; }
    }
</style>

<div class="gd-page">
    <div class="gd-hero">
        <span class="gd-hero-peran">Peran Anda: {{ $namaPeran }}</span>
        <h2>Belajar memakai HumasIn langkah demi langkah</h2>
        <p>Pilih kegiatan yang ingin dilakukan. Sistem akan menyorot menu dan tombol yang perlu diklik, lalu ikut berpindah halaman sampai alurnya selesai.</p>
        <div class="gd-cara">
            <span><b>1</b> Pilih alur di bawah</span>
            <span><b>2</b> Klik Mulai Panduan</span>
            <span><b>3</b> Ikuti bagian yang disorot</span>
        </div>
    </div>

    @foreach ($kelompok as $kunci => $namaKelompok)
        @continue(! $perKelompok->has($kunci))
        <section class="gd-group">
            <h2 class="gd-group-title">{{ $namaKelompok }}</h2>
            <div class="gd-grid">
                @foreach ($perKelompok[$kunci] as $alur)
                    <article class="gd-card">
                        <div class="gd-card-top">
                            <span class="gd-ikon {{ $warna[$loop->index % count($warna)] }}">{{ $loop->iteration }}</span>
                            <div>
                                <h3>{{ $alur['judul'] }}</h3>
                                <span class="gd-jumlah">{{ count($alur['langkah']) }} langkah</span>
                            </div>
                        </div>
                        <p class="gd-ringkas">{{ $alur['ringkas'] }}</p>
                        <details class="gd-langkah">
                            <summary>
                                Lihat langkahnya
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                            </summary>
                            <ol>
                                @foreach ($alur['langkah'] as $langkah)
                                    <li>{{ $langkah['judul'] }}<span>{{ $langkah['teks'] }}</span></li>
                                @endforeach
                            </ol>
                        </details>
                        <button type="button" class="gd-mulai" onclick="mulaiPanduan(@js($alur['id']))">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5Z"/></svg>
                            Mulai Panduan
                        </button>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach

    @if (empty($alurPanduan))
        <div class="gd-kosong">Belum ada panduan untuk peran Anda.</div>
    @endif
</div>

@endsection
