@extends('layouts.admin')

@section('title', 'Detail User | Alfa Train Information')
@section('page-title', 'Detail User')

@section('content')
    <section class="admin-panel detail-panel">
        <div class="panel-heading">
            <div><h2>{{ $user->name }}</h2><p>Informasi akun pengguna.</p></div>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-ocean"><i class="bi bi-pencil-square me-2" aria-hidden="true"></i>Ubah akun</a>
        </div>
        <dl class="detail-list">
            <div><dt>Nama</dt><dd>{{ $user->name }}</dd></div>
            <div><dt>Username</dt><dd>{{ $user->username ?: '—' }}</dd></div>
            <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
            <div><dt>Peran</dt><dd>{{ $user->role === 'admin' ? 'Admin' : 'User' }}</dd></div>
            <div><dt>Dibuat</dt><dd>{{ $user->created_at->format('d M Y, H:i') }}</dd></div>
            <div><dt>Diperbarui</dt><dd>{{ $user->updated_at->format('d M Y, H:i') }}</dd></div>
        </dl>
        <a class="btn btn-light-admin mt-3" href="{{ route('admin.users.index') }}"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali ke daftar</a>
    </section>
@endsection
