@extends('layouts.admin')

@section('title', 'Kelola User | Alfa Train Information')
@section('page-title', 'Kelola User')

@push('styles')
    <link href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/3.0.7/css/responsive.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
    <section class="admin-panel">
        <div class="panel-heading panel-heading-wrap">
            <div>
                <h2>Daftar akun</h2>
                <p>Atur nama pengguna, alamat email, kata sandi, dan peran akun.</p>
            </div>
            <a class="btn btn-ocean" href="{{ route('admin.users.create') }}">
                <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Tambah user
            </a>
        </div>

        <div class="table-responsive">
            <table id="userTable" class="table admin-table table-hover align-middle w-100">
                <thead>
                    <tr><th>Nama</th><th>Username</th><th>Email</th><th>Peran</th><th>Dibuat</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->username ?: '—' }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="role-badge {{ $user->role === 'admin' ? 'role-badge-admin' : 'role-badge-user' }}">
                                    {{ $user->role === 'admin' ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a class="btn btn-sm btn-light-ocean" href="{{ route('admin.users.show', $user) }}" aria-label="Detail {{ $user->name }}" title="Lihat detail">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    <a class="btn btn-sm btn-light-ocean" href="{{ route('admin.users.edit', $user) }}" aria-label="Edit {{ $user->name }}" title="Edit akun">
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    </a>
                                    @if ($user->id !== (int) session('admin_user_id'))
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="post" data-delete-form data-item-name="{{ $user->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-light-danger" type="submit" aria-label="Hapus {{ $user->name }}" title="Hapus akun">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="active-account-label">Akun aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($users->isEmpty())
            <div class="table-empty">Belum ada akun pengguna.</div>
        @endif
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.7/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.7/js/responsive.bootstrap5.min.js"></script>
    <script>
        new DataTable('#userTable', {
            responsive: true,
            pageLength: 10,
            order: [],
            columnDefs: [{ orderable: false, targets: [5] }],
            language: {
                emptyTable: 'Belum ada akun pengguna',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ akun',
                infoEmpty: 'Menampilkan 0 akun',
                infoFiltered: '(disaring dari _MAX_ total akun)',
                lengthMenu: 'Tampilkan _MENU_ akun',
                search: 'Cari:',
                zeroRecords: 'Akun tidak ditemukan',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
            },
        });
    </script>
@endpush
