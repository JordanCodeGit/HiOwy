@props(['icon', 'label', 'value', 'mobileLabel' => null])
<div class="staff-stat-card">
    <div class="mobile-reference ref-only hidden"><div class="kpi-box" style="padding:10px"><span class="kpi-lbl">{{ $mobileLabel ?? $label }}</span><strong style="font-size:15px">{{ $value }}</strong>@if($slot->isNotEmpty())<span class="kpi-sub">{{ $slot }}</span>@endif</div></div>
    <span class="material-symbols-outlined stat-icon" aria-hidden="true">{{ $icon }}</span>
    <div>
        <p class="text-xs font-semibold text-slate-500">{{ $label }}</p>
        <p class="mt-1 text-2xl font-extrabold tracking-tight">{{ $value }}</p>
        @if ($slot->isNotEmpty())<p class="mt-1 text-xs text-slate-500">{{ $slot }}</p>@endif
    </div>
</div>
