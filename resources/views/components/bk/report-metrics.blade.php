@props(['unread', 'urgent', 'overdue'])
<section class="report-metrics staff-metrics metric-featured grid grid-cols-1 gap-4 md:grid-cols-3" aria-label="Prioritas laporan">
    @foreach ([
        ['Belum dibaca', 'mark_email_unread', $unread, 'Laporan baru', 'Menunggu telaah awal konselor', ''],
        ['Perhatian utama', 'e911_emergency', $urgent, 'Darurat belum dibaca', 'Indikasi ancaman fisik atau bahaya', 'danger'],
        ['Tanpa update > 3 hari', 'history_toggle_off', $overdue, 'Perlu tindak lanjut', 'Penanganan belum diperbarui', 'overdue'],
    ] as [$title, $icon, $count, $label, $caption, $priority])
        <button type="button" class="report-metric" data-priority="{{ $priority }}" :aria-pressed="priorityFilter === '{{ $priority }}'">
            <div class="mobile-reference ref-only hidden">
            @if($loop->first)
            <div class="hero-kpi">
        <div>
          <div style="font-size:10px;font-weight:800;color:#DBEAFE;">BELUM DIBACA</div>
          <div class="row-gap" style="margin:3px 0;"><strong style="font-size:27px;line-height:1;">{{ $count }}</strong><span class="pill" style="background:rgba(255,255,255,0.18);color:#FFF;">Laporan Baru</span></div>
          <div style="font-size:10.5px;color:#E0E7FF;">Menunggu telaah awal konselor</div>
        </div>
        <div style="width:42px;height:42px;border-radius:12px;background:rgba(255,255,255,0.18);display:flex;align-items:center;justify-content:center;font-size:20px;">&#9993;</div>
      </div>
            @else
            <div class="kpi-box {{ $priority === 'danger' ? 'rose' : '' }}">
                    <span class="kpi-lbl">{{ $priority === 'danger' ? 'Danger Flag' : '> 3 hari' }}</span>
                    <div class="row-gap"><strong class="kpi-val">{{ $count }}</strong><span class="priority-caption">{{ $priority === 'danger' ? 'Darurat' : 'Tindak Lanjut' }}</span></div>
                </div>
            @endif
            </div>
            <span class="metric-title">{{ $title }} <span class="material-symbols-outlined metric-icon" aria-hidden="true">{{ $icon }}</span></span>
            <span class="metric-value">{{ $count }} <small>{{ $label }}</small></span>
            <span class="metric-caption">{{ $caption }}</span>
        </button>
    @endforeach
</section>
