<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Jadwal Kereta</title>
    <style>
        @page { margin: 30px 26px; }
        body { color: #172B3A; font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        .header { padding-bottom: 12px; border-bottom: 2px solid #087EAD; }
        h1 { margin: 0 0 4px; color: #075985; font-size: 18px; }
        .subtitle, .generated, .footer { color: #64748B; }
        .generated { margin: 12px 0; text-align: right; font-size: 8px; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th { padding: 8px 5px; color: #fff; background: #075985; text-align: left; font-size: 8px; }
        td { padding: 7px 5px; border-bottom: 1px solid #DCE8ED; vertical-align: top; }
        tbody tr:nth-child(even) { background: #F3FAFC; }
        .empty { padding: 20px; color: #64748B; text-align: center; }
        .footer { margin-top: 14px; font-size: 8px; }
    </style>
</head>
<body>
    <header class="header">
        <h1>Alfa Train Information</h1>
        <div class="subtitle">Laporan jadwal perjalanan kereta</div>
    </header>
    <p class="generated">Tanggal cetak: {{ now()->format('d/m/Y H:i') }} | Jumlah jadwal: {{ $jadwalKereta->count() }}</p>
    <table>
        <thead>
            <tr><th>ID</th><th>Gambar</th><th>Nama kereta</th><th>Stasiun awal</th><th>Stasiun tujuan</th><th>Berangkat</th><th>Tiba</th><th>Dibuat</th><th>Diperbarui</th></tr>
        </thead>
        <tbody>
            @forelse ($jadwalKereta as $jadwal)
                <tr>
                    <td>{{ $jadwal->id }}</td>
                    <td>{{ basename($jadwal->gambar) }}</td>
                    <td>{{ $jadwal->nama_kereta }}</td>
                    <td>{{ $jadwal->stasiun_awal }}</td>
                    <td>{{ $jadwal->stasiun_tujuan }}</td>
                    <td>{{ substr($jadwal->waktu_keberangkatan, 0, 5) }}</td>
                    <td>{{ substr($jadwal->waktu_kedatangan, 0, 5) }}</td>
                    <td>{{ $jadwal->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $jadwal->updated_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td class="empty" colspan="9">Belum ada jadwal kereta untuk dilaporkan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">Alfa Train Information | Laporan jadwal kereta</div>
</body>
</html>
