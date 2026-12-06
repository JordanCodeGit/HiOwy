<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Statistik Agregat — {{ $schoolName }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon-owy.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <style>
        * { box-sizing: border-box; }
        body { overflow-wrap: anywhere; font-family: 'Segoe UI', Arial, sans-serif; color: #1a1d21; background: #faf8f8; margin: 0; padding: 24px; }
        .no-print { max-width: 900px; margin: 0 auto 16px auto; display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 12px 18px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .btn { padding: 8px 16px; border-radius: 8px; border: none; background: #c81623; color: #fff; font-weight: 600; cursor: pointer; font-size: 13px; text-decoration: none; }
        .btn-sec { background: #e8e2e3; color: #2b2f36; }
        .sheet { max-width: 900px; margin: 0 auto; background: #fff; padding: 28px 32px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,.07); }
        h1 { font-size: 20px; margin: 0 0 4px 0; }
        .meta { font-size: 12px; color: #686d76; margin-bottom: 18px; }
        .notice { font-size: 11px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 8px 12px; border-radius: 8px; margin-bottom: 18px; }
        .kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 20px; }
        .kpi { border: 1px solid #e8e2e3; border-radius: 8px; padding: 10px 12px; }
        .kpi small { font-size: 10px; text-transform: uppercase; color: #686d76; display: block; }
        .kpi strong { font-size: 17px; display: block; margin-top: 4px; }
        h2 { font-size: 14px; margin: 18px 0 8px 0; border-bottom: 1px solid #e8e2e3; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 10px; }
        th, td { text-align: left; padding: 7px 10px; border-bottom: 1px solid #f3efef; }
        th { background: #faf8f8; font-weight: 700; color: #454952; }
        .no-print { gap: 12px; align-items: stretch; }
        .btn { display: inline-flex; align-items: center; justify-content: center; text-align: center; min-height: 40px; font-family: inherit; line-height: 1.3; }
        table { table-layout: fixed; }
        th:first-child { width: 52%; }
        th:not(:first-child), td:not(:first-child) { text-align: right; }
        @media screen and (max-width: 640px) {
            body { padding: 10px; }
            .sheet, .no-print { padding: 14px; }
            .no-print { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
            .btn { padding-inline: 8px; }
            .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
            th, td { padding: 7px 5px; }
            th:first-child { width: 44%; }
        }
        @page { size: A4; margin: 14mm; }
        @media print {
            h2 { break-after: avoid; }
            thead { display: table-header-group; }
            tr, .kpi { break-inside: avoid; }
            body { background: #fff; padding: 0; } .no-print { display: none !important; } .sheet { max-width: none; box-shadow: none; padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <a href="{{ route('bk.statistics', ['month' => $selectedMonth]) }}" class="btn btn-sec">Kembali ke Statistik</a>
        <button type="button" onclick="window.print()" class="btn">Cetak / Simpan PDF</button>
    </div>
    <div class="sheet">
        <h1>Laporan Statistik Agregat HiOwy — {{ $schoolName }}</h1>
        <p class="meta">{{ $academicYearLabel ?? \App\Support\AcademicYearService::label() }} &bull; Periode: {{ $selectedMonth ? ($stats['available_months'][$selectedMonth] ?? $selectedMonth) : 'Semua Bulan' }} &bull; Dicetak {{ now('Asia/Jakarta')->translatedFormat('d F Y') }}</p>
        <div class="notice">
            <strong>Kepatuhan Privasi:</strong> Dokumen ini tidak memuat isi kronologi maupun identitas siswa. Kelompok berjumlah 1–4 ditampilkan sebagai &ldquo;kurang dari 5&rdquo;.
        </div>
        <div class="kpis">
            <div class="kpi"><small>Total Laporan</small><strong>{{ $stats['total_display'] }}</strong></div>
            <div class="kpi"><small>Laporan Aktif</small><strong>{{ $stats['active_display'] }}</strong></div>
            <div class="kpi"><small>Tingkat Selesai</small><strong>{{ $stats['rate'] }}% ({{ $stats['completed_display'] }})</strong></div>
            <div class="kpi"><small>Rata-rata Waktu Dibaca</small><strong>{{ $stats['avg_read_label'] }}</strong></div>
        </div>
        @foreach([
            'Tren Bulanan' => $stats['months'],
            'Distribusi Jenis Kejadian' => $stats['by_category'],
            'Distribusi Peran Pelapor' => $stats['by_role'],
            'Distribusi Tempat Kejadian' => $stats['by_location'],
            'Distribusi Tingkat Urgensi' => $stats['by_urgency'],
            'Distribusi Status Penanganan' => $stats['by_status'],
        ] as $title => $rows)
        <h2>{{ $title }}</h2>
        <table>
            <thead><tr><th>Kelompok</th><th>Jumlah</th><th>Persentase</th></tr></thead>
            <tbody>
                @forelse($rows as $row)
                <tr><td>{{ $row['label'] }}</td><td>{{ $row['display'] }}</td><td>{{ $row['pct'] }}%</td></tr>
                @empty
                <tr><td colspan="3">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
        @endforeach
    </div>
</body>
</html>
