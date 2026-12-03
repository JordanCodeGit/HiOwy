<section class="bk-hover-card case-forward bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col gap-4">
<div class="flex items-center justify-between pb-3 border-b border-slate-100">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[19px] text-blue-600">forward_to_inbox</span>
<h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Teruskan ke Wali Kelas</h2>
</div>
@if($report->forwards->isNotEmpty())
<span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">Terkirim ke Walas</span>
@else
<span class="text-[11px] font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded">Belum Diteruskan</span>
@endif
</div>
@foreach($report->forwards as $fwd)
<div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex flex-col gap-1.5">
<div class="flex items-center justify-between text-[11px]">
<span class="font-semibold text-blue-700">{{ $fwd->toUser?->name ?: 'Wali Kelas' }} @if($fwd->toUser?->homeroom_class)(Kelas {{ $fwd->toUser->homeroom_class }})@endif</span>
<span class="text-slate-400">{{ $fwd->forwarded_at ? \Carbon\Carbon::parse($fwd->forwarded_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y') : '-' }}</span>
</div>
<p class="text-xs italic text-slate-700">{{ $fwd->summary }}</p>
<div class="flex items-center gap-1 text-[11px] text-emerald-600">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
<span>{{ $fwd->read_at ? 'Sudah dibaca Wali Kelas' : 'Menunggu konfirmasi baca Wali Kelas' }}</span>
</div>
</div>
@endforeach
<button class="w-full py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors flex items-center justify-center gap-1.5 cursor-pointer" id="{{ ($mobileHistory ?? false) ? 'mobileQuickRelayBtn' : 'quickRelayBtn' }}" type="button" @click="openForward()">
<span class="material-symbols-outlined text-[16px] text-blue-600">add_circle</span>
<span>{{ $report->forwards->isNotEmpty() ? 'Kirim Ringkasan Tambahan' : 'Kirim Ringkasan ke Wali Kelas' }}</span>
</button>
</section>
<section class="bk-hover-card case-history bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col gap-4">
<div class="flex items-center justify-between pb-3 border-b border-slate-100">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[19px] text-blue-600">history</span>
<h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Riwayat Singkat Aktivitas</h2>
</div>
<span class="text-xs text-slate-400">Audit Trail</span>
</div>
<div class="flex flex-col gap-3 pl-4 relative before:absolute before:left-1 before:top-1.5 before:bottom-1.5 before:w-0.5 before:bg-slate-200">
@if($report->forwards->isNotEmpty())
@php($latestForward = $report->forwards->last())
<div class="relative flex flex-col gap-0.5">
<div class="absolute -left-[19px] top-1 w-2 h-2 rounded-full bg-blue-600 ring-2 ring-white"></div>
<div class="flex items-center justify-between text-xs">
<span class="font-bold text-slate-800">Ringkasan Terkirim</span>
<span class="text-[11px] text-slate-400">{{ $latestForward?->forwarded_at ? \Carbon\Carbon::parse($latestForward->forwarded_at)->timezone('Asia/Jakarta')->translatedFormat('d M Y') : '-' }}</span>
</div>
<span class="text-[11px] text-slate-500">Ringkasan aman dikirim ke {{ $latestForward?->toUser?->name ?: 'Wali Kelas' }}</span>
</div>
@endif
@if($report->messages->where('sender', 'bk')->isNotEmpty())
@php($latestBkMsg = $report->messages->where('sender', 'bk')->last())
<div class="relative flex flex-col gap-0.5">
<div class="absolute -left-[19px] top-1 w-2 h-2 rounded-full bg-blue-600 ring-2 ring-white"></div>
<div class="flex items-center justify-between text-xs">
<span class="font-bold text-slate-800">Balasan Konselor</span>
<span class="text-[11px] text-slate-400">{{ $latestBkMsg?->sent_date ? \Carbon\Carbon::parse($latestBkMsg->sent_date)->translatedFormat('d M Y') : '-' }}</span>
</div>
<span class="text-[11px] text-slate-500">{{ $latestBkMsg?->user?->name ?: ($report->assigned_counselor ?: 'Konselor BK') }} mengirimkan respons resmi</span>
</div>
@endif
<div class="relative flex flex-col gap-0.5">
<div class="absolute -left-[19px] top-1 w-2 h-2 rounded-full bg-blue-600 ring-2 ring-white"></div>
<div class="flex items-center justify-between text-xs">
<span class="font-bold text-slate-800">Laporan Ditelaah</span>
<span class="text-[11px] text-slate-400">{{ $report->status_updated_date ? $report->status_updated_date->translatedFormat('d M Y') : '-' }}</span>
</div>
<span class="text-[11px] text-slate-500">Konselor membuka laporan</span>
</div>
<div class="relative flex flex-col gap-0.5">
<div class="absolute -left-[19px] top-1 w-2 h-2 rounded-full bg-slate-400 ring-2 ring-white"></div>
<div class="flex items-center justify-between text-xs">
<span class="font-bold text-slate-800">Laporan Diterima</span>
<span class="text-[11px] text-slate-400">{{ $report->formatted_time }}</span>
</div>
<span class="text-[11px] text-slate-500">Laporan #{{ $report->case_label }} masuk ke sistem</span>
</div>
</div>
</section>
