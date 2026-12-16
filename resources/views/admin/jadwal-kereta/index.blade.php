@extends('layouts.admin')

@section('title', 'Data Jadwal Kereta | Alfa Train Information')
@section('page-title', 'Data Jadwal Kereta')

@push('styles')
    <link href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/3.0.7/css/responsive.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
    <section class="admin-panel">
        <div class="panel-heading panel-heading-wrap"><div><h2>Daftar jadwal kereta</h2><p>Data pada daftar ini juga ditampilkan di halaman utama.</p></div><div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-ocean" href="{{ route('admin.laporan.jadwal-kereta') }}"><i class="bi bi-file-earmark-pdf me-2"></i>Unduh laporan</a><a class="btn btn-ocean" href="{{ route('admin.jadwal-kereta.create') }}"><i class="bi bi-plus-lg me-2"></i>Tambah jadwal</a></div></div>
        <div class="table-responsive">
            <table id="jadwalTable" class="table admin-table table-hover align-middle w-100">
                <thead><tr><th>Gambar</th><th>Nama kereta</th><th>Stasiun awal</th><th>Stasiun tujuan</th><th>Berangkat</th><th>Tiba</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach ($jadwalKereta as $jadwal)
                        <tr>
                            <td><img class="table-train-image" src="{{ Storage::disk('public')->url($jadwal->gambar) }}" alt="Kereta {{ $jadwal->nama_kereta }}"></td>
                            <td class="fw-semibold">{{ $jadwal->nama_kereta }}</td>
                            <td>{{ $jadwal->stasiun_awal }}</td>
                            <td>{{ $jadwal->stasiun_tujuan }}</td>
                            <td>{{ substr($jadwal->waktu_keberangkatan, 0, 5) }}</td>
                            <td>{{ substr($jadwal->waktu_kedatangan, 0, 5) }}</td>
                            <td><div class="d-flex gap-1"><a class="btn btn-sm btn-light-ocean" href="{{ route('admin.jadwal-kereta.show', $jadwal) }}" aria-label="Lihat {{ $jadwal->nama_kereta }}" title="Lihat detail"><i class="bi bi-eye"></i></a><a class="btn btn-sm btn-light-ocean" href="{{ route('admin.jadwal-kereta.edit', $jadwal) }}" aria-label="Edit {{ $jadwal->nama_kereta }}" title="Edit"><i class="bi bi-pencil-square"></i></a><form action="{{ route('admin.jadwal-kereta.destroy', $jadwal) }}" method="post" data-delete-form data-item-name="{{ $jadwal->nama_kereta }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light-danger" type="submit" aria-label="Hapus {{ $jadwal->nama_kereta }}" title="Hapus"><i class="bi bi-trash"></i></button></form></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($jadwalKereta->isEmpty())<div class="table-empty">Belum ada jadwal. Pilih <strong>Tambah jadwal</strong> untuk mengisi data pertama.</div>@endif
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.7/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.7/js/responsive.bootstrap5.min.js"></script>
    <script>
        new DataTable('#jadwalTable', {
            responsive: true,
            pageLength: 10,
            order: [],
            columnDefs: [{ orderable: false, targets: [0, 6] }],
            language: {
                emptyTable: 'Belum ada data jadwal',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ jadwal',
                infoEmpty: 'Menampilkan 0 jadwal',
                infoFiltered: '(disaring dari _MAX_ total jadwal)',
                lengthMenu: 'Tampilkan _MENU_ jadwal',
                loadingRecords: 'Memuat data...',
                search: 'Cari:',
                zeroRecords: 'Data tidak ditemukan',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
            },
        });
    </script>
@endpush
