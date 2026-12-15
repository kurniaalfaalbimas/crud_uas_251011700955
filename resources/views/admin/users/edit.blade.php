@extends('layouts.admin')

@section('title', 'Edit User | Alfa Train Information')
@section('page-title', 'Edit User')

@section('content')
    <section class="admin-panel form-panel">
        <div class="panel-heading">
            <div><h2>Ubah informasi akun</h2><p>Kata sandi boleh dikosongkan jika tidak ingin menggantinya.</p></div>
        </div>
        <form action="{{ route('admin.users.update', $user) }}" method="post">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user])
        </form>
    </section>
@endsection
