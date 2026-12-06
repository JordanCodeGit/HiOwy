@if($archived)
<div class="card">
        <div class="row-between"><strong style="font-size:14.5px;">#{{ $ticket }}</strong><span class="pill {{ str_contains(strtolower($reason ?? ''), 'iseng') ? 'amber' : 'emerald' }}">{{ $reason }}</span></div>
        <div style="font-size:13.5px;font-weight:800;">{{ $category }}</div>
        <div style="font-size:11.5px;color:var(--muted);font-weight:600;">Pelapor: {{ $roleLabel }}</div>
        <div class="grid-2">
          <div class="meta-tile"><div class="meta-k">TANGGAL MASUK</div><div class="meta-v">{{ $received }}</div></div>
          <div class="meta-tile"><div class="meta-k">DIARSIPKAN</div><div class="meta-v">{{ $archivedAt }}</div></div>
        </div>
        <a class="btn btn-navy btn-full" href="{{ $url }}">Buka Detail Arsip &rarr;</a>
@isset($restoreId)<button class="btn btn-blue btn-sm" @click="unarchiveSingle({{ $restoreId }})">Pulihkan</button>@endisset
      </div>
@else
<div class="card" style="gap:7px;">
          <button type="button" class="sr-only focus:not-sr-only" data-select-report>Pilih laporan {{ $ticket }}</button>
          <div class="row-between record-heading"><div class="row-gap"><strong style="font-size:13.5px;">#{{ $ticket }}</strong><span class="pill soft">{{ $reporterLabel ?? $roleLabel }}</span></div><span class="pill {{ $urgency === 'Darurat' ? 'rose' : ($urgency === 'Sedang' ? 'amber' : 'emerald') }}">{{ $urgency }}</span></div>
          <div style="font-size:13.5px;font-weight:800;">{{ $category }}</div>
          <div style="font-size:11.5px;color:var(--muted);">{{ $snippet }}</div>
          <div class="row-between" style="padding-top:4px;">
              <span style="font-size:10.5px;font-weight:700;color:var(--muted);">@isset($reporterLabel){{ $roleLabel }} • @endisset{{ $received }}</span>
              <a class="btn btn-navy btn-sm" href="{{ $url }}" aria-label="Buka laporan {{ $ticket }}">Buka &rarr;</a>
          </div>
        </div>
@endif
