<div class="card" style="gap:6px;">
        <div class="row-between"><span style="font-size:10.5px;font-weight:700;color:var(--muted);">{{ $time }}</span><span class="pill soft">@if(!empty($url))<a href="{{ $url }}">{{ $ticket }}</a>@else{{ $ticket }}@endif</span></div>
        <div><span class="pill blue">{{ $action }}</span></div>
        <strong style="font-size:12px;">{{ $user }}</strong>
        @if(!empty($detail))<div>{{ $detail }}</div>@endif
        <div style="font-size:10.5px;color:var(--muted);">{{ $device }}</div>
      </div>