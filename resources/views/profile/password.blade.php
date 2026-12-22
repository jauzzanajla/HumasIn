@extends('layouts.app')

@section('title', 'Ganti Password')
@section('page-title', 'Ganti Password')
@section('page-description', 'Perbarui password akun Anda')

@section('content')

<style>
    .gp-page {
        --gp-accent: #6c63f6;
        --gp-accent-soft: rgba(108,99,246, .12);
        --gp-text: #1d1d1f;
        --gp-muted: #55556a;
        --gp-line: rgba(76,60,190,.13);
        --gp-shadow: 0 1px 2px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.04);

        max-width: 700px; margin: 0 auto; color: var(--gp-text);
        -webkit-font-smoothing: antialiased;
    }
    .gp-page *, .gp-page *::before, .gp-page *::after { box-sizing: border-box; }

    .gp-page .gp-card { background: #fff; border: 1px solid var(--gp-line); border-radius: 18px; box-shadow: var(--gp-shadow); padding: 24px; }
    .gp-page .gp-head { display: flex; align-items: center; gap: 12px; margin-bottom: 22px; }
    .gp-page .gp-icon { width: 36px; height: 36px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; background: rgba(108,99,246,.14); color: #5b4bc9; }
    .gp-page .gp-icon svg { width: 18px; height: 18px; }
    .gp-page .gp-title { font-size: 14px; font-weight: 700; margin: 0; }
    .gp-page .gp-desc { font-size: 12px; color: var(--gp-muted); margin: 2px 0 0; }

    .gp-page .gp-field { margin-bottom: 18px; }
    .gp-page .gp-label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 6px; }
    .gp-page .gp-wrap { position: relative; }
    .gp-page .gp-control {
        width: 100%; height: 42px; padding: 0 44px 0 14px; border-radius: 10px;
        border: 1px solid var(--gp-line); background: rgba(108,99,246,.1); color: var(--gp-text);
        font: inherit; font-size: 13px; outline: none; transition: background .15s, box-shadow .15s, border-color .15s;
    }
    .gp-page .gp-control::placeholder { color: #7a70c8; }
    .gp-page .gp-control:focus { background: #fff; border-color: var(--gp-accent); box-shadow: 0 0 0 4px var(--gp-accent-soft); }
    .gp-page .gp-control.is-invalid { border-color: rgba(255,59,48,.5); background: rgba(255,59,48,.04); }
    .gp-page .gp-eye { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 32px; height: 32px; display: grid; place-items: center; border: 0; border-radius: 8px; background: transparent; color: #7a70c8; cursor: pointer; }
    .gp-page .gp-eye:hover { background: rgba(108,99,246,.12); color: #5b4bc9; }
    .gp-page .gp-eye svg { width: 17px; height: 17px; }
    .gp-page .gp-hint { font-size: 11px; color: var(--gp-muted); margin-top: 6px; }
    .gp-page .gp-error { font-size: 12px; font-weight: 600; color: #c9342a; margin-top: 6px; }

    .gp-page .gp-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--gp-line); }
    .gp-page .gp-btn {
        display: inline-flex; align-items: center; justify-content: center; height: 40px; padding: 0 18px; border-radius: 10px; border: 0;
        background: linear-gradient(135deg, #8b7bf7, #4f8bff); color: #fff; font: inherit; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; text-decoration: none;
    }
    .gp-page .gp-btn:hover { filter: brightness(1.06); }
    .gp-page .gp-btn:disabled { opacity: .7; cursor: wait; }
    .gp-page .gp-btn-ghost { background: rgba(108,99,246,.12); color: #3a3a3c; }

    @media (max-width: 480px) {
        .gp-page .gp-card { padding: 18px 16px; }
        .gp-page .gp-actions { flex-direction: column-reverse; }
        .gp-page .gp-btn { width: 100%; height: 44px; }
    }
</style>

<div class="gp-page">
    <div class="gp-card">

        <div class="gp-head">
            <div class="gp-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
            </div>
            <div>
                <h4 class="gp-title">Ganti Password</h4>
                <p class="gp-desc">Gunakan password yang kuat dan belum pernah dipakai.</p>
            </div>
        </div>

        <form id="gpForm" action="{{ route('profile.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="gp-field">
                <label class="gp-label" for="password_lama">Password Lama</label>
                <div class="gp-wrap">
                    <input type="password" id="password_lama" name="password_lama" class="gp-control @error('password_lama') is-invalid @enderror" placeholder="Masukkan password lama" autocomplete="current-password">
                    <button type="button" class="gp-eye" data-target="password_lama" aria-label="Tampilkan password"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
                </div>
                @error('password_lama')
                    <div class="gp-error" role="alert">{{ $message }}</div>
                @enderror
            </div>

            <div class="gp-field">
                <label class="gp-label" for="password_baru">Password Baru</label>
                <div class="gp-wrap">
                    <input type="password" id="password_baru" name="password_baru" class="gp-control @error('password_baru') is-invalid @enderror" placeholder="Minimal 8 karakter" autocomplete="new-password">
                    <button type="button" class="gp-eye" data-target="password_baru" aria-label="Tampilkan password"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
                </div>
                <div class="gp-hint">Minimal 8 karakter.</div>
                @error('password_baru')
                    <div class="gp-error" role="alert">{{ $message }}</div>
                @enderror
            </div>

            <div class="gp-field" style="margin-bottom: 0;">
                <label class="gp-label" for="password_baru_confirmation">Konfirmasi Password Baru</label>
                <div class="gp-wrap">
                    <input type="password" id="password_baru_confirmation" name="password_baru_confirmation" class="gp-control" placeholder="Ulangi password baru" autocomplete="new-password">
                    <button type="button" class="gp-eye" data-target="password_baru_confirmation" aria-label="Tampilkan password"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
                </div>
            </div>

            <div class="gp-actions">
                <a href="{{ route('profile.index') }}" class="gp-btn gp-btn-ghost">Batal</a>
                <button type="submit" id="gpSimpan" class="gp-btn">Simpan Password</button>
            </div>
        </form>

    </div>
</div>

<script>
    document.querySelectorAll('.gp-eye').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = document.getElementById(btn.dataset.target);
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
    document.getElementById('gpForm').addEventListener('submit', function () {
        const btn = document.getElementById('gpSimpan');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
    });
</script>

@endsection
