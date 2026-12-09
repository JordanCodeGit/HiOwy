<x-layouts.bk title="Log Akses Kesiswaan" page="access-log" portal="kesiswaan" :report-count="$summary['unread']">
    <main x-data="{ query: '', user: '' }" class="staff-workspace w-full p-4 lg:p-8 space-y-6">
        <header><h1 class="text-3xl font-bold tracking-tight">Log Akses &amp; Aktivitas <span class="staff-heading-tag hidden">Append-Only</span></h1><p class="mt-2 text-sm text-on-surface-variant">Catatan aktivitas sekolah Anda. Laporan di luar akses ditampilkan sebagai “Laporan lain”.</p></header>
        <div class="staff-metrics metric-compact grid gap-4 sm:grid-cols-3">
            <x-bk.stat-card icon="receipt_long" label="Aktivitas Tercatat" mobile-label="Entri" :value="$logs->count()" />
            <x-bk.stat-card icon="group" label="Pengguna &amp; Sistem" mobile-label="Pengguna" :value="$logs->pluck('user')->unique()->count()" />
            <x-bk.stat-card icon="visibility" label="Laporan Terlihat" mobile-label="Laporan" :value="$logs->pluck('ticket')->reject(fn ($ticket) => in_array($ticket, ['-', 'Laporan lain'], true))->unique()->count()" />
        </div>
        <section class="staff-record-feed rounded-xl border border-slate-200 bg-white shadow-xs overflow-hidden">
            <div class="p-5 flex flex-wrap gap-3 border-b border-slate-100"><label class="flex-1 min-w-56"><span class="sr-only">Cari aktivitas</span><input type="search" x-model="query" placeholder="Cari pengguna, aktivitas, atau laporan..." class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm"></label><label><span class="sr-only">Pengguna</span><select data-wide-picker x-model="user" class="rounded-xl border-slate-200 text-sm"><option value="">Semua Pengguna</option>@foreach($logs->pluck('user')->unique() as $user)<option>{{ $user }}</option>@endforeach</select></label></div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="bg-slate-50 text-xs text-slate-500 uppercase"><tr>@foreach(['Waktu & Tanggal', 'Pengguna & Peran', 'Aksi Sistem', 'Laporan Terkait', 'Alamat IP & Perangkat'] as $heading)<th class="px-6 py-4 whitespace-nowrap">{{ $heading }}</th>@endforeach</tr></thead><tbody class="divide-y divide-slate-100">@foreach($logs as $log)<tr data-user="{{ $log['user'] }}" x-show="(!user || $el.dataset.user === user) && $el.textContent.toLocaleLowerCase('id').includes(query.toLocaleLowerCase('id').trim())" class="hover:bg-slate-50 transition-colors"><td class="px-6 py-5 whitespace-nowrap text-xs font-mono">{{ $log['time'] }}</td><td class="px-6 py-5 font-semibold">{{ $log['user'] }}</td><td class="px-6 py-5"><span class="inline-block max-w-full rounded-xl bg-blue-50 px-3 py-1 text-xs leading-snug wrap-anywhere text-secondary">{{ $log['action'] }}</span></td><td class="px-6 py-5 font-mono text-xs whitespace-nowrap">{{ $log['ticket'] }}</td><td class="px-6 py-5 text-xs text-slate-500">{{ $log['device'] }}</td>
<td class="mobile-reference ref-cell hidden">
@include('components.bk.mobile-access-card', [
    'time' => $log['time'],
    'action' => $log['action'],
    'user' => $log['user'],
    'ticket' => $log['ticket'],
    'device' => $log['device'],
])
</td>
</tr>@endforeach</tbody></table></div>
            <p class="border-t border-slate-100 px-6 py-4 text-xs text-slate-500">{{ $logs->count() }} aktivitas tercatat · Hanya baca (append-only)</p>
        </section>
    </main>
</x-layouts.bk>
