@php
    use App\Models\Aset;
    use App\Models\DukunganKegiatan;
    use App\Models\Peminjaman;
    use App\Models\Ruangan;
    use Carbon\Carbon;

    /*
     * Data publik landing page (hanya baca, route & controller tidak diubah).
     * Agenda: hanya kegiatan yang sudah diterima Humas (didelegasikan/diproses/selesai).
     * Yang ditampilkan ke publik cukup judul, tanggal, jam, dan warna kategori.
     */
    $warnaKategori = ['hijau' => '#6EAE78', 'oranye' => '#E5A044', 'biru' => '#5C88D9', 'coklat' => '#8B654B'];
    $sekarang = now();
    $hariIni = $sekarang->toDateString();

    /* Jika database belum siap, halaman tetap tampil dengan data kosong. */
    $agenda = collect(); $agendaMendatang = collect(); $ruanganHariIni = collect(); $statistik = [];
    try {
        $agenda = DukunganKegiatan::query()
            ->whereIn('status', ['DIDELEGASIKAN', 'DIIDELEGASIKAN', 'DIPROSES', 'SELESAI'])
            ->whereBetween('tanggal_pelaksanaan', [$sekarang->copy()->subMonths(2)->startOfMonth()->toDateString(), $sekarang->copy()->addMonths(6)->toDateString()])
            ->orderBy('tanggal_pelaksanaan')
            ->orderBy('jam_pelaksanaan')
            ->get(['nama_event', 'tanggal_pelaksanaan', 'jam_pelaksanaan', 'kategori_warna'])
            ->map(fn ($e) => [
                'judul'   => $e->nama_event,
                'tanggal' => Carbon::parse($e->tanggal_pelaksanaan)->toDateString(),
                'jam'     => substr((string) $e->jam_pelaksanaan, 0, 5),
                'warna'   => $warnaKategori[strtolower((string) $e->kategori_warna)] ?? (preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $e->kategori_warna) ? $e->kategori_warna : $warnaKategori['hijau']),
            ]);

        $agendaMendatang = $agenda->filter(fn ($e) => $e['tanggal'] >= $hariIni)->take(6)->values();

        $statistik = [
            ['label' => 'Agenda bulan ini',     'nilai' => $agenda->filter(fn ($e) => substr($e['tanggal'], 0, 7) === $sekarang->format('Y-m'))->count()],
            ['label' => 'Kegiatan terlaksana',  'nilai' => DukunganKegiatan::where('status', 'SELESAI')->count()],
            ['label' => 'Jenis aset tersedia',  'nilai' => Aset::where('status', 'TERSEDIA')->count()],
            ['label' => 'Ruangan siap dipakai', 'nilai' => Ruangan::where('status', 'TERSEDIA')->count()],
        ];

        /* Status ruangan hari ini (tanpa nama peminjam) */
        $pemakaian = Peminjaman::query()
            ->whereNotNull('ruangan_id')
            ->where('status', 'DISETUJUI')
            ->where('status_pengembalian', '!=', 'DIKEMBALIKAN')
            ->whereDate('tanggal_mulai', '<=', $hariIni)
            ->whereDate('tanggal_selesai', '>=', $hariIni)
            ->orderBy('jam_mulai')
            ->get(['ruangan_id', 'tanggal_mulai', 'jam_mulai', 'tanggal_selesai', 'jam_selesai'])
            ->groupBy('ruangan_id');

        $ruanganHariIni = Ruangan::orderBy('nama_ruangan')->get(['id', 'nama_ruangan', 'lokasi', 'kapasitas', 'status', 'foto'])
            ->map(function ($r) use ($pemakaian, $sekarang) {
                $slot = collect($pemakaian[$r->id] ?? [])->map(fn ($p) => [
                    'mulai'   => Carbon::parse(Carbon::parse($p->tanggal_mulai)->toDateString() . ' ' . $p->jam_mulai),
                    'selesai' => Carbon::parse(Carbon::parse($p->tanggal_selesai)->toDateString() . ' ' . $p->jam_selesai),
                ]);
                $berjalan = $slot->first(fn ($s) => $sekarang->between($s['mulai'], $s['selesai']));
                $nanti = $slot->filter(fn ($s) => $s['mulai']->gt($sekarang) && $s['mulai']->isToday());

                if ($r->status !== 'TERSEDIA') {
                    [$kode, $label, $ket] = ['off', 'Tidak tersedia', 'Sedang tidak dapat dipinjam'];
                } elseif ($berjalan) {
                    $hingga = $berjalan['selesai']->isToday() ? 'hingga ' . $berjalan['selesai']->format('H:i') : 'hingga ' . $berjalan['selesai']->translatedFormat('d M');
                    [$kode, $label, $ket] = ['busy', 'Sedang dipakai', $hingga];
                } elseif ($nanti->isNotEmpty()) {
                    $ket = 'Dipakai ' . $nanti->map(fn ($s) => $s['mulai']->format('H:i') . '–' . ($s['selesai']->isToday() ? $s['selesai']->format('H:i') : 'selesai'))->implode(', ');
                    [$kode, $label] = ['soon', 'Tersedia sekarang'];
                } else {
                    [$kode, $label, $ket] = ['free', 'Tersedia', 'Kosong sepanjang hari ini'];
                }

                return ['nama' => $r->nama_ruangan, 'lokasi' => $r->lokasi, 'kapasitas' => $r->kapasitas, 'foto' => $r->foto, 'kode' => $kode, 'label' => $label, 'ket' => $ket];
            });
    } catch (\Throwable $e) {
        report($e);
    }

    // OPSIONAL: isi kontak Humas (yang kosong tidak ditampilkan; semua kosong = section disembunyikan).
    $kontak = array_filter([
        'Email'       => '',
        'Telepon'     => '',
        'Lokasi'      => '',
        'Jam layanan' => '',
    ]);
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HumasIn - Humas DJPK</title>
    <meta name="description" content="HumasIn, sistem informasi Humas DJPK untuk pengelolaan kegiatan, dokumentasi, peminjaman aset dan ruangan, serta layanan Humas.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: linear-gradient(135deg, #8b7bf7 0%, #4f8bff 100%);
            --g-purple: linear-gradient(135deg, #b794f6 0%, #8b5cf6 100%);
            --g-blue: linear-gradient(135deg, #8fa8ff 0%, #5b7cfa 100%);
            --g-orange: linear-gradient(135deg, #ffd36e 0%, #f7a23b 100%);
            --g-pink: linear-gradient(135deg, #ff9ad5 0%, #f2559b 100%);
            --ink: #1f1b4d;
            --text: #2a2660;
            --muted: #55556a;
            --line: rgba(108, 99, 246, .16);
            --soft: #efeaff;
            --shadow: 0 14px 40px rgba(76, 60, 190, .12);
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 90px; }
        body {
            margin: 0; color: var(--ink); line-height: 1.55;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            background:
                radial-gradient(1100px 600px at 100% 0%, rgba(124, 108, 246, .22), transparent 60%),
                radial-gradient(900px 520px at 0% 30%, rgba(79, 139, 255, .16), transparent 60%),
                linear-gradient(180deg, #ece9ff 0%, #f4f1ff 40%, #f7f5ff 100%);
        }
        a { color: inherit; text-decoration: none; }
        a:focus-visible, button:focus-visible, summary:focus-visible { outline: 2px solid #6c63f6; outline-offset: 3px; border-radius: 10px; }
        .container { width: 100%; max-width: 1320px; margin: 0 auto; padding: 0 clamp(20px, 4vw, 48px); }

        /* Tombol */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 46px; padding: 0 24px; border: 0; border-radius: 999px; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; white-space: nowrap; transition: transform .15s, box-shadow .15s, filter .15s; }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 12px 24px -10px rgba(108, 99, 246, .7); }
        .btn-primary:hover { box-shadow: 0 16px 30px -10px rgba(108, 99, 246, .8); }
        .btn-ghost { background: #fff; color: #4b3bb0; border: 1px solid var(--line); box-shadow: 0 6px 16px rgba(76, 60, 190, .08); }
        .btn svg { width: 17px; height: 17px; }

        /* Navbar */
        .navbar { position: sticky; top: 12px; z-index: 50; margin: 12px auto 0; }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; height: 66px; padding: 0 12px 0 24px; border-radius: 22px; background: rgba(255, 255, 255, .78); -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, .9); box-shadow: 0 10px 30px rgba(76, 60, 190, .12); }
        .brand { font-size: 23px; font-weight: 800; letter-spacing: -.02em; color: var(--text); }
        .brand span { background: linear-gradient(135deg, #f2559b, #8b5cf6); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .nav-links { display: flex; align-items: center; gap: 4px; }
        .nav-links a { padding: 8px 14px; border-radius: 999px; font-size: 14px; font-weight: 600; color: var(--muted); transition: background .15s, color .15s; }
        .nav-links a:hover { background: var(--soft); color: #4b3bb0; }
        .nav-links a.active { background: var(--primary); color: #fff; }
        .nav-right { display: flex; align-items: center; gap: 8px; }
        .nav-right .btn { height: 42px; padding: 0 20px; }
        .nav-toggle { display: none; width: 42px; height: 42px; border: 0; border-radius: 50%; background: var(--soft); color: #4b3bb0; cursor: pointer; }
        .nav-toggle svg { width: 20px; height: 20px; }

        /* Hero */
        .hero { padding: clamp(40px, 6vw, 80px) 0 clamp(40px, 5vw, 64px); }
        .hero-grid { display: grid; grid-template-columns: 1.05fr .95fr; gap: clamp(28px, 4vw, 64px); align-items: start; }
        .hero-label { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; padding: 7px 14px; border-radius: 999px; background: #fff; border: 1px solid var(--line); color: #4b3bb0; font-size: 12.5px; font-weight: 700; box-shadow: 0 6px 16px rgba(76, 60, 190, .08); }
        .hero-label .dot { width: 8px; height: 8px; border-radius: 50%; background: #22a55a; box-shadow: 0 0 0 4px rgba(34, 165, 90, .18); animation: pulse 1.6s ease-in-out infinite; }
        @keyframes pulse { 50% { box-shadow: 0 0 0 7px rgba(34, 165, 90, .05); } }
        .hero h1 { margin: 0 0 18px; font-size: clamp(36px, 4.2vw, 62px); line-height: 1.08; font-weight: 800; letter-spacing: -.035em; color: var(--text); }
        .hero h1 span { background: linear-gradient(135deg, #7c5cf0 0%, #4f8bff 60%, #f2559b 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero-desc { max-width: 600px; margin: 0 0 28px; color: var(--muted); font-size: clamp(16px, 1.2vw, 18.5px); line-height: 1.7; }
        .hero-buttons { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 32px; }
        .hero-clock { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 18px; font-size: 13px; font-weight: 600; color: #4b3bb0; }
        .hero-clock b { font-variant-numeric: tabular-nums; }

        /* Statistik bergradasi */
        .stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .stat { position: relative; overflow: hidden; padding: 18px 18px 24px; border-radius: 20px; color: #fff; box-shadow: 0 14px 28px -14px var(--glow); }
        .stat::before { content: ""; position: absolute; right: -28px; top: -28px; width: 110px; height: 110px; border-radius: 50%; background: rgba(255, 255, 255, .15); }
        .stat::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 7px; background: linear-gradient(90deg, var(--bar) 0 62%, rgba(255, 255, 255, .35) 62% 100%); }
        .stat:nth-child(1) { background: var(--g-purple); --bar: #7c3aed; --glow: rgba(139, 92, 246, .7); }
        .stat:nth-child(2) { background: var(--g-blue); --bar: #3b5bdb; --glow: rgba(91, 124, 250, .7); }
        .stat:nth-child(3) { background: var(--g-orange); --bar: #f08c00; --glow: rgba(247, 162, 59, .7); }
        .stat:nth-child(4) { background: var(--g-pink); --bar: #e64980; --glow: rgba(242, 85, 155, .7); }
        .stat-value { position: relative; font-size: 34px; font-weight: 800; letter-spacing: -.03em; line-height: 1.1; font-variant-numeric: tabular-nums; }
        .stat-label { position: relative; margin-top: 4px; font-size: 13px; font-weight: 600; opacity: .92; }

        /* Kartu agenda */
        .agenda-card { background: #fff; border: 1px solid rgba(255, 255, 255, .9); border-radius: 26px; box-shadow: var(--shadow); overflow: hidden; }
        .agenda-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 20px 22px 14px; }
        .agenda-head h2 { margin: 0; font-size: 18px; font-weight: 800; letter-spacing: -.01em; color: var(--text); }
        .agenda-head p { margin: 2px 0 0; font-size: 12.5px; color: var(--muted); }
        .tabs { display: inline-flex; gap: 2px; padding: 4px; border-radius: 999px; background: var(--soft); }
        .tab { height: 32px; padding: 0 14px; border: 0; border-radius: 999px; background: transparent; color: #4b3bb0; font: inherit; font-size: 12.5px; font-weight: 700; cursor: pointer; }
        .tab.active { background: var(--primary); color: #fff; box-shadow: 0 6px 14px -6px rgba(108, 99, 246, .8); }
        .pane { display: none; padding: 0 18px 18px; }
        .pane.active { display: block; }

        .agenda-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px; }
        .agenda-item { display: flex; align-items: center; gap: 14px; padding: 12px 14px; border-radius: 16px; background: var(--c); color: #fff; box-shadow: 0 12px 22px -14px var(--c); transition: transform .15s; }
        .agenda-item:hover { transform: translateX(3px); }
        .agenda-date { width: 50px; height: 54px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; border-radius: 13px; background: rgba(255, 255, 255, .24); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .3); line-height: 1.1; }
        .agenda-date .d { font-size: 20px; font-weight: 800; }
        .agenda-date .m { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; opacity: .92; }
        .agenda-info { flex: 1; min-width: 0; }
        .agenda-name { font-size: 14.5px; font-weight: 800; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .agenda-meta { margin-top: 2px; font-size: 12px; opacity: .92; }
        .agenda-badge { flex-shrink: 0; padding: 4px 10px; border-radius: 999px; background: rgba(255, 255, 255, .26); font-size: 11.5px; font-weight: 800; }
        .agenda-empty { padding: 30px 14px; text-align: center; font-size: 13.5px; color: var(--muted); border: 1.5px dashed var(--line); border-radius: 16px; }
        .agenda-foot { display: flex; justify-content: center; padding: 14px 18px 18px; border-top: 1px solid var(--line); }
        .agenda-foot a { font-size: 13px; font-weight: 700; color: #4b3bb0; }
        .agenda-foot a:hover { text-decoration: underline; }

        /* Kalender mini: tanggal berisi agenda = satu kotak warna penuh */
        .cal-bar { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
        .cal-month { flex: 1; font-size: 15px; font-weight: 800; color: var(--text); }
        .cal-btn { width: 32px; height: 32px; display: grid; place-items: center; border: 0; border-radius: 50%; background: var(--soft); color: #4b3bb0; cursor: pointer; }
        .cal-btn svg { width: 15px; height: 15px; }
        .cal-wd, .cal-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 5px; }
        .cal-wd div { padding: 4px 0; text-align: center; font-size: 10.5px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #6d5bd0; }
        .cal-day { position: relative; aspect-ratio: 1 / .82; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; border: 0; border-radius: 12px; background: #f6f3ff; color: var(--text); font: inherit; font-size: 13px; font-weight: 700; cursor: default; }
        .cal-day.out { opacity: .35; }
        .cal-day.today { box-shadow: inset 0 0 0 2px #6c63f6; }
        .cal-day.isi { background: var(--fill); color: #fff; cursor: pointer; box-shadow: 0 8px 16px -10px rgba(30, 20, 80, .6); }
        .cal-day.isi.today { box-shadow: inset 0 0 0 2px #fff, 0 8px 16px -10px rgba(30, 20, 80, .6); }
        .cal-day.isi:hover { filter: brightness(1.08); }
        .cal-day.sel { outline: 3px solid #2a2660; outline-offset: 1px; }
        .cal-day { aspect-ratio: auto; min-height: 72px; padding: 7px 5px; justify-content: flex-start; align-items: stretch; gap: 3px; }
        .cal-day .n { text-align: center; }
        .cal-label { display: block; padding: 2px 6px; border-radius: 7px; background: rgba(255, 255, 255, .26); font-size: 10px; font-weight: 700; line-height: 1.4; text-align: left; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .cal-more { font-size: 9.5px; font-weight: 800; opacity: .92; }
        .cal-detail { margin-top: 12px; }
        .cal-detail-title { margin-bottom: 8px; font-size: 13px; font-weight: 800; color: var(--text); }
        .cal-legend { display: flex; flex-wrap: wrap; gap: 6px 14px; margin-top: 12px; font-size: 12px; color: var(--muted); }
        .cal-legend span { display: inline-flex; align-items: center; gap: 6px; }
        .cal-legend i { width: 10px; height: 10px; border-radius: 3px; }

        /* Section umum */
        .section { padding: clamp(56px, 7vw, 96px) 0; }
        .section-title { max-width: 720px; margin: 0 auto clamp(30px, 4vw, 48px); text-align: center; }
        .eyebrow { display: inline-block; margin-bottom: 10px; padding: 5px 12px; border-radius: 999px; background: #fff; border: 1px solid var(--line); color: #6d5bd0; font-size: 12px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .section-title h2 { margin: 0 0 10px; font-size: clamp(28px, 2.6vw, 40px); font-weight: 800; letter-spacing: -.025em; color: var(--text); }
        .section-title p { margin: 0; color: var(--muted); font-size: clamp(15px, 1.1vw, 17px); }

        /* Ruangan hari ini */
        .room-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; }
        .room { display: flex; flex-direction: column; background: #fff; border: 1px solid rgba(255, 255, 255, .9); border-radius: 22px; box-shadow: var(--shadow); overflow: hidden; transition: transform .2s, box-shadow .2s; }
        .room:hover { transform: translateY(-4px); box-shadow: 0 20px 44px rgba(76, 60, 190, .18); }
        .room-photo { position: relative; height: 130px; background: var(--primary); }
        .room-photo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .room-photo .ph { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255, 255, 255, .85); }
        .room-photo .ph svg { width: 38px; height: 38px; }
        .room-status { position: absolute; left: 12px; top: 12px; display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 999px; font-size: 11.5px; font-weight: 800; color: #fff; box-shadow: 0 6px 14px -6px rgba(0, 0, 0, .5); }
        .room-status::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: #fff; }
        .room-status.free { background: #22a55a; }
        .room-status.soon { background: #5b7cfa; }
        .room-status.busy { background: #e5484d; }
        .room-status.busy::before { animation: blink 1.2s ease-in-out infinite; }
        .room-status.off { background: #6b7280; }
        @keyframes blink { 50% { opacity: .3; } }
        .room-body { padding: 14px 16px 16px; }
        .room-name { font-size: 15.5px; font-weight: 800; color: var(--text); }
        .room-meta { margin-top: 2px; font-size: 12.5px; color: var(--muted); }
        .room-ket { margin-top: 10px; padding: 8px 10px; border-radius: 12px; background: #f6f3ff; color: #4b3bb0; font-size: 12.5px; font-weight: 700; }
        .room-filter { display: flex; justify-content: center; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .chip { height: 36px; padding: 0 16px; border: 1px solid var(--line); border-radius: 999px; background: #fff; color: #4b3bb0; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
        .chip b { margin-left: 6px; padding: 1px 8px; border-radius: 999px; background: var(--soft); font-size: 11.5px; }
        .chip.active { background: var(--primary); border-color: transparent; color: #fff; }
        .chip.active b { background: rgba(255, 255, 255, .28); }

        /* Layanan */
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; }
        .feature-card { position: relative; padding: 24px; background: #fff; border: 1px solid rgba(255, 255, 255, .9); border-radius: 22px; box-shadow: var(--shadow); transition: transform .2s, box-shadow .2s; }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 22px 46px rgba(76, 60, 190, .2); }
        .feature-icon { width: 50px; height: 50px; display: grid; place-items: center; margin-bottom: 16px; border-radius: 16px; color: #fff; box-shadow: 0 10px 20px -10px rgba(76, 60, 190, .6); }
        .feature-icon svg { width: 24px; height: 24px; }
        .feature-card:nth-child(5n+1) .feature-icon { background: var(--g-purple); }
        .feature-card:nth-child(5n+2) .feature-icon { background: var(--g-blue); }
        .feature-card:nth-child(5n+3) .feature-icon { background: var(--g-orange); }
        .feature-card:nth-child(5n+4) .feature-icon { background: var(--g-pink); }
        .feature-card:nth-child(5n+5) .feature-icon { background: var(--primary); }
        .feature-card h3 { margin: 0 0 8px; font-size: 16.5px; font-weight: 800; color: var(--text); }
        .feature-card p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.65; }

        /* Alur */
        .steps { position: relative; list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        .steps::before { content: ""; position: absolute; left: 12%; right: 12%; top: 46px; height: 4px; border-radius: 4px; background: linear-gradient(90deg, #b794f6, #5b7cfa, #f7a23b, #22a55a); opacity: .5; }
        .step { position: relative; padding: 24px; background: #fff; border: 1px solid rgba(255, 255, 255, .9); border-radius: 22px; box-shadow: var(--shadow); text-align: center; }
        .step-no { width: 46px; height: 46px; margin: 0 auto 14px; display: grid; place-items: center; border-radius: 50%; color: #fff; font-size: 17px; font-weight: 800; box-shadow: 0 0 0 6px #fff, 0 10px 20px -8px rgba(76, 60, 190, .6); }
        .step:nth-child(1) .step-no { background: var(--g-purple); }
        .step:nth-child(2) .step-no { background: var(--g-blue); }
        .step:nth-child(3) .step-no { background: var(--g-orange); }
        .step:nth-child(4) .step-no { background: linear-gradient(135deg, #8ee0a1, #22a55a); }
        .step h3 { margin: 0 0 6px; font-size: 16.5px; font-weight: 800; color: var(--text); }
        .step p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .steps-note { margin: 22px 0 0; text-align: center; font-size: 13.5px; color: var(--muted); }
        .steps-note b { color: #e5484d; }

        /* FAQ */
        .faq { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; align-items: start; }
        .faq details { background: #fff; border: 1px solid rgba(255, 255, 255, .9); border-radius: 18px; box-shadow: var(--shadow); transition: box-shadow .2s; }
        .faq details[open] { box-shadow: 0 0 0 2px rgba(108, 99, 246, .35), var(--shadow); }
        .faq summary { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 20px; font-size: 14.5px; font-weight: 700; color: var(--text); cursor: pointer; list-style: none; }
        .faq summary::-webkit-details-marker { display: none; }
        .faq summary::after { content: "+"; flex-shrink: 0; width: 28px; height: 28px; display: grid; place-items: center; border-radius: 50%; background: var(--primary); color: #fff; font-size: 17px; font-weight: 800; line-height: 1; transition: transform .2s; }
        .faq details[open] summary::after { transform: rotate(45deg); }
        .faq details p { margin: 0; padding: 0 20px 18px; font-size: 14px; color: var(--muted); line-height: 1.7; }

        /* CTA */
        .cta { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap; padding: clamp(28px, 4vw, 48px); border-radius: 28px; background: linear-gradient(135deg, #7c5cf0 0%, #4f8bff 60%, #f2559b 130%); color: #fff; box-shadow: 0 24px 50px -20px rgba(76, 60, 190, .7); }
        .cta::before { content: ""; position: absolute; right: -60px; top: -80px; width: 260px; height: 260px; border-radius: 50%; background: rgba(255, 255, 255, .14); }
        .cta h2 { position: relative; margin: 0 0 6px; font-size: clamp(22px, 2.2vw, 32px); font-weight: 800; letter-spacing: -.02em; }
        .cta p { position: relative; margin: 0; font-size: 15px; opacity: .92; }
        .cta .btn { position: relative; background: #fff; color: #4b3bb0; }

        /* Kontak */
        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; max-width: 1100px; margin: 0 auto; }
        .contact-card { padding: 20px; background: #fff; border-radius: 18px; box-shadow: var(--shadow); }
        .contact-label { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; color: #6d5bd0; margin-bottom: 6px; }
        .contact-value { font-size: 14px; font-weight: 700; word-break: break-word; }

        /* Footer */
        footer { padding: 30px 0 40px; color: var(--muted); font-size: 13px; }
        .footer-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding-top: 24px; border-top: 1px solid var(--line); }
        .footer-links { display: flex; flex-wrap: wrap; gap: 18px; font-weight: 600; }
        .footer-links a:hover { color: #4b3bb0; }

        .to-top { position: fixed; right: 22px; bottom: 22px; z-index: 40; width: 46px; height: 46px; display: grid; place-items: center; border: 0; border-radius: 50%; background: var(--primary); color: #fff; box-shadow: 0 12px 24px -10px rgba(108, 99, 246, .8); cursor: pointer; opacity: 0; transform: translateY(12px); pointer-events: none; transition: opacity .2s, transform .2s; }
        .to-top.show { opacity: 1; transform: none; pointer-events: auto; }
        .to-top svg { width: 20px; height: 20px; }

        /* Animasi muncul saat scroll */
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.in { opacity: 1; transform: none; }

        @media (max-width: 1080px) {
            .hero-grid { grid-template-columns: 1fr; }
            .steps { grid-template-columns: repeat(2, 1fr); }
            .steps::before { display: none; }
        }
        @media (max-width: 860px) {
            .nav-links { display: none; position: absolute; left: 0; right: 0; top: 74px; flex-direction: column; align-items: stretch; padding: 10px; border-radius: 20px; background: #fff; box-shadow: var(--shadow); }
            .nav-links.open { display: flex; }
            .nav-toggle { display: grid; place-items: center; }
            .faq { grid-template-columns: 1fr; }
        }
        @media (max-width: 560px) {
            .steps { grid-template-columns: 1fr; }
            .hero-buttons .btn { flex: 1; }
            .nav-right .btn { padding: 0 16px; }
            .agenda-head { flex-direction: column; align-items: flex-start; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .reveal { opacity: 1; transform: none; transition: none; }
            .btn, .feature-card, .room, .agenda-item { transition: none; }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <div class="container navbar">
        <nav class="nav-inner" aria-label="Navigasi utama">
            <a href="#beranda" class="brand" aria-label="HumasIn">Humas<span>In</span></a>

            <div class="nav-links" id="navLinks">
                <a href="#beranda">Beranda</a>
                <a href="#ruangan">Ruangan</a>
                <a href="#layanan">Layanan</a>
                <a href="#alur">Alur</a>
                <a href="#faq">FAQ</a>
                @if (count($kontak))
                    <a href="#kontak">Kontak</a>
                @endif
            </div>

            <div class="nav-right">
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </nav>
    </div>

    {{-- HERO + AGENDA --}}
    <section class="hero" id="beranda">
        <div class="container hero-grid">

            <div class="reveal">
                <div class="hero-label"><span class="dot"></span> Sistem Informasi Humas DJPK</div>

                <h1>Kelola Aktivitas Humas <span>Lebih Terintegrasi</span></h1>

                <p class="hero-desc">
                    HumasIn mendukung pengelolaan kegiatan, dokumentasi, peminjaman aset dan ruangan,
                    serta kebutuhan layanan Humas di lingkungan DJPK dalam satu tempat.
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke Sistem</a>
                    <a href="#ruangan" class="btn btn-ghost">Cek Ruangan Hari Ini</a>
                </div>

                <div class="hero-clock">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    <span id="jamSekarang">{{ $sekarang->translatedFormat('l, d F Y') }}</span>
                </div>

                @if (count($statistik))
                <div class="stats">
                    @foreach ($statistik as $s)
                        <div class="stat">
                            <div class="stat-value" data-count="{{ $s['nilai'] }}">{{ $s['nilai'] }}</div>
                            <div class="stat-label">{{ $s['label'] }}</div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>

            <aside class="agenda-card reveal" aria-labelledby="agendaTitle">
                <div class="agenda-head">
                    <div>
                        <h2 id="agendaTitle">Agenda Humas</h2>
                        <p>Kegiatan yang didukung Humas DJPK</p>
                    </div>
                    <div class="tabs" role="tablist">
                        <button type="button" class="tab active" data-pane="paneList" role="tab" aria-selected="true">Mendatang</button>
                        <button type="button" class="tab" data-pane="paneCal" role="tab" aria-selected="false">Kalender</button>
                    </div>
                </div>

                <div class="pane active" id="paneList">
                    <ul class="agenda-list">
                        @forelse ($agendaMendatang as $e)
                            @php
                                $tgl = Carbon::parse($e['tanggal']);
                                $selisih = (int) now()->startOfDay()->diffInDays($tgl, false);
                                $hitung = match (true) { $selisih === 0 => 'Hari ini', $selisih === 1 => 'Besok', default => $selisih . ' hari lagi' };
                            @endphp
                            <li class="agenda-item" style="--c: {{ $e['warna'] }}">
                                <div class="agenda-date" aria-hidden="true">
                                    <span class="d">{{ $tgl->format('d') }}</span>
                                    <span class="m">{{ $tgl->translatedFormat('M') }}</span>
                                </div>
                                <div class="agenda-info">
                                    <div class="agenda-name">{{ $e['judul'] }}</div>
                                    <div class="agenda-meta">{{ $tgl->translatedFormat('l, d F Y') }}{{ $e['jam'] ? ' · ' . $e['jam'] . ' WIB' : '' }}</div>
                                </div>
                                <span class="agenda-badge">{{ $hitung }}</span>
                            </li>
                        @empty
                            <li class="agenda-empty">Belum ada agenda terdekat.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="pane" id="paneCal">
                    <div class="cal-bar">
                        <div class="cal-month" id="calMonth">—</div>
                        <button type="button" class="cal-btn" id="calPrev" aria-label="Bulan sebelumnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
                        <button type="button" class="cal-btn" id="calNext" aria-label="Bulan berikutnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg></button>
                    </div>
                    <div class="cal-wd"><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div></div>
                    <div class="cal-grid" id="calGrid"></div>
                    <div class="cal-detail" id="calDetail"></div>
                    <div class="cal-legend">
                        <span><i style="background:#6EAE78"></i> Internal</span>
                        <span><i style="background:#E5A044"></i> Penting</span>
                        <span><i style="background:#5C88D9"></i> Eksternal</span>
                        <span><i style="background:#8B654B"></i> Khusus</span>
                    </div>
                </div>

                <div class="agenda-foot">
                    <a href="{{ route('login') }}">Masuk untuk melihat detail dan mengajukan dukungan kegiatan</a>
                </div>
            </aside>

        </div>
    </section>

    {{-- RUANGAN HARI INI --}}
    @if ($ruanganHariIni->isNotEmpty())
        <section class="section" id="ruangan" style="padding-top: 24px;">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">Ruangan hari ini</span>
                    <h2>Status Ruangan Humas</h2>
                    <p>Pantau ruangan yang sedang dipakai dan yang masih bisa dipinjam per {{ $sekarang->format('H:i') }} WIB.</p>
                </div>

                @php
                    $hitungStatus = $ruanganHariIni->countBy('kode');
                    $siap = ($hitungStatus['free'] ?? 0) + ($hitungStatus['soon'] ?? 0);
                @endphp
                <div class="room-filter reveal" role="tablist">
                    <button type="button" class="chip active" data-filter="semua">Semua <b>{{ $ruanganHariIni->count() }}</b></button>
                    <button type="button" class="chip" data-filter="siap">Tersedia <b>{{ $siap }}</b></button>
                    <button type="button" class="chip" data-filter="busy">Sedang dipakai <b>{{ $hitungStatus['busy'] ?? 0 }}</b></button>
                    <button type="button" class="chip" data-filter="off">Tidak tersedia <b>{{ $hitungStatus['off'] ?? 0 }}</b></button>
                </div>

                <div class="room-grid">
                    @foreach ($ruanganHariIni as $r)
                        <article class="room reveal" data-status="{{ $r['kode'] }}">
                            <div class="room-photo">
                                @if ($r['foto'])
                                    <img src="{{ asset('storage/' . $r['foto']) }}" alt="{{ $r['nama'] }}" loading="lazy" onerror="this.remove()">
                                @endif
                                <div class="ph" @if ($r['foto']) style="z-index:-1" @endif>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"/><path d="M16 9h2a2 2 0 0 1 2 2v10M2 21h20M9 7h2M9 11h2M9 15h2"/></svg>
                                </div>
                                <span class="room-status {{ $r['kode'] }}">{{ $r['label'] }}</span>
                            </div>
                            <div class="room-body">
                                <div class="room-name">{{ $r['nama'] }}</div>
                                <div class="room-meta">{{ collect([$r['lokasi'], $r['kapasitas'] ? 'Kapasitas ' . $r['kapasitas'] . ' orang' : null])->filter()->implode(' · ') ?: 'Ruangan Humas DJPK' }}</div>
                                <div class="room-ket">{{ $r['ket'] }}</div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- LAYANAN --}}
    <section class="section" id="layanan">
        <div class="container">
            <div class="section-title reveal">
                <span class="eyebrow">Layanan</span>
                <h2>Layanan HumasIn</h2>
                <p>Fasilitas yang tersedia untuk mendukung aktivitas Humas DJPK.</p>
            </div>

            <div class="feature-grid">
                <div class="feature-card reveal">
                    <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></div>
                    <h3>Event &amp; Kalender</h3>
                    <p>Ajukan dukungan kegiatan dan pantau agenda serta status permohonan Anda.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 8 12 3 3 8l9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8M12 13v8"/></svg></div>
                    <h3>Peminjaman</h3>
                    <p>Pinjam aset, peralatan, dan ruangan Humas dengan stok dan status yang jelas.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></div>
                    <h3>Dokumentasi Kegiatan</h3>
                    <p>Arsip tautan dokumentasi kegiatan yang tertata dalam folder kategori.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></div>
                    <h3>Template Desain</h3>
                    <p>Template, ikon, dan materi presentasi resmi yang siap diunduh.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11v2a1 1 0 0 0 1 1h3l5 4V6L7 10H4a1 1 0 0 0-1 1z"/><path d="M16 8.5a5 5 0 0 1 0 7M19 6a8.5 8.5 0 0 1 0 12"/></svg></div>
                    <h3>Publikasi</h3>
                    <p>Pengelolaan materi dan publikasi kegiatan melalui kanal komunikasi Humas.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ALUR PENGAJUAN --}}
    <section class="section" id="alur">
        <div class="container">
            <div class="section-title reveal">
                <span class="eyebrow">Alur</span>
                <h2>Alur Pengajuan Dukungan Kegiatan</h2>
                <p>Empat tahap dari pengajuan sampai kegiatan selesai.</p>
            </div>

            <ol class="steps">
                <li class="step reveal"><div class="step-no">1</div><h3>Ajukan</h3><p>TU unit kerja mengisi formulir dukungan kegiatan beserta kebutuhan yang diperlukan.</p></li>
                <li class="step reveal"><div class="step-no">2</div><h3>Didelegasikan</h3><p>Super Admin menugaskan PIC yang tersedia untuk menangani kegiatan.</p></li>
                <li class="step reveal"><div class="step-no">3</div><h3>Diproses</h3><p>PIC menyiapkan dukungan sesuai kebutuhan dan status dapat dipantau di sistem.</p></li>
                <li class="step reveal"><div class="step-no">4</div><h3>Selesai</h3><p>Kegiatan terlaksana dan tercatat sebagai riwayat di sistem.</p></li>
            </ol>

            <p class="steps-note">Pengajuan yang tidak dapat dipenuhi akan berstatus <b>Ditolak</b> beserta alasannya.</p>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="section" id="faq">
        <div class="container">
            <div class="section-title reveal">
                <span class="eyebrow">FAQ</span>
                <h2>Pertanyaan Umum</h2>
                <p>Jawaban singkat seputar penggunaan HumasIn.</p>
            </div>

            <div class="faq">
                <details class="reveal">
                    <summary>Siapa yang dapat mengajukan dukungan kegiatan?</summary>
                    <p>Pengajuan dilakukan oleh TU unit kerja (Eselon II) melalui menu Event &amp; Kalender setelah masuk ke sistem.</p>
                </details>
                <details class="reveal">
                    <summary>Dukungan apa saja yang dapat diminta?</summary>
                    <p>Operator, desain grafis, editing, konten web, merchandise, dokumentasi, dan tim acara. Pilih sesuai kebutuhan kegiatan saat mengisi formulir.</p>
                </details>
                <details class="reveal">
                    <summary>Bagaimana memantau status pengajuan?</summary>
                    <p>Status tampil di daftar pengajuan pada menu Event &amp; Kalender, yaitu Menunggu, Didelegasikan, Diproses, Selesai, atau Ditolak.</p>
                </details>
                <details class="reveal">
                    <summary>Bagaimana meminjam aset atau ruangan?</summary>
                    <p>Buka menu Peminjaman, pilih aset atau ruangan yang tersedia, lalu ikuti proses peminjaman. Status ketersediaan dan stok ditampilkan di katalog.</p>
                </details>
                <details class="reveal">
                    <summary>Saya karyawan baru, bagaimana cara masuk?</summary>
                    <p>Pilih Aktivasi Akun Karyawan di halaman masuk, lalu ikuti langkah verifikasi menggunakan email dan NIP Anda.</p>
                </details>
                <details class="reveal">
                    <summary>Apakah agenda di halaman ini selalu terbaru?</summary>
                    <p>Ya. Agenda dan status ruangan diambil langsung dari sistem setiap kali halaman dibuka.</p>
                </details>
            </div>
        </div>
    </section>

    {{-- KONTAK (opsional) --}}
    @if (count($kontak))
        <section class="section" id="kontak">
            <div class="container">
                <div class="section-title reveal">
                    <span class="eyebrow">Kontak</span>
                    <h2>Kontak Humas</h2>
                    <p>Hubungi kami untuk bantuan lebih lanjut.</p>
                </div>
                <div class="contact-grid">
                    @foreach ($kontak as $label => $nilai)
                        <div class="contact-card reveal">
                            <div class="contact-label">{{ $label }}</div>
                            <div class="contact-value">{{ $nilai }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    <section class="section" style="padding-top: 0;">
        <div class="container">
            <div class="cta reveal">
                <div>
                    <h2>Siap mengajukan kegiatan atau meminjam fasilitas?</h2>
                    <p>Masuk dengan akun DJPK Anda untuk mulai menggunakan layanan Humas.</p>
                </div>
                <a href="{{ route('login') }}" class="btn">Masuk ke HumasIn</a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer>
        <div class="container footer-inner">
            <div>&copy; {{ date('Y') }} HumasIn &mdash; Sistem Informasi Humas DJPK</div>
            <div class="footer-links">
                <a href="#ruangan">Ruangan</a>
                <a href="#layanan">Layanan</a>
                <a href="#alur">Alur</a>
                <a href="#faq">FAQ</a>
                <a href="{{ route('login') }}">Masuk</a>
            </div>
        </div>
    </footer>

    <button type="button" class="to-top" id="toTop" aria-label="Kembali ke atas">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 15 6-6 6 6"/></svg>
    </button>

<script>
(function () {
    const AGENDA = @json($agenda);
    const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const BLN = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const HARI = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const pad = function (n) { return String(n).padStart(2, '0'); };
    const key = function (d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); };
    const esc = function (t) { const d = document.createElement('div'); d.textContent = t == null ? '' : t; return d.innerHTML; };
    const today = new Date();
    const todayKey = key(today);

    /* ---------- Jam langsung ---------- */
    const jam = document.getElementById('jamSekarang');
    function tik() {
        const n = new Date();
        jam.innerHTML = HARI[n.getDay()] + ', ' + n.getDate() + ' ' + BULAN[n.getMonth()] + ' ' + n.getFullYear() + ' · <b>' + pad(n.getHours()) + ':' + pad(n.getMinutes()) + ':' + pad(n.getSeconds()) + '</b> WIB';
    }
    tik(); setInterval(tik, 1000);

    /* ---------- Tab agenda ---------- */
    document.querySelectorAll('.tab').forEach(function (t) {
        t.addEventListener('click', function () {
            document.querySelectorAll('.tab').forEach(function (x) { x.classList.remove('active'); x.setAttribute('aria-selected', 'false'); });
            document.querySelectorAll('.pane').forEach(function (x) { x.classList.remove('active'); });
            t.classList.add('active'); t.setAttribute('aria-selected', 'true');
            document.getElementById(t.dataset.pane).classList.add('active');
        });
    });

    /* ---------- Kalender mini ---------- */
    const peta = {};
    AGENDA.forEach(function (e) { (peta[e.tanggal] = peta[e.tanggal] || []).push(e); });
    let view = new Date(today.getFullYear(), today.getMonth(), 1);
    let pilih = null;

    function isi(evs) {
        const w = [];
        evs.forEach(function (e) { if (w.indexOf(e.warna) === -1) w.push(e.warna); });
        if (w.length === 1) return '--fill:' + w[0];
        const s = 100 / w.length;
        return '--fill:linear-gradient(180deg,' + w.map(function (c, i) { return c + ' ' + (i * s) + '% ' + ((i + 1) * s) + '%'; }).join(',') + ')';
    }

    function itemAgenda(e) {
        const p = e.tanggal.split('-'); const d = new Date(+p[0], +p[1] - 1, +p[2]);
        return '<li class="agenda-item" style="--c:' + e.warna + '"><div class="agenda-date"><span class="d">' + d.getDate() + '</span><span class="m">' + BLN[d.getMonth()] + '</span></div>' +
            '<div class="agenda-info"><div class="agenda-name">' + esc(e.judul) + '</div><div class="agenda-meta">' + (e.jam ? e.jam + ' WIB' : 'Sepanjang hari') + '</div></div></li>';
    }

    function render() {
        document.getElementById('calMonth').textContent = BULAN[view.getMonth()] + ' ' + view.getFullYear();
        const offset = (view.getDay() + 6) % 7;
        const start = new Date(view); start.setDate(1 - offset);
        let html = '';
        for (let i = 0; i < 42; i++) {
            const d = new Date(start); d.setDate(start.getDate() + i);
            const k = key(d), evs = peta[k] || [];
            const cls = ['cal-day'];
            if (d.getMonth() !== view.getMonth()) cls.push('out');
            if (k === todayKey) cls.push('today');
            if (evs.length) cls.push('isi');
            if (k === pilih) cls.push('sel');
            html += '<button type="button" class="' + cls.join(' ') + '" data-k="' + k + '"' + (evs.length ? ' style="' + isi(evs) + '" title="' + evs.length + ' agenda"' : ' tabindex="-1"') + '>' +
                '<span class="n">' + d.getDate() + '</span>' +
                evs.slice(0, 2).map(function (e) { return '<span class="cal-label">' + esc(e.judul) + '</span>'; }).join('') +
                (evs.length > 2 ? '<span class="cal-more">+' + (evs.length - 2) + ' lagi</span>' : '') + '</button>';
        }
        document.getElementById('calGrid').innerHTML = html;

        const det = document.getElementById('calDetail');
        if (pilih && peta[pilih]) {
            const p = pilih.split('-'); const d = new Date(+p[0], +p[1] - 1, +p[2]);
            det.innerHTML = '<div class="cal-detail-title">' + HARI[d.getDay()] + ', ' + d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear() + '</div>' +
                '<ul class="agenda-list">' + peta[pilih].map(itemAgenda).join('') + '</ul>';
        } else {
            det.innerHTML = '<div class="agenda-empty" style="padding:14px">Klik tanggal berwarna untuk melihat agenda.</div>';
        }
    }
    document.getElementById('calGrid').addEventListener('click', function (e) {
        const b = e.target.closest('.cal-day.isi');
        if (!b) return;
        pilih = b.dataset.k; render();
    });
    document.getElementById('calPrev').addEventListener('click', function () { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); render(); });
    document.getElementById('calNext').addEventListener('click', function () { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); render(); });
    if (peta[todayKey]) pilih = todayKey;
    render();

    /* ---------- Filter ruangan ---------- */
    document.querySelectorAll('.chip[data-filter]').forEach(function (c) {
        c.addEventListener('click', function () {
            document.querySelectorAll('.chip[data-filter]').forEach(function (x) { x.classList.remove('active'); });
            c.classList.add('active');
            const f = c.dataset.filter;
            document.querySelectorAll('.room').forEach(function (r) {
                const s = r.dataset.status;
                const tampil = f === 'semua' || (f === 'siap' ? (s === 'free' || s === 'soon') : s === f);
                r.style.display = tampil ? '' : 'none';
            });
        });
    });

    /* ---------- Menu mobile ---------- */
    const nav = document.getElementById('navLinks');
    const toggle = document.getElementById('navToggle');
    toggle.addEventListener('click', function () {
        const buka = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
    });
    nav.addEventListener('click', function (e) { if (e.target.closest('a')) { nav.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); } });

    /* ---------- Animasi & penanda menu aktif ---------- */
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function hitungNaik(el) {
        const target = +el.dataset.count;
        if (reduce || !target) { el.textContent = target; return; }
        const mulai = performance.now();
        (function langkah(t) {
            const p = Math.min(1, (t - mulai) / 900);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(langkah);
        })(mulai);
    }

    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(function (entri) {
            entri.forEach(function (en) {
                if (!en.isIntersecting) return;
                en.target.classList.add('in');
                en.target.querySelectorAll('[data-count]').forEach(hitungNaik);
                io.unobserve(en.target);
            });
        }, { threshold: .12 });
        document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });

        const tautan = Array.from(document.querySelectorAll('.nav-links a'));
        const spy = new IntersectionObserver(function (entri) {
            entri.forEach(function (en) {
                if (!en.isIntersecting) return;
                tautan.forEach(function (a) { a.classList.toggle('active', a.getAttribute('href') === '#' + en.target.id); });
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        document.querySelectorAll('section[id]').forEach(function (s) { spy.observe(s); });
    } else {
        document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('in'); });
    }

    /* ---------- Kembali ke atas ---------- */
    const toTop = document.getElementById('toTop');
    window.addEventListener('scroll', function () { toTop.classList.toggle('show', window.scrollY > 600); }, { passive: true });
    toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });
})();
</script>

</body>

</html>
