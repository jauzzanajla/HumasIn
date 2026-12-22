{{--
    Beranda admin: dipakai oleh dashboard Admin dan dashboard Super Admin.

    Data dari AdminDashboardController@index:
        $antreanPeminjaman, $antreanDukungan, $totalPeminjamanMenunggu, $totalDukunganMenunggu,
        $terlambat, $jatuhTempo, $eventMingguIni, $timStatus, $timTersedia, $ringkasan
    Opsional:
        $peringatanTambahan  koleksi ['teks', 'url', 'level' => red|amber|blue]
--}}

<style>
    .ad-page {
        --ad-accent: #6c63f6;
        --ad-accent-soft: rgba(108, 99, 246, .12);
        --ad-text: #1d1d1f;
        --ad-muted: #55556a;
        --ad-line: rgba(76,60,190,.13);

        max-width: 1320px; margin: 0 auto; color: var(--ad-text);
        font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Inter", "Segoe UI", sans-serif;
        -webkit-font-smoothing: antialiased;
    }
    .ad-page *, .ad-page *::before, .ad-page *::after { box-sizing: border-box; }

    /* Header + akses cepat */
    .ad-page .ad-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
    .ad-page .ad-title { font-size: 24px; font-weight: 700; letter-spacing: -.02em; margin: 0 0 4px; color: #2a2660; }
    .ad-page .ad-sub { font-size: 13px; color: var(--ad-muted); margin: 0; }
    .ad-page .ad-sub b { color: #6d5bd0; }
    .ad-page .ad-quick { display: flex; gap: 8px; flex-wrap: wrap; }
    .ad-page .ad-quick a { display: inline-flex; align-items: center; gap: 7px; height: 36px; padding: 0 14px; border-radius: 999px; background: #fff; border: 1px solid rgba(124,108,246,.16); font-size: 12.5px; font-weight: 600; color: #4b3bb0; box-shadow: 0 4px 12px rgba(91,76,196,.06); transition: transform .15s, box-shadow .15s; }
    .ad-page .ad-quick a:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(91,76,196,.14); }
    .ad-page .ad-quick a svg { width: 15px; height: 15px; }
    .ad-page .ad-quick a.primary { background: linear-gradient(135deg, #8b7bf7, #4f8bff); border-color: transparent; color: #fff; }

    .ad-page .ad-alert { display: flex; gap: 10px; margin-bottom: 18px; padding: 12px 16px; border-radius: 12px; font-size: 13px; background: rgba(52,199,89,.1); border: 1px solid rgba(52,199,89,.22); color: #1f7a38; }
    .ad-page .ad-alert.err { background: rgba(255,59,48,.08); border-color: rgba(255,59,48,.18); color: #b42318; }

    /* Statistik (warna & gradasi dari tema global di layout) */
    .ad-page .ad-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
    .ad-page .ad-stat { display: flex; align-items: center; gap: 16px; padding: 20px; border-radius: 18px; color: inherit; }
    .ad-page .ad-stat-icon { width: 44px; height: 44px; flex-shrink: 0; display: grid; place-items: center; border-radius: 12px; }
    .ad-page .ad-stat-icon svg { width: 22px; height: 22px; }
    .ad-page .ad-stat-label { font-size: 12px; font-weight: 600; margin-bottom: 2px; }
    .ad-page .ad-stat-value { font-size: 28px; font-weight: 800; letter-spacing: -.03em; line-height: 1.1; font-variant-numeric: tabular-nums; }
    .ad-page .ad-stat-value small { font-size: 14px; font-weight: 600; letter-spacing: 0; }

    /* Grid */
    .ad-page .ad-row { display: grid; gap: 20px; margin-bottom: 20px; align-items: start; }
    .ad-page .ad-row.r-2 { grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); }
    .ad-page .ad-row.r-2b { grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr); }
    .ad-page .ad-row.r-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }

    /* Kartu: garis aksen berwarna di kiri judul (--acc) */
    .ad-page .ad-card { --acc: linear-gradient(180deg, #8b7bf7, #4f8bff); background: #fff; border: 1px solid rgba(124,108,246,.12); border-radius: 20px; box-shadow: 0 8px 28px rgba(91,76,196,.08); overflow: hidden; }
    .ad-page .ad-card.acc-orange { --acc: linear-gradient(180deg, #ffd36e, #f7a23b); }
    .ad-page .ad-card.acc-pink   { --acc: linear-gradient(180deg, #ff9ad5, #f2559b); }
    .ad-page .ad-card.acc-blue   { --acc: linear-gradient(180deg, #8fa8ff, #5b7cfa); }
    .ad-page .ad-card.acc-green  { --acc: linear-gradient(180deg, #8ee0a1, #34b35a); }
    .ad-page .ad-card-head { position: relative; display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 18px 20px 14px; }
    .ad-page .ad-card-head::before { content: ""; position: absolute; left: 0; top: 20px; width: 4px; height: 22px; border-radius: 0 4px 4px 0; background: var(--acc); }
    .ad-page .ad-card-title { font-size: 15px; font-weight: 700; letter-spacing: -.01em; margin: 0; }
    .ad-page .ad-card-sub { font-size: 12px; color: var(--ad-muted); margin-top: 2px; }
    .ad-page .ad-link { font-size: 12px; font-weight: 600; color: #6d5bd0; white-space: nowrap; }
    .ad-page .ad-link:hover { opacity: .7; }
    .ad-page .ad-count { display: inline-grid; place-items: center; min-width: 22px; height: 22px; padding: 0 7px; margin-left: 6px; border-radius: 999px; background: var(--acc); color: #fff; font-size: 11px; font-weight: 700; vertical-align: 2px; }

    /* Tab antrean */
    .ad-page .ad-tabs { display: inline-flex; gap: 2px; padding: 3px; margin: 0 20px 14px; }
    .ad-page .ad-tab { padding: 6px 14px; border: 0; background: transparent; color: var(--ad-muted); font: inherit; font-size: 12px; font-weight: 600; cursor: pointer; }
    .ad-page .ad-tab b { margin-left: 5px; padding: 1px 7px; border-radius: 999px; background: var(--ad-accent-soft); color: #6d5bd0; font-size: 11px; }
    .ad-page .ad-pane { display: none; }
    .ad-page .ad-pane.active { display: block; }

    /* Item daftar */
    .ad-page .ad-list { padding: 0 8px 8px; }
    .ad-page .ad-item { display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 12px; color: inherit; transition: background .15s; }
    .ad-page .ad-item:hover { background: #f7f5ff; }
    .ad-page .ad-item-icon { width: 38px; height: 38px; flex-shrink: 0; display: grid; place-items: center; border-radius: 11px; color: #fff; }
    .ad-page .ad-item-icon svg { width: 18px; height: 18px; }
    .ad-page .ad-item-body { flex: 1; min-width: 0; }
    .ad-page .ad-item-title { font-size: 13px; font-weight: 600; letter-spacing: -.005em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ad-page .ad-item-meta { font-size: 11.5px; color: var(--ad-muted); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ad-page .ad-item-actions { display: flex; gap: 6px; flex-shrink: 0; }
    .ad-page .ad-item-actions form { margin: 0; }
    .ad-page .g-purple { background: linear-gradient(135deg, #b794f6, #8b5cf6); }
    .ad-page .g-blue   { background: linear-gradient(135deg, #8fa8ff, #5b7cfa); }
    .ad-page .g-orange { background: linear-gradient(135deg, #ffd36e, #f7a23b); }
    .ad-page .g-pink   { background: linear-gradient(135deg, #ff9ad5, #f2559b); }
    .ad-page .g-red    { background: linear-gradient(135deg, #ff8a80, #e5484d); }
    .ad-page .g-green  { background: linear-gradient(135deg, #8ee0a1, #34b35a); }

    .ad-page .ad-btn { display: inline-flex; align-items: center; justify-content: center; height: 30px; padding: 0 12px; border-radius: 999px; border: 0; font: inherit; font-size: 12px; font-weight: 600; cursor: pointer; transition: filter .15s, background .15s; }
    .ad-page .ad-btn-ok { background: linear-gradient(135deg, #8b7bf7, #4f8bff); color: #fff; box-shadow: 0 4px 10px rgba(108,99,246,.3); }
    .ad-page .ad-btn-ok:hover { filter: brightness(1.07); }
    .ad-page .ad-btn-no { background: rgba(255,59,48,.1); color: #c9342a; }
    .ad-page .ad-btn-no:hover { background: rgba(255,59,48,.18); }
    .ad-page .ad-btn-ghost { background: #efeaff; color: #4b3bb0; }
    .ad-page .ad-btn-ghost:hover { background: #e4ddff; }

    .ad-page .ad-empty { padding: 30px 20px; text-align: center; color: var(--ad-muted); font-size: 13px; }
    .ad-page .ad-empty svg { width: 32px; height: 32px; color: #c9c2f5; margin-bottom: 8px; }
    .ad-page .ad-ok { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 26px 20px; color: #248a3d; font-size: 13px; font-weight: 600; }

    .ad-page .ad-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px 3px 7px; border-radius: 999px; font-size: 11px; font-weight: 600; white-space: nowrap; }
    .ad-page .ad-badge::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .ad-page .b-green { background: rgba(52,199,89,.14); color: #248a3d; }
    .ad-page .b-amber { background: rgba(255,159,10,.16); color: #b26a00; }
    .ad-page .b-red   { background: rgba(255,59,48,.12); color: #c9342a; }
    .ad-page .b-blue  { background: rgba(108,99,246,.12); color: #5b4bc9; }

    /* Kalender: event tampil sebagai kotak warna penuh */
    .ad-page .ad-cal-bar { display: flex; align-items: center; gap: 8px; padding: 0 20px 14px; }
    .ad-page .ad-month { font-size: 15px; font-weight: 700; letter-spacing: -.01em; min-width: 140px; }
    .ad-page .ad-icon-btn { width: 30px; height: 30px; display: grid; place-items: center; border: 0; border-radius: 999px; cursor: pointer; background: #efeaff; color: #4b3bb0; }
    .ad-page .ad-icon-btn:hover { background: #e4ddff; }
    .ad-page .ad-icon-btn svg { width: 14px; height: 14px; }
    .ad-page .ad-today { height: 30px; padding: 0 14px; border: 0; border-radius: 999px; background: linear-gradient(135deg, #8b7bf7, #4f8bff); color: #fff; font: inherit; font-size: 12px; font-weight: 600; cursor: pointer; }
    .ad-page .ad-spacer { flex: 1; }

    .ad-page .ad-wd { display: grid; grid-template-columns: repeat(7, 1fr); background: linear-gradient(90deg, #f3efff, #eef4ff); border-top: 1px solid var(--ad-line); border-bottom: 1px solid var(--ad-line); }
    .ad-page .ad-wd div { padding: 8px 4px; text-align: center; font-size: 10.5px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #6d5bd0; }
    .ad-page .ad-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); }
    .ad-page .ad-cell { min-height: 86px; padding: 5px; border-right: 1px solid var(--ad-line); border-bottom: 1px solid var(--ad-line); cursor: pointer; transition: background .15s; overflow: hidden; }
    .ad-page .ad-cell:nth-child(7n) { border-right: 0; }
    .ad-page .ad-cell:nth-last-child(-n+7) { border-bottom: 0; }
    .ad-page .ad-cell:hover { background: #f7f5ff; }
    .ad-page .ad-cell.out { background: #fcfcfd; }
    .ad-page .ad-cell.out .ad-dn { color: #c0c0c6; }
    .ad-page .ad-cell.sel { background: rgba(108,99,246,.08); box-shadow: inset 0 0 0 1.5px var(--ad-accent); }
    .ad-page .ad-dn { display: inline-grid; place-items: center; min-width: 22px; height: 22px; padding: 0 5px; margin-bottom: 3px; border-radius: 999px; font-size: 11.5px; font-weight: 600; color: #3a3a3c; font-variant-numeric: tabular-nums; }
    .ad-page .ad-cell.today .ad-dn { background: linear-gradient(135deg, #8b7bf7, #4f8bff); color: #fff; }
    .ad-page .ad-cell.isi { background: var(--fill); border-color: rgba(255,255,255,.4); }
    .ad-page .ad-cell.isi:hover { background: var(--fill); filter: brightness(1.07) saturate(1.05); }
    .ad-page .ad-cell.isi .ad-dn { color: #fff; font-weight: 800; }
    .ad-page .ad-cell.isi.today .ad-dn { background: #fff; color: #4b3bb0; }
    .ad-page .ad-cell.isi.out { opacity: .55; }
    .ad-page .ad-cell.isi.sel { box-shadow: inset 0 0 0 2px #fff, inset 0 0 0 4px rgba(30,20,80,.35); }
    .ad-page .ad-chip { display: block; padding: 1px 2px; color: #fff; font-size: 10px; font-weight: 700; line-height: 1.35; text-shadow: 0 1px 1px rgba(0,0,0,.18); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ad-page .ad-more { font-size: 10px; font-weight: 800; color: #fff; padding: 0 2px; opacity: .9; }

    .ad-page .ad-legend { display: flex; gap: 14px; flex-wrap: wrap; padding: 10px 20px; border-top: 1px solid var(--ad-line); background: #faf9ff; font-size: 12px; color: var(--ad-muted); }
    .ad-page .ad-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .ad-page .ad-legend i { width: 10px; height: 10px; border-radius: 3px; background: var(--tx); }

    .ad-page .ad-day { padding: 14px 20px; border-top: 1px solid var(--ad-line); }
    .ad-page .ad-day-title { font-size: 13px; font-weight: 700; margin-bottom: 8px; }
    .ad-page .ad-day-empty { font-size: 12px; color: var(--ad-muted); }

    /* Event (berlangsung & terdekat) */
    .ad-page .ad-ev { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 14px; margin-bottom: 8px; background: var(--tx); color: #fff; box-shadow: 0 10px 20px -12px var(--tx); cursor: pointer; transition: filter .15s; }
    .ad-page .ad-ev:hover { filter: brightness(1.06); }
    .ad-page .ad-ev:last-child { margin-bottom: 0; }
    .ad-page .ad-ev-date { width: 46px; height: 50px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; border-radius: 12px; background: rgba(255,255,255,.24); color: #fff; line-height: 1.1; box-shadow: inset 0 0 0 1px rgba(255,255,255,.3); }
    .ad-page .ad-ev-date b { font-size: 18px; font-weight: 800; }
    .ad-page .ad-ev-date small { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; opacity: .9; }
    .ad-page .ad-ev-body { flex: 1; min-width: 0; }
    .ad-page .ad-ev-name { font-size: 13px; font-weight: 800; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ad-page .ad-ev-meta { font-size: 11.5px; color: rgba(255,255,255,.9); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ad-page .ad-ev-when { flex-shrink: 0; padding: 3px 9px; border-radius: 999px; background: rgba(255,255,255,.26); color: #fff; font-size: 11px; font-weight: 700; }
    .ad-page .ad-live { display: inline-flex; align-items: center; gap: 6px; padding: 3px 9px; border-radius: 999px; background: rgba(242,85,155,.12); color: #d6336c; font-size: 11px; font-weight: 700; }
    .ad-page .ad-live::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; animation: adPulse 1.4s ease-in-out infinite; }
    @keyframes adPulse { 50% { opacity: .3; } }
    .ad-page .ad-pad { padding: 0 12px 12px; }

    /* Jadwal ruangan */
    .ad-page .ad-sched { padding: 0 12px 12px; }
    .ad-page .ad-sday { display: grid; grid-template-columns: 92px 1fr; gap: 10px; padding: 9px 8px; border-radius: 12px; }
    .ad-page .ad-sday + .ad-sday { border-top: 1px dashed rgba(124,108,246,.16); border-radius: 0; }
    .ad-page .ad-sday.today { background: linear-gradient(90deg, rgba(108,99,246,.1), rgba(108,99,246,0) 80%); border-radius: 12px; }
    .ad-page .ad-sday-label { font-size: 12px; font-weight: 700; color: #4b4b55; padding-top: 6px; }
    .ad-page .ad-sday.today .ad-sday-label { color: #5b4bc9; }
    .ad-page .ad-slots { display: flex; flex-wrap: wrap; gap: 6px; }
    .ad-page .ad-slot { display: inline-flex; align-items: center; gap: 8px; padding: 6px 10px; border-radius: 10px; background: linear-gradient(135deg, #8fa8ff, #5b7cfa); color: #fff; font-size: 12px; font-weight: 600; max-width: 100%; }
    .ad-page .ad-slot b { font-variant-numeric: tabular-nums; font-weight: 800; }
    .ad-page .ad-slot span { opacity: .9; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ad-page .ad-slot.pending { background: linear-gradient(135deg, #ffd36e, #f7a23b); }
    .ad-page .ad-free { padding-top: 6px; font-size: 12px; color: #a1a1aa; }
    .ad-page .ad-sched-legend { display: flex; gap: 14px; padding: 10px 20px; border-top: 1px solid var(--ad-line); background: #faf9ff; font-size: 12px; color: var(--ad-muted); }
    .ad-page .ad-sched-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .ad-page .ad-sched-legend i { width: 10px; height: 10px; border-radius: 3px; }

    /* Tim */
    .ad-page .ad-avatar { width: 34px; height: 34px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; background: linear-gradient(135deg, #b794f6, #5b7cfa); color: #fff; font-size: 12px; font-weight: 700; }

    /* Modal tolak */
    .ad-page .ad-modal { display: none; position: fixed; inset: 0; z-index: 99999; align-items: center; justify-content: center; padding: 20px; background: rgba(30,20,80,.32); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .ad-page .ad-modal-box { width: 420px; max-width: 100%; padding: 26px; background: rgba(255,255,255,.97); border-radius: 22px; box-shadow: 0 0 0 1px rgba(0,0,0,.06), 0 24px 60px rgba(0,0,0,.25); }
    .ad-page .ad-modal-title { font-size: 17px; font-weight: 700; letter-spacing: -.015em; margin: 0 0 6px; }
    .ad-page .ad-modal-text { font-size: 13px; color: var(--ad-muted); margin: 0 0 14px; }
    .ad-page .ad-textarea { width: 100%; min-height: 90px; padding: 12px 14px; border-radius: 12px; resize: vertical; border: 1px solid var(--ad-line); background: #f7f5ff; font: inherit; font-size: 13px; outline: none; }
    .ad-page .ad-textarea:focus { background: #fff; border-color: var(--ad-accent); box-shadow: 0 0 0 4px var(--ad-accent-soft); }
    .ad-page .ad-modal-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 16px; }
    .ad-page .ad-modal-actions .ad-btn { height: 40px; }
    .ad-page .ad-btn-danger { background: linear-gradient(135deg, #ff8a80, #e5484d); color: #fff; }

    @media (max-width: 1200px) {
        .ad-page .ad-row.r-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 1100px) {
        .ad-page .ad-stats { grid-template-columns: repeat(2, 1fr); }
        .ad-page .ad-row.r-2, .ad-page .ad-row.r-2b, .ad-page .ad-row.r-3 { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .ad-page .ad-stats { grid-template-columns: 1fr; }
        .ad-page .ad-cell { min-height: 64px; }
        .ad-page .ad-sday { grid-template-columns: 1fr; }
    }
</style>

@php
    $namaUser = auth()->user()?->karyawan?->nama ?? auth()->user()?->name ?? 'Admin';
    $perluTindakan = $totalPeminjamanMenunggu + $totalDukunganMenunggu;
    $peringatanTambahan = collect($peringatanTambahan ?? []);

    $namaItem = fn ($p) => $p->aset?->nama_aset ?? $p->ruangan?->nama_ruangan ?? 'Peminjaman';
    $namaPeminjam = fn ($p) => $p->user?->karyawan?->nama ?? $p->user?->name ?? '-';
    $waktuSelesai = fn ($p) => \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M') . ' ' . substr($p->jam_selesai, 0, 5);

    /*
     * Jadwal ruangan 7 hari ke depan (hanya baca, logika sama dengan dashboard karyawan):
     * pengajuan menunggu & disetujui yang belum dikembalikan.
     */
    $hariIni = now()->startOfDay();
    $bookingRuangan = \App\Models\Peminjaman::with(['ruangan', 'user.karyawan'])
        ->whereNotNull('ruangan_id')
        ->whereIn('status', ['PENDING', 'DISETUJUI'])
        ->where(fn ($q) => $q->whereNull('status_pengembalian')->orWhere('status_pengembalian', '!=', 'DIKEMBALIKAN'))
        ->whereDate('tanggal_mulai', '<=', $hariIni->copy()->addDays(6)->toDateString())
        ->whereDate('tanggal_selesai', '>=', $hariIni->toDateString())
        ->orderBy('jam_mulai')
        ->get();

    $jadwalRuangan = collect(range(0, 6))->map(function ($i) use ($hariIni, $bookingRuangan, $namaPeminjam) {
        $hari = $hariIni->copy()->addDays($i);
        $tgl = $hari->toDateString();

        return [
            'label' => $i === 0 ? 'Hari ini' : ($i === 1 ? 'Besok' : $hari->locale('id')->translatedFormat('D, d M')),
            'today' => $i === 0,
            'items' => $bookingRuangan
                ->filter(fn ($b) => \Carbon\Carbon::parse($b->tanggal_mulai)->toDateString() <= $tgl
                    && \Carbon\Carbon::parse($b->tanggal_selesai)->toDateString() >= $tgl)
                ->map(fn ($b) => [
                    'ruangan'  => $b->ruangan?->nama_ruangan ?? '-',
                    'jam'      => substr($b->jam_mulai, 0, 5) . '–' . substr($b->jam_selesai, 0, 5),
                    'peminjam' => $namaPeminjam($b),
                    'kegiatan' => $b->keperluan ?: 'Peminjaman ruangan',
                    'pending'  => $b->status === 'PENDING',
                ])->values(),
        ];
    });
    $totalBookingMinggu = $bookingRuangan->count();

    $jumlahPeringatan = $terlambat->count() + $jatuhTempo->count()
        + ($ringkasan['aset_rusak'] ? 1 : 0) + ($ringkasan['aset_perbaikan'] ? 1 : 0)
        + $peringatanTambahan->count();

    $icoBox  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>';
    $icoRoom = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16"/><path d="M16 9h2a2 2 0 0 1 2 2v10M2 21h20M9 7h2M9 11h2M9 15h2"/></svg>';
    $icoCal  = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>';
    $icoWarn = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/></svg>';
    $icoClock = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';
    $icoTool = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.4-.6-.6-2.4z"/></svg>';
    $icoUser = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>';
    $chev = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px;color:#a8a0e8;flex-shrink:0"><path d="m9 6 6 6-6 6"/></svg>';
@endphp

<div class="ad-page">

    {{-- HEADER + AKSES CEPAT --}}
    <div class="ad-head">
        <div>
            <h2 class="ad-title">Halo, {{ $namaUser }}   </h2>
            <p class="ad-sub">{{ now()->translatedFormat('l, d F Y') }} · Ada <b>{{ $perluTindakan }}</b> hal yang menunggu tindakan Anda.</p>
        </div>
        <div class="ad-quick">
            <a href="{{ route('peminjaman.kelola') }}" class="primary">{!! $icoBox !!} Kelola Pinjaman</a>
            <a href="{{ route('dukungan.index') }}">{!! $icoCal !!} Dukungan Kegiatan</a>
            <a href="{{ route('publikasi.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l18-8v18L3 13zM11 15l1 6"/></svg> Publikasi</a>
            <a href="{{ route('event.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="3"/><path d="M3 9h18M8 2v4M16 2v4M8 13h3v3H8z"/></svg> Kalender</a>
        </div>
    </div>

    @if (session('success')) <div class="ad-alert">{{ session('success') }}</div> @endif
    @if (session('error'))   <div class="ad-alert err">{{ session('error') }}</div> @endif
    @if ($errors->any())     <div class="ad-alert err">{{ $errors->first() }}</div> @endif

    {{-- STATISTIK --}}
    <div class="ad-stats">
        <a href="{{ route('peminjaman.kelola') }}" class="ad-stat">
            <div class="ad-stat-icon">{!! $icoClock !!}</div>
            <div><div class="ad-stat-label">Perlu Tindakan</div><div class="ad-stat-value">{{ $perluTindakan }}</div></div>
        </a>
        <a href="{{ route('event.index') }}" class="ad-stat">
            <div class="ad-stat-icon">{!! $icoCal !!}</div>
            <div><div class="ad-stat-label">Event 7 Hari Ke Depan</div><div class="ad-stat-value">{{ $eventMingguIni }}</div></div>
        </a>
        <a href="{{ route('peminjaman.kelola', ['tab' => 'dipinjam']) }}" class="ad-stat">
            <div class="ad-stat-icon">{!! $icoWarn !!}</div>
            <div><div class="ad-stat-label">Pengembalian Terlambat</div><div class="ad-stat-value">{{ $terlambat->count() }}</div></div>
        </a>
        <a href="{{ route('admin.status.index') }}" class="ad-stat">
            <div class="ad-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14.5a6.5 6.5 0 0 1 3.5 5.5"/></svg></div>
            <div><div class="ad-stat-label">Tim Tersedia</div><div class="ad-stat-value">{{ $timTersedia }}<small> / {{ $timStatus->count() }}</small></div></div>
        </a>
    </div>

    {{-- ANTREAN + KALENDER --}}
    <div class="ad-row r-2">

        {{-- ANTREAN TINDAKAN --}}
        <div class="ad-card">
            <div class="ad-card-head">
                <div>
                    <h3 class="ad-card-title">Antrean & Persetujuan<span class="ad-count">{{ $perluTindakan }}</span></h3>
                    <div class="ad-card-sub">Pengajuan yang menunggu keputusan</div>
                </div>
                <a href="{{ route('peminjaman.kelola') }}" class="ad-link">Semua</a>
            </div>

            <div class="ad-tabs">
                <button type="button" class="ad-tab active" data-pane="paneP">Peminjaman<b>{{ $totalPeminjamanMenunggu }}</b></button>
                <button type="button" class="ad-tab" data-pane="paneD">Dukungan Kegiatan<b>{{ $totalDukunganMenunggu }}</b></button>
            </div>

            <div class="ad-pane active" id="paneP">
                <div class="ad-list">
                    @forelse ($antreanPeminjaman as $p)
                        <div class="ad-item">
                            <div class="ad-item-icon {{ $p->ruangan_id ? 'g-purple' : 'g-blue' }}">{!! $p->ruangan_id ? $icoRoom : $icoBox !!}</div>
                            <div class="ad-item-body">
                                <div class="ad-item-title">{{ $namaItem($p) }}{{ !$p->ruangan_id && $p->jumlah > 1 ? ' · ' . $p->jumlah . ' unit' : '' }}</div>
                                <div class="ad-item-meta">
                                    {{ $namaPeminjam($p) }} ·
                                    {{ \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M') }} {{ substr($p->jam_mulai, 0, 5) }}
                                </div>
                            </div>
                            <div class="ad-item-actions">
                                <form action="{{ route('peminjaman.approve', $p->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="DISETUJUI">
                                    <button type="submit" class="ad-btn ad-btn-ok">Setujui</button>
                                </form>
                                <button type="button" class="ad-btn ad-btn-no btn-tolak" data-id="{{ $p->id }}" data-nama="{{ $namaItem($p) }}">Tolak</button>
                            </div>
                        </div>
                    @empty
                        <div class="ad-empty">{!! str_replace('<svg ', '<svg style="width:32px;height:32px" ', $icoBox) !!}<div>Tidak ada pengajuan peminjaman yang menunggu.</div></div>
                    @endforelse
                </div>
                @if ($totalPeminjamanMenunggu > $antreanPeminjaman->count())
                    <div style="padding:0 20px 16px"><a href="{{ route('peminjaman.kelola') }}" class="ad-link">Lihat {{ $totalPeminjamanMenunggu - $antreanPeminjaman->count() }} lainnya</a></div>
                @endif
            </div>

            <div class="ad-pane" id="paneD">
                <div class="ad-list">
                    @forelse ($antreanDukungan as $d)
                        <div class="ad-item">
                            <div class="ad-item-icon g-orange">{!! $icoCal !!}</div>
                            <div class="ad-item-body">
                                <div class="ad-item-title">{{ $d->nama_event }}</div>
                                <div class="ad-item-meta">
                                    {{ $d->user?->name ?? '-' }} · {{ \Carbon\Carbon::parse($d->tanggal_pelaksanaan)->translatedFormat('d M Y') }}
                                </div>
                            </div>
                            <div class="ad-item-actions">
                                <a href="{{ route('dukungan.index') }}" class="ad-btn ad-btn-ghost">Tinjau</a>
                            </div>
                        </div>
                    @empty
                        <div class="ad-empty">{!! str_replace('<svg ', '<svg style="width:32px;height:32px" ', $icoCal) !!}<div>Tidak ada permohonan dukungan kegiatan yang menunggu.</div></div>
                    @endforelse
                </div>
                @if ($totalDukunganMenunggu > $antreanDukungan->count())
                    <div style="padding:0 20px 16px"><a href="{{ route('dukungan.index') }}" class="ad-link">Lihat {{ $totalDukunganMenunggu - $antreanDukungan->count() }} lainnya</a></div>
                @endif
            </div>
        </div>

        {{-- KALENDER EVENT (data & warna sama dengan halaman Event/Kalender) --}}
        <div class="ad-card acc-blue">
            <div class="ad-card-head">
                <div>
                    <h3 class="ad-card-title">Kalender Event</h3>
                    <div class="ad-card-sub">Klik tanggal berwarna untuk melihat keterangan kegiatan</div>
                </div>
                <a href="{{ route('event.index') }}" class="ad-link">Kelola</a>
            </div>

            <div class="ad-cal-bar">
                <div class="ad-month" id="adMonth">—</div>
                <button type="button" class="ad-icon-btn" id="adPrev" aria-label="Bulan sebelumnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
                <button type="button" class="ad-icon-btn" id="adNext" aria-label="Bulan berikutnya"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg></button>
                <span class="ad-spacer"></span>
                <button type="button" class="ad-today" id="adToday">Hari ini</button>
            </div>

            <div class="ad-wd kal-wd"><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div></div>
            <div class="ad-grid kal-tiles berlabel" id="adGrid"></div>
            <div class="kal-day" id="adDay"></div>

            <div class="ad-legend">
                <span style="--tx: #6EAE78;"><i></i> Internal</span>
                <span style="--tx: #E5A044;"><i></i> Penting</span>
                <span style="--tx: #5C88D9;"><i></i> Eksternal</span>
                <span style="--tx: #8B654B;"><i></i> Khusus</span>
            </div>

        </div>
    </div>

    {{-- EVENT BERLANGSUNG + EVENT TERDEKAT + PERINGATAN --}}
    <div class="ad-row r-3">

        <div class="ad-card acc-pink">
            <div class="ad-card-head">
                <div>
                    <h3 class="ad-card-title">Sedang Berlangsung</h3>
                    <div class="ad-card-sub">Kegiatan di kalender hari ini</div>
                </div>
                <span class="ad-live">Hari ini</span>
            </div>
            <div class="ad-pad" id="adLive"><div class="ad-day-empty" style="padding:0 8px 8px">Memuat agenda…</div></div>
        </div>

        <div class="ad-card acc-orange">
            <div class="ad-card-head">
                <div>
                    <h3 class="ad-card-title">Event Terdekat</h3>
                    <div class="ad-card-sub">Agenda berikutnya di kalender</div>
                </div>
                <a href="{{ route('event.index') }}" class="ad-link">Kalender</a>
            </div>
            <div class="ad-pad" id="adNextEv"><div class="ad-day-empty" style="padding:0 8px 8px">Memuat agenda…</div></div>
        </div>

        <div class="ad-card acc-pink">
            <div class="ad-card-head">
                <div>
                    <h3 class="ad-card-title">Peringatan @if ($jumlahPeringatan)<span class="ad-count">{{ $jumlahPeringatan }}</span>@endif</h3>
                    <div class="ad-card-sub">Hal yang perlu segera diperhatikan</div>
                </div>
            </div>
            <div class="ad-list">
                @foreach ($terlambat as $p)
                    <a href="{{ route('peminjaman.kelola', ['tab' => 'dipinjam']) }}" class="ad-item">
                        <div class="ad-item-icon g-red">{!! $icoWarn !!}</div>
                        <div class="ad-item-body">
                            <div class="ad-item-title">{{ $namaItem($p) }}</div>
                            <div class="ad-item-meta">{{ $namaPeminjam($p) }} · seharusnya kembali {{ $waktuSelesai($p) }}</div>
                        </div>
                        <span class="ad-badge b-red">Terlambat</span>
                    </a>
                @endforeach
                @foreach ($jatuhTempo as $p)
                    <a href="{{ route('peminjaman.kelola', ['tab' => 'dipinjam']) }}" class="ad-item">
                        <div class="ad-item-icon g-orange">{!! $icoClock !!}</div>
                        <div class="ad-item-body">
                            <div class="ad-item-title">{{ $namaItem($p) }}</div>
                            <div class="ad-item-meta">{{ $namaPeminjam($p) }} · kembali {{ $waktuSelesai($p) }}</div>
                        </div>
                        <span class="ad-badge b-amber">Segera</span>
                    </a>
                @endforeach
                @if ($ringkasan['aset_rusak'])
                    <a href="{{ route('aset.index') }}" class="ad-item">
                        <div class="ad-item-icon g-red">{!! $icoTool !!}</div>
                        <div class="ad-item-body"><div class="ad-item-title">{{ $ringkasan['aset_rusak'] }} aset rusak berat</div><div class="ad-item-meta">Perlu penggantian atau penghapusan</div></div>
                        {!! $chev !!}
                    </a>
                @endif
                @if ($ringkasan['aset_perbaikan'])
                    <a href="{{ route('aset.index') }}" class="ad-item">
                        <div class="ad-item-icon g-orange">{!! $icoTool !!}</div>
                        <div class="ad-item-body"><div class="ad-item-title">{{ $ringkasan['aset_perbaikan'] }} aset dalam perbaikan</div><div class="ad-item-meta">Belum bisa dipinjam</div></div>
                        {!! $chev !!}
                    </a>
                @endif
                @foreach ($peringatanTambahan as $w)
                    <a href="{{ $w['url'] }}" class="ad-item">
                        <div class="ad-item-icon {{ ['red' => 'g-red', 'amber' => 'g-orange'][$w['level']] ?? 'g-blue' }}">{!! $w['level'] === 'blue' ? $icoUser : $icoWarn !!}</div>
                        <div class="ad-item-body"><div class="ad-item-title">{{ $w['teks'] }}</div></div>
                        {!! $chev !!}
                    </a>
                @endforeach
                @if (! $jumlahPeringatan)
                    <div class="ad-ok">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m8 12.5 3 3 5-6"/></svg>
                        Semua aman, tidak ada peringatan.
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- JADWAL RUANGAN + TIM --}}
    <div class="ad-row r-2b">

        <div class="ad-card acc-blue">
            <div class="ad-card-head">
                <div>
                    <h3 class="ad-card-title">Jadwal Ruangan @if ($totalBookingMinggu)<span class="ad-count">{{ $totalBookingMinggu }}</span>@endif</h3>
                    <div class="ad-card-sub">Pemakaian ruangan 7 hari ke depan</div>
                </div>
                <a href="{{ route('peminjaman.kelola') }}" class="ad-link">Kelola</a>
            </div>
            <div class="ad-sched">
                @foreach ($jadwalRuangan as $hari)
                    <div class="ad-sday {{ $hari['today'] ? 'today' : '' }}">
                        <div class="ad-sday-label">{{ $hari['label'] }}</div>
                        <div class="ad-slots">
                            @forelse ($hari['items'] as $slot)
                                <div class="ad-slot {{ $slot['pending'] ? 'pending' : '' }}" title="{{ $slot['ruangan'] }} · {{ $slot['jam'] }} · {{ $slot['kegiatan'] }}{{ $slot['pending'] ? ' (menunggu persetujuan)' : '' }}">
                                    <b>{{ $slot['jam'] }}</b><span>{{ $slot['ruangan'] }} · {{ $slot['kegiatan'] }}</span>
                                </div>
                            @empty
                                <div class="ad-free">Semua ruangan kosong</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="ad-sched-legend">
                <span><i style="background:linear-gradient(135deg,#8fa8ff,#5b7cfa)"></i> Disetujui</span>
                <span><i style="background:linear-gradient(135deg,#ffd36e,#f7a23b)"></i> Menunggu persetujuan</span>
            </div>
        </div>

        <div class="ad-card acc-green">
            <div class="ad-card-head">
                <div><h3 class="ad-card-title">Ketersediaan Tim</h3><div class="ad-card-sub">Status admin dan staf Humas</div></div>
                <a href="{{ route('admin.status.index') }}" class="ad-link">Atur</a>
            </div>
            <div class="ad-list">
                @forelse ($timStatus as $s)
                    @php
                        $nm = $s->user?->karyawan?->nama ?? $s->user?->name ?? 'Admin';
                        [$bc, $lb] = match ($s->status_ketersediaan) {
                            'TERSEDIA' => ['b-green', 'Tersedia'],
                            'SIBUK'    => ['b-amber', 'Sibuk'],
                            default    => ['b-red', 'Tugas Luar'],
                        };
                    @endphp
                    <div class="ad-item">
                        <div class="ad-avatar">{{ strtoupper(mb_substr($nm, 0, 1)) }}</div>
                        <div class="ad-item-body">
                            <div class="ad-item-title">{{ $nm }}</div>
                            <div class="ad-item-meta">{{ $s->deskripsi_pekerjaan ?: ($s->user?->karyawan?->unit?->nama_unit ?? '—') }}</div>
                        </div>
                        <span class="ad-badge {{ $bc }}">{{ $lb }}</span>
                    </div>
                @empty
                    <div class="ad-empty">Belum ada status tim yang tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- MODAL TOLAK --}}
    <div class="ad-modal" id="adModal">
        <div class="ad-modal-box">
            <h3 class="ad-modal-title">Tolak pengajuan?</h3>
            <p class="ad-modal-text">Pengajuan <strong id="adModalNama">-</strong>. Alasan penolakan wajib diisi.</p>
            <form id="adModalForm" method="POST">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="DITOLAK">
                <textarea name="alasan_penolakan" class="ad-textarea" maxlength="255" required placeholder="Tulis alasan penolakan…"></textarea>
                <div class="ad-modal-actions">
                    <button type="button" class="ad-btn ad-btn-ghost" id="adModalBatal">Batal</button>
                    <button type="submit" class="ad-btn ad-btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
(function () {
    /* ---------- Tab antrean ---------- */
    document.querySelectorAll('.ad-tab').forEach(function (t) {
        t.addEventListener('click', function () {
            document.querySelectorAll('.ad-tab').forEach(function (x) { x.classList.remove('active'); });
            document.querySelectorAll('.ad-pane').forEach(function (x) { x.classList.remove('active'); });
            t.classList.add('active');
            document.getElementById(t.dataset.pane).classList.add('active');
        });
    });

    /* ---------- Modal tolak ---------- */
    const modal = document.getElementById('adModal');
    const form = document.getElementById('adModalForm');
    const URL_TOLAK = @json(route('peminjaman.reject', ['id' => '__ID__']));

    document.querySelectorAll('.btn-tolak').forEach(function (b) {
        b.addEventListener('click', function () {
            form.action = URL_TOLAK.replace('__ID__', b.dataset.id);
            document.getElementById('adModalNama').textContent = b.dataset.nama;
            form.querySelector('textarea').value = '';
            modal.style.display = 'flex';
        });
    });
    document.getElementById('adModalBatal').addEventListener('click', function () { modal.style.display = 'none'; });
    modal.addEventListener('click', function (e) { if (e.target === modal) modal.style.display = 'none'; });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') modal.style.display = 'none'; });

    /* ---------- Kalender, event berlangsung & terdekat (sumber data sama dengan halaman Kalender) ---------- */
    const URL_EVENTS = @json(route('kalender.events.json'));
    const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const BLN = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const HARI = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const WARNA_RESMI = ['#6EAE78', '#E5A044', '#5C88D9', '#8B654B'];
    const WARNA_DEFAULT = '#6EAE78';

    const pad = function (n) { return String(n).padStart(2, '0'); };
    const key = function (d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); };
    const fromKey = function (k) { const p = k.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); };
    const esc = function (t) { const d = document.createElement('div'); d.textContent = t == null ? '' : t; return d.innerHTML.replace(/"/g, '&quot;'); };

    const warna = function (c) {
        c = String(c || '').toUpperCase();
        return WARNA_RESMI.indexOf(c) > -1 ? c : WARNA_DEFAULT;
    };
    const gaya = function (c) { return '--tx:' + warna(c); };
    const URL_KALENDER = @json(route('event.index'));


    const jamDari = function (s) {
        s = String(s || '');
        if (s.indexOf('T') === -1) return '';
        const j = s.slice(11, 16);
        return j === '00:00' ? '' : j;
    };

    const today = new Date();
    const todayKey = key(today);
    let view = new Date(today.getFullYear(), today.getMonth(), 1);
    let selected = todayKey;
    let events = [];
    let map = {};
    let status = 'memuat'; // memuat | siap | gagal

    function susun(data) {
        events = data.filter(function (e) { return String(e.start || '').length >= 10; })
            .sort(function (a, b) { return String(a.start).localeCompare(String(b.start)); });
        map = {};
        events.forEach(function (e) {
            const k = String(e.start).slice(0, 10);
            (map[k] = map[k] || []).push(e);
        });
    }

    function meta(e) {
        const p = e.extendedProps || {};
        const jam = jamDari(e.start);
        const jenis = p.type === 'pengingat' ? 'Pengingat' : 'Dukungan kegiatan';
        return [jenis, jam ? jam + ' WIB' : '', p.keterangan || ''].filter(Boolean).join(' · ');
    }

    function kartuEvent(e, label) {
        const d = fromKey(String(e.start).slice(0, 10));
        return '<div class="ad-ev" data-k="' + String(e.start).slice(0, 10) + '" style="' + gaya(e.color) + '">' +
            '<div class="ad-ev-date"><b>' + d.getDate() + '</b><small>' + BLN[d.getMonth()] + '</small></div>' +
            '<div class="ad-ev-body"><div class="ad-ev-name" title="' + esc(e.title) + '">' + esc(e.title) + '</div>' +
            '<div class="ad-ev-meta" title="' + esc(meta(e)) + '">' + esc(meta(e)) + '</div></div>' +
            (label ? '<span class="ad-ev-when">' + label + '</span>' : '') +
            '</div>';
    }

    function kosong(teks) { return '<div class="ad-day-empty" style="padding:0 8px 8px">' + teks + '</div>'; }

    function renderDaftar() {
        const live = document.getElementById('adLive');
        const next = document.getElementById('adNextEv');

        if (status !== 'siap') {
            const t = status === 'gagal' ? 'Agenda gagal dimuat. Muat ulang halaman.' : 'Memuat agenda…';
            live.innerHTML = kosong(t); next.innerHTML = kosong(t);
            return;
        }

        const hariIni = map[todayKey] || [];
        live.innerHTML = hariIni.length
            ? hariIni.map(function (e) { const j = jamDari(e.start); return kartuEvent(e, j ? j : 'Seharian'); }).join('')
            : kosong('Tidak ada kegiatan yang berlangsung hari ini.');

        const mendatang = events.filter(function (e) { return String(e.start).slice(0, 10) > todayKey; }).slice(0, 5);
        next.innerHTML = mendatang.length
            ? mendatang.map(function (e) {
                const selisih = Math.round((fromKey(String(e.start).slice(0, 10)) - fromKey(todayKey)) / 86400000);
                return kartuEvent(e, selisih === 1 ? 'Besok' : selisih + ' hari lagi');
            }).join('')
            : kosong('Belum ada agenda mendatang.');
    }

    function render() {
        document.getElementById('adMonth').textContent = BULAN[view.getMonth()] + ' ' + view.getFullYear();

        const offset = (view.getDay() + 6) % 7;
        const start = new Date(view); start.setDate(1 - offset);
        let html = '';

        for (let i = 0; i < 42; i++) {
            const d = new Date(start); d.setDate(start.getDate() + i);
            const k = key(d), evs = map[k] || [];
            const cls = ['ad-cell'];
            if (evs.length) cls.push('isi');
            if (d.getMonth() !== view.getMonth()) cls.push('out');
            if (k === todayKey) cls.push('today');
            if (k === selected) cls.push('sel');

            const label = evs.slice(0, 2).map(function (e) {
                return '<span class="kal-label">' + esc(e.title) + '</span>';
            }).join('') + (evs.length > 2 ? '<span class="kal-label-more">+' + (evs.length - 2) + ' lagi</span>' : '');
            const judul = evs.length ? ' title="' + esc(evs.map(function (e) { return e.title; }).join(', ')) + '"' : '';

            html += '<div class="' + cls.join(' ') + '" data-k="' + k + '"' + judul + ' style="' + window.KalenderPopout.isiSel(evs) + '"><span class="ad-dn">' + d.getDate() + '</span>' + label + '</div>';
        }
        document.getElementById('adGrid').innerHTML = html;
        window.KalenderPopout.tampilkan(document.getElementById('adDay'), status === 'siap' ? selected : null, map[selected] || [], {
            kosong: status === 'gagal' ? 'Agenda gagal dimuat.' : 'Memuat agenda…',
            aksi: [{ label: 'Buka Kalender', kelas: 'ghost', href: URL_KALENDER }],
        });


        renderDaftar();
    }

    document.getElementById('adGrid').addEventListener('click', function (e) {
        const c = e.target.closest('.ad-cell');
        if (!c) return;
        selected = c.dataset.k;
        const d = fromKey(selected);
        if (d.getMonth() !== view.getMonth()) view = new Date(d.getFullYear(), d.getMonth(), 1);
        render();
    });

    /* Kartu event berlangsung / terdekat: klik untuk melihat keterangan lengkap */
    ['adLive', 'adNextEv'].forEach(function (id) {
        document.getElementById(id).addEventListener('click', function (e) {
            const kartu = e.target.closest('.ad-ev');
            if (!kartu) return;
            selected = kartu.dataset.k;
            const d = fromKey(selected);
            view = new Date(d.getFullYear(), d.getMonth(), 1);
            render();
            document.getElementById('adDay').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });
    document.getElementById('adPrev').addEventListener('click', function () { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); render(); });
    document.getElementById('adNext').addEventListener('click', function () { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); render(); });
    document.getElementById('adToday').addEventListener('click', function () { view = new Date(today.getFullYear(), today.getMonth(), 1); selected = todayKey; render(); });

    render();

    fetch(URL_EVENTS, { headers: { 'Accept': 'application/json' } })
        .then(function (res) { if (!res.ok) throw new Error(res.status); return res.json(); })
        .then(function (data) { susun(Array.isArray(data) ? data : []); status = 'siap'; render(); })
        .catch(function () { status = 'gagal'; render(); });
})();
</script>
