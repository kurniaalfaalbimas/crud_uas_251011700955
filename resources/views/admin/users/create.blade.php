@extends('layouts.admin')

@section('title', 'Tambah User | Alfa Train Information')
@section('page-title', 'Tambah User')

@section('content')
    <section class="admin-panel form-panel">
        <div class="panel-heading">
            <div><h2>Informasi akun</h2><p>Isi data akun yang akan ditambahkan.</p></div>
        </div>
        <form action="{{ route('admin.users.store') }}" method="post">
            @csrf
            @include('admin.users._form')
        </form>
    </section>
@endsection
