@extends('layouts.admin')

@section('title', 'Tambah Jadwal | Alfa Train Information')
@section('page-title', 'Tambah Jadwal Kereta')

@section('content')
    <section class="admin-panel form-panel">
        <div class="panel-heading"><div><h2>Informasi perjalanan</h2><p>Isi data kereta dan waktu perjalanan.</p></div></div>
        <form action="{{ route('admin.jadwal-kereta.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            @include('admin.jadwal-kereta._form')
        </form>
    </section>
@endsection
