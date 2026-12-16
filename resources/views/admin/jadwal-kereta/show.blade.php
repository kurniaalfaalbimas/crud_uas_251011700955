@extends('layouts.admin')

@section('title', 'Detail Jadwal | Alfa Train Information')
@section('page-title', 'Detail Jadwal Kereta')

@section('content')
    <section class="admin-panel detail-panel">
        <div class="panel-heading"><div><h2>{{ $jadwalKereta->nama_kereta }}</h2><p>Detail jadwal perjalanan kereta.</p></div><a href="{{ route('admin.jadwal-kereta.edit', $jadwalKereta) }}" class="btn btn-ocean"><i class="bi bi-pencil-square me-2"></i>Ubah jadwal</a></div>
        <div class="row g-4 align-items-start">
            <div class="col-lg-5"><img class="detail-image" src="{{ Storage::disk('public')->url($jadwalKereta->gambar) }}" alt="Kereta {{ $jadwalKereta->nama_kereta }}"></div>
            <div class="col-lg-7"><dl class="detail-list">
                <div><dt>Nama kereta</dt><dd>{{ $jadwalKereta->nama_kereta }}</dd></div>
                <div><dt>Stasiun awal</dt><dd>{{ $jadwalKereta->stasiun_awal }}</dd></div>
                <div><dt>Stasiun tujuan</dt><dd>{{ $jadwalKereta->stasiun_tujuan }}</dd></div>
                <div><dt>Waktu keberangkatan</dt><dd>{{ substr($jadwalKereta->waktu_keberangkatan, 0, 5) }}</dd></div>
                <div><dt>Waktu kedatangan</dt><dd>{{ substr($jadwalKereta->waktu_kedatangan, 0, 5) }}</dd></div>
                <div><dt>Dibuat</dt><dd>{{ $jadwalKereta->created_at->format('d M Y, H:i') }}</dd></div>
                <div><dt>Diperbarui</dt><dd>{{ $jadwalKereta->updated_at->format('d M Y, H:i') }}</dd></div>
            </dl><a class="btn btn-light mt-3" href="{{ route('admin.jadwal-kereta.index') }}"><i class="bi bi-arrow-left me-2"></i>Kembali ke daftar</a></div>
        </div>
    </section>
@endsection
