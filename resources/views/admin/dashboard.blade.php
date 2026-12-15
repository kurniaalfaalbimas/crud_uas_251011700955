@extends('layouts.admin')

@section('title', 'Dashboard Admin | Alfa Train Information')
@section('page-title', 'Dashboard')

@section('content')
    <section class="welcome-banner">
        <div>
            <span class="welcome-eyebrow">RINGKASAN</span>
            <h2>Halo, {{ session('admin_username', 'admin') }}</h2>
            <p>Berikut ringkasan data jadwal kereta.</p>
        </div>
        <span class="welcome-train" aria-hidden="true"><i class="bi bi-train-front"></i></span>
    </section>

    <div class="row g-3 g-xl-4 mt-1">
        <div class="col-sm-6 col-xl-4">
            <article class="stat-card">
                <span class="stat-icon stat-icon-blue"><i class="bi bi-train-front"></i></span>
                <div><p>Total jadwal</p><strong>{{ number_format($totalJadwal) }}</strong><small>Jadwal tersimpan</small></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-4">
            <article class="stat-card">
                <span class="stat-icon stat-icon-cyan"><i class="bi bi-geo-alt"></i></span>
                <div><p>Stasiun awal</p><strong>{{ number_format($totalStasiunAwal) }}</strong><small>Jumlah stasiun berbeda</small></div>
            </article>
        </div>
        <div class="col-sm-6 col-xl-4">
            <article class="stat-card">
                <span class="stat-icon stat-icon-teal"><i class="bi bi-signpost-2"></i></span>
                <div><p>Stasiun tujuan</p><strong>{{ number_format($totalStasiunTujuan) }}</strong><small>Jumlah stasiun berbeda</small></div>
            </article>
        </div>
    </div>

    <section class="admin-panel mt-4">
        <div class="panel-heading">
            <div><h2>Jadwal terbaru</h2><p>Lima jadwal terakhir yang ditambahkan</p></div>
            <a href="{{ route('admin.jadwal-kereta.index') }}" class="btn btn-outline-ocean">Lihat semua jadwal <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        @if ($jadwalTerbaru->isEmpty())
            <div class="panel-empty"><i class="bi bi-calendar2-x"></i><p>Belum ada jadwal.</p><a href="{{ route('admin.jadwal-kereta.create') }}">Tambah jadwal pertama</a></div>
        @else
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead><tr><th>Nama kereta</th><th>Stasiun awal</th><th>Berangkat</th><th>Stasiun tujuan</th><th>Tiba</th></tr></thead>
                    <tbody>
                        @foreach ($jadwalTerbaru as $jadwal)
                            <tr>
                                <td class="fw-semibold">{{ $jadwal->nama_kereta }}</td>
                                <td>{{ $jadwal->stasiun_awal }}</td>
                                <td>{{ substr($jadwal->waktu_keberangkatan, 0, 5) }}</td>
                                <td>{{ $jadwal->stasiun_tujuan }}</td>
                                <td>{{ substr($jadwal->waktu_kedatangan, 0, 5) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
