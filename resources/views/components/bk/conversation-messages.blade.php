@if($mobile)
        @foreach($report->messages as $msg)
        <div class="msg {{ $msg->sender === 'bk' ? 'bk' : 'student' }}">
          <div class="msg-head">{{ $msg->sender === 'bk' ? ($msg->user?->name ?: 'Konselor BK') : 'Pelapor' }} • {{ $msg->sent_date?->translatedFormat('d M Y') }} @if($msg->bk_sent_time) · {{ $msg->bk_sent_time }} @endif</div>
          <div>{{ $msg->body }}</div><div class="msg-foot">{{ $msg->read_at ? 'Dibaca '.($msg->sender === 'bk' ? 'pelapor ' : 'BK ').$msg->read_at->timezone('Asia/Jakarta')->format('H:i').' WIB ✓✓' : 'Terkirim' }}</div>
        </div>
        @endforeach
@else
@foreach($report->messages as $msg)
@if($msg->sender === 'bk')
<div class="flex flex-col items-end gap-1 self-end max-w-[85%]">
<div class="flex items-center gap-2 text-[11px]">
<span class="text-slate-400">{{ $msg->sent_date ? \Carbon\Carbon::parse($msg->sent_date)->translatedFormat('d M Y') : '-' }}</span>
<span class="font-bold text-blue-700">{{ $msg->user?->name ?: ($report->assigned_counselor ?: 'Konselor BK') }}</span>
</div>
<div class="p-3 rounded-2xl rounded-tr-sm bg-blue-600 text-xs text-white leading-relaxed">
<p>{{ $msg->body }}</p>
<div class="mt-1 flex items-center justify-end gap-1 text-[10px] text-blue-100">
@if($msg->bk_sent_time)
<span>{{ $msg->bk_sent_time }}</span>
@endif
<span class="material-symbols-outlined text-[14px] {{ $msg->read_at ? 'text-sky-200' : 'text-blue-200/70' }}" title="{{ $msg->read_at ? 'Sudah dibaca pelapor' : 'Terkirim, belum dibuka pelapor' }}">
{{ $msg->read_at ? 'done_all' : 'done' }}
</span>
</div>
</div>
</div>
@else
<div class="flex flex-col items-start gap-1 max-w-[85%]">
<div class="flex items-center gap-2 text-[11px]">
<span class="font-bold text-slate-800">Pelapor</span>
<span class="text-slate-400">{{ $msg->sent_date ? \Carbon\Carbon::parse($msg->sent_date)->translatedFormat('d M Y') : '-' }}</span>
</div>
<div class="p-3 rounded-2xl rounded-tl-sm bg-slate-100 text-xs text-slate-900 leading-relaxed">
<p>{{ $msg->body }}</p>
<div class="mt-1 flex items-center justify-end gap-1 text-[10px] text-slate-500">
@if($msg->bk_sent_time)<span>{{ $msg->bk_sent_time }}</span>@endif
<span>{{ $msg->read_at ? 'Dibaca BK ' . $msg->read_at->copy()->timezone('Asia/Jakarta')->format('H:i') . ' WIB' : 'Terkirim' }}</span>
<span class="material-symbols-outlined text-[14px] {{ $msg->read_at ? 'text-blue-600' : 'text-slate-400' }}">
{{ $msg->read_at ? 'done_all' : 'done' }}
</span>
</div>
</div>
</div>
@endif
@endforeach
@endif
