@php
    $archived = $isBk ? $report->is_archived : $report['archived'];
    $status = $isBk ? $caseStatusNormalized : $report['status'];
    $step = $archived ? 4 : match($status) { 'selesai', 'iseng' => 4, 'ditindaklanjuti' => 3, 'dibaca' => 2, default => 1 };
    $steps = [1 => 'Laporan Masuk', 2 => 'Dibaca & Aktif', 3 => 'Tindak Lanjut', 4 => 'Selesai / Arsip'];
    $statusLabel = $archived ? 'Diarsipkan' : ($isBk ? $caseStatusLabels[$status] : $statuses[$status]);
    $ticket = $isBk ? $report->case_label : $report['ticket'];
    $category = $isBk ? $report->category : $report['type_label'];
    $location = $isBk ? $report->location : $report['location'];
    $incidentTime = $isBk ? $report->incident_time : ($report['incident_time'] ?? '-');
    $role = $isBk ? $report->reporter_role : $report['role'];
    $story = $isBk ? $report->story : $report['story'];
    $date = $isBk ? $report->formatted_incident_date : ($report['incident_date'] ?? 'Tidak ingat pasti');
    $parties = $isBk ? $report->involved_parties : ($report['parties'] ?? null);
    $progressTime = $isBk && $step === 2 && $report->bk_read_at ? $report->bk_read_at->timezone('Asia/Jakarta')->translatedFormat('d M Y • H:i').' WIB' : 'Diterima '.($isBk ? $report->formatted_time : $report['received']);
    $urgencyLabel = $isBk ? $urgencyLabel : match(strtolower($report['urgency'] ?? '')) { 'urgent','darurat' => 'Darurat', 'tinggi','medium','sedang','penting' => 'Sedang', default => 'Rendah' };
    $urgencyColor = ['Darurat' => 'rose', 'Sedang' => 'amber', 'Rendah' => 'emerald'][$urgencyLabel];
    $backUrl = route(($isBk ? 'bk.' : 'kesiswaan.').($archived ? 'archive' : 'dashboard'));
    $archiveAction = $isBk ? ($archived ? 'unarchiveCase()' : "openModal('staff-archive')") : ($archived ? "openModal('unarchive-report')" : "openModal('archive-report')");
@endphp
<div id="mobile-case" class="hidden" x-data="{ anonymousPreview: false }">
<header class="web-topbar">
      <div class="wt-left">
        <a class="icon-btn" href="{{ $backUrl }}" aria-label="Kembali">&#8592;</a>
        <div>
          <div style="font-size:15.5px;font-weight:800;line-height:1.15;">#{{ $ticket }}</div>
          <div style="font-size:10px;font-weight:700;color:var(--blue);">Detail Kasus • {{ $statusLabel }}</div>
        </div>
      </div>
      <span class="pill {{ $urgencyColor }}">{{ $urgencyLabel }}</span>
    </header>
<div class="ws">
      <div class="{{ $isBk ? 'grid-2' : 'field' }}">
        @if($isBk)<button class="btn btn-white" @click="openForward()">Laporkan ke Walas</button>@endif
        <button class="btn btn-navy" @click="{{ $archiveAction }}" @if($isBk) :disabled="loading" @endif>{{ $archived ? 'Keluarkan dari Arsip' : 'Arsipkan Kasus' }}</button>
      </div>
      <div class="card" style="gap:9px;">
        <div class="stepper-track">
          @foreach($steps as $number => $stepLabel)
            <div class="st-dot {{ $number < $step ? 'done' : ($number === $step ? 'active' : '') }}">{{ $number < $step ? '✓' : $number }}</div>
            @unless($loop->last)<div class="st-line {{ $number < $step ? 'done' : ($number === $step ? 'active' : '') }}"></div>@endunless
          @endforeach
        </div>
        <div class="row-between">
          <div><strong style="font-size:12.5px;">STEP {{ $step }} • {{ $steps[$step] }}</strong><div style="font-size:10.5px;font-weight:700;color:var(--blue);">{{ $progressTime }}</div></div>
          <span class="pill blue">{{ $statusLabel }}</span>
        </div>
      </div>
      <div class="card">
        <div class="row-between"><strong style="font-size:14px;">Informasi Insiden</strong><span class="pill blue">&#128274; {{ $isBk ? 'Terkunci BK' : 'Akses Kesiswaan' }}</span></div>
        <div class="grid-2">
          <div class="meta-tile"><div class="meta-k">JENIS KEJADIAN</div><div class="meta-v">{{ $category }}</div></div>
          <div class="meta-tile"><div class="meta-k">LOKASI</div><div class="meta-v">{{ $location }}</div></div>
          <div class="meta-tile"><div class="meta-k">WAKTU KEJADIAN</div><div class="meta-v">{{ $incidentTime }}</div></div>
          <div class="meta-tile"><div class="meta-k">PERAN PELAPOR</div><div class="meta-v">{{ $role }}</div></div>
        </div>
        @if($isBk)
        <div @unless($report->is_anonymous) x-show="anonymousPreview" x-cloak @endunless class="soft-item" style="flex-direction:row;align-items:flex-start;gap:10px;">
          <div style="width:36px;height:36px;border-radius:10px;background:var(--ui-border);display:flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">&#128584;</div>
          <div><strong style="font-size:12.5px;">Pelapor Memilih Anonim</strong><div style="font-size:11px;color:var(--muted);margin-top:2px;line-height:1.45;">Identitas dirahasiakan oleh sistem. Gunakan Komunikasi Asinkron Aman di bawah ini.</div></div>
        </div>
        @unless($report->is_anonymous)
        <div x-show="!anonymousPreview" class="soft-item" style="gap:9px;">
          <div class="row-gap">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--blue-soft);color:var(--blue);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12.5px;">{{ collect(explode(' ', trim($report->reporter_name ?: 'Siswa')))->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('') }}</div>
            <div><div class="row-gap"><strong style="font-size:13px;">{{ $report->reporter_name ?: 'Siswa' }}</strong>@if($report->wants_contact)<span class="pill emerald">Dihubungi BK</span>@endif</div><div style="font-size:11px;color:var(--muted);font-weight:600;">Kelas {{ $report->reporter_class ?: '-' }} • {{ $report->reporter_contact ?: 'Tanpa kontak' }}</div></div>
          </div>
          @if($report->reporter_contact)
          @php($phone = preg_replace('/[^0-9]/', '', $report->reporter_contact))
          <a class="btn btn-wa btn-full" href="https://wa.me/{{ str_starts_with($phone, '0') ? '62'.substr($phone, 1) : $phone }}" target="_blank" rel="noopener noreferrer">Hubungi WA Siswa</a>
          @endif
        </div>
        @endunless
        @endif
        <div class="soft-item"><div class="meta-k">DESKRIPSI PERISTIWA</div><div style="font-size:12px;line-height:1.5;">{{ $story }}</div></div>
        @if($isBk && ! $report->is_anonymous)
        <div class="row-between"><span style="font-size:11px;color:var(--muted);font-weight:700;">Bandingkan Varian:</span><button class="btn btn-blue btn-sm" @click="anonymousPreview = !anonymousPreview" :aria-pressed="anonymousPreview" x-text="anonymousPreview ? 'Lihat Versi Teridentifikasi' : 'Lihat Versi Anonim'">Lihat Versi Anonim</button></div>
        @endif
        <details><summary class="meta-k">Detail waktu dan saksi</summary><div class="meta-v">{{ $date }} • {{ $parties ?: 'Tidak ada saksi tercatat' }}</div></details>
      </div>
      <div class="card">
        @if($isBk)
        <strong style="font-size:14px;">Status &amp; Penugasan</strong>
        <div class="field"><label for="mobile-status">Status Kasus</label><select id="mobile-status" x-model="caseStatus" class="select">
<option value="belum_dibaca">Belum Dibaca</option>
<option value="dibaca">Dibaca (Aktif)</option>
<option value="ditindaklanjuti">Ditindaklanjuti Tim BK</option>
<option value="selesai">Selesai / Teratasi</option>
</select></div>
        <div class="field"><label for="mobile-category">Koreksi Jenis Kejadian</label><div class="row-gap"><select id="mobile-category" x-model="categoryChoice" class="select" style="flex:1">
@foreach($categories as $cat)
<option value="{{ $cat->label }}">{{ $cat->label }}</option>
@endforeach
@if($report->category && ! $categories->pluck('label')->contains($report->category))
<option value="{{ $report->category }}">{{ $report->category }}</option>
@endif
</select><button class="btn btn-blue" @click="updateCategory()" :disabled="loading">Koreksi</button></div></div>
        <div class="grid-3">@foreach(['Rendah','Sedang','Darurat'] as $level)
          <button class="btn btn-sm" :class="urgency === '{{ $level }}' ? '{{ ['Darurat'=>'btn-rose','Sedang'=>'btn-blue','Rendah'=>'btn-wa'][$level] }}' : 'btn-soft'" :aria-pressed="urgency === '{{ $level }}'" @click="urgency = '{{ $level }}'">{{ $level }}</button>
        @endforeach</div>
        <details class="field"><summary>Penanggung jawab kasus</summary><select class="select" aria-label="Penanggung jawab kasus" x-model="caseHandler">
<option value="">Belum Ditugaskan</option>
@foreach($counselors as $counselor)
<option value="{{ $counselor }}">{{ $counselor }}</option>
@endforeach
</select><button class="btn btn-blue btn-sm" @click="caseHandler = @js(Auth::user()->name); updateCase()" :disabled="loading">Tugaskan ke Saya</button></details>
        <button class="btn btn-navy btn-full" @click="updateCase()" :disabled="loading">Perbarui Kasus</button>
      </div>
      <div class="card">
        <div class="row-between"><strong style="font-size:14px;">Komunikasi Asinkron</strong><span class="pill emerald">{{ $report->is_anonymous ? 'Token Terenkripsi' : 'Terenkripsi' }}</span></div>
        <div class="msg student"><div class="msg-head">Pelapor • {{ $report->formatted_time }}</div><div>{{ Str::limit($story,260) }}</div></div>
        @foreach($report->messages as $msg)
        <div class="msg {{ $msg->sender === 'bk' ? 'bk' : 'student' }}">
          <div class="msg-head">{{ $msg->sender === 'bk' ? ($msg->user?->name ?: 'Konselor BK') : 'Pelapor' }} • {{ $msg->bk_sent_time ?: $msg->sent_date }}</div>
          <div>{{ $msg->body }}</div><div class="msg-foot">{{ $msg->read_at ? 'Dibaca '.($msg->sender === 'bk' ? 'pelapor ' : 'BK ').$msg->read_at->timezone('Asia/Jakarta')->format('H:i').' WIB ✓✓' : 'Terkirim' }}</div>
        </div>
        @endforeach
        <div class="row-gap">
          <input class="input" x-model="counselorReply" maxlength="2000" aria-label="Balasan untuk siswa" placeholder="Tulis balasan untuk siswa..." @keydown.enter.prevent="sendReply()" />
          <button class="btn btn-navy" @click="sendReply()" :disabled="loading">Kirim</button>
        </div>
      </div>
      <div class="card">
        <div class="row-between"><strong style="font-size:14px;">Catatan Rahasia BK</strong><span class="pill rose">&#128274; Hanya BK</span></div>
        @if($report->internal_notes)<div class="soft-item" style="white-space:pre-line">{{ $report->internal_notes }}</div>@endif
        <textarea class="textarea" x-model="internalNote" maxlength="2000" aria-label="Catatan rahasia BK" placeholder="Tambah catatan internal..."></textarea>
        <button class="btn btn-navy btn-full" @click="saveInternalNote()" :disabled="loading">Simpan Catatan Internal</button>
      @else
        <strong>Status &amp; Penanganan</strong>
        <form class="field" method="POST" action="{{ route('kesiswaan.reports.status', $report['id']) }}">@csrf
          <label for="mobile-ks-status">Status Kasus</label><select id="mobile-ks-status" class="select" name="status">
          @foreach($statuses as $value => $label)
              @if($value !== 'iseng' || $report['status'] === 'iseng')<option value="{{ $value }}" @selected($report['status'] === $value)>{{ $label }}</option>@endif
          @endforeach</select><button class="btn btn-navy">Simpan Status</button>
        </form>
        <button class="btn btn-rose" @click="openModal('mark-iseng')">Tandai Laporan Iseng</button>
      </div><div class="card">
        <strong>Catatan Tindak Lanjut Kesiswaan</strong>
        @if($report['kesiswaan_notes'])<div class="soft-item">{{ $report['kesiswaan_notes'] }}</div>@endif
        <form class="field" method="POST" action="{{ route('kesiswaan.reports.note', $report['id']) }}">@csrf
          <textarea class="textarea" name="note" maxlength="2000" required aria-label="Catatan Kesiswaan"></textarea><button class="btn btn-navy">Simpan Catatan Kesiswaan</button>
        </form>
        @endif
      </div>
    <details class="card"><summary>Riwayat dan informasi tambahan</summary>
        @include($isBk ? 'bk.report-history' : 'kesiswaan.report-history', ['mobileHistory' => true])
    </details>
    </div>
<footer class="web-footer">© {{ now()->year }} {{ auth()->user()?->school_name ?: 'SMP Telkom Purwokerto' }} • Portal {{ $isBk ? 'BK' : 'Kesiswaan' }} HiOwy!</footer>
</div>
