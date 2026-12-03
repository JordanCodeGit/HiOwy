@php
    $dominantCategory = collect($stats['by_category'])->sortByDesc('pct')->first();
    $statusRows = [];
    foreach (['belum_dibaca'=>'Belum Dibaca','dibaca'=>'Dibaca','ditindaklanjuti'=>'Sedang Ditindaklanjuti','selesai'=>'Selesai','iseng'=>'Iseng'] as $key => $label) {
        $statusRows[] = ['label' => $label] + ($stats['by_status'][$key] ?? ['display' => '0', 'pct' => 0]);
    }
@endphp
<div class="mobile-reference ref-only hidden">
<div class="ws">
<div class="grid-2"><div class="kpi-box" style="background:linear-gradient(135deg,#2563EB,#4338CA);color:#FFF;border:0;"><span class="kpi-lbl" style="color:#DBEAFE;">TOTAL LAPORAN</span><strong class="kpi-val">{{ $stats['total_display'] }}</strong><span class="kpi-sub" style="color:#E0E7FF;">Akumulasi</span></div>
        <div class="kpi-box"><span class="kpi-lbl">PENYELESAIAN</span><strong class="kpi-val" style="color:var(--emerald-dark);">{{ $stats['rate'] }}%</strong><span class="kpi-sub">{{ $stats['completed_display'] }} Selesai</span></div>
        <div class="kpi-box"><span class="kpi-lbl">ANTREAN AKTIF</span><strong class="kpi-val" style="color:var(--rose-dark);">{{ $stats['active_display'] }}</strong><span class="kpi-sub">{{ $stats['unread_display'] }} Belum Dibaca</span></div>
        <div class="kpi-box"><span class="kpi-lbl">DOMINAN</span><strong class="kpi-val" style="color:var(--blue-dark);">{{ $dominantCategory['pct'] ?? 0 }}%</strong><span class="kpi-sub">{{ $dominantCategory['label'] ?? 'Belum ada data' }}</span></div>
      </div>

@foreach([['Distribusi Jenis Kejadian','Proporsi laporan berdasarkan kategori kejadian',$stats['by_category']],['Distribusi Status Tindak Lanjut','Progres penanganan perkara',$statusRows]] as [$title,$subtitle,$rows])
<div class="card">
      <div class="row-between"><strong style="font-size:14px;">{{ $title }}</strong><span class="pill soft">Total {{ $stats['total_display'] }} Kasus</span></div>
      <div style="font-size:11px;color:var(--muted);margin-top:-4px;">{{ $subtitle }}</div>
      @forelse($rows as $row)<div style="display:flex;flex-direction:column;gap:4px;">
        <div class="row-between" style="font-size:11.5px;"><strong>{{ $row['label'] }}</strong><strong style="color:{{ ['var(--blue)','var(--emerald)','var(--amber)','var(--rose)'][$loop->index % 4] }};">{{ $row['display'] }} ({{ $row['pct'] }}%)</strong></div>
        <div class="bar-track"><div class="bar-fill" style="width:{{ $row['pct'] }}%;background:{{ ['var(--blue)','var(--emerald)','var(--amber)','var(--rose)'][$loop->index % 4] }};"></div></div>
      </div>@empty<p>Belum ada data.</p>@endforelse
    </div>
@endforeach
</div>
</div>