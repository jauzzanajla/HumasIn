@extends('layouts.app')

@section('title', 'Dashboard Super Admin | HumasIn')
@section('page-title', 'Dashboard')
@section('page-description', 'Antrean, agenda, dan peringatan layanan Humas DJPK')

@section('content')
    @php
        /*
         * Beranda Super Admin = beranda Admin (antrean & persetujuan, kalender, peringatan, jadwal ruangan).
         * Datanya diambil dari AdminDashboardController tanpa mengubah backend.
         * Grafik & statistik dipindahkan ke halaman Rekap.
         *
         * Dari $peringatan milik Super Admin, ambil yang belum dicakup beranda admin
         * (pengembalian terlambat & aset rusak sudah tampil di sana).
         */
        $dataBeranda = app(\App\Http\Controllers\AdminDashboardController::class)->index()->getData();

        $sudahDicakup = [route('peminjaman.kelola', ['tab' => 'dipinjam']), route('aset.index')];
        $peringatanTambahan = collect($peringatan)->reject(fn ($p) => in_array($p['url'], $sudahDicakup, true))->values();
    @endphp

    @include('admin._beranda', $dataBeranda + ['peringatanTambahan' => $peringatanTambahan])
@endsection
