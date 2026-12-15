@extends('layouts.admin')

@section('title', 'Edit Jadwal | Alfa Train Information')
@section('page-title', 'Edit Jadwal Kereta')

@section('content')
    <section class="admin-panel form-panel">
        <div class="panel-heading"><div><h2>Ubah informasi perjalanan</h2><p>Perbarui data kereta atau pilih gambar pengganti.</p></div></div>
        <form action="{{ route('admin.jadwal-kereta.update', $jadwalKereta) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.jadwal-kereta._form', ['jadwalKereta' => $jadwalKereta])
        </form>
    </section>
@endsection
