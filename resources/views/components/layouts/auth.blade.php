@props(['title', 'headline' => 'Ruang Aman & Terlindung', 'description' => '', 'pose' => 1, 'twoFactor' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — HiOwy</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon-owy.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-screen antialiased" x-data="authPage">
    <div class="auth-page-content">
        <main class="auth-frame">
            @isset($mobileNavigation)<nav class="recovery-nav hidden">{{ $mobileNavigation }}</nav>@endisset
            <div class="mobile-reference ref-auth-only hidden"><div style="display:flex;justify-content:center;padding:6px 0 2px 0;">
    <span class="pill blue" style="padding:6px 13px;border-radius:20px;font-size:11px;gap:6px;">
      <svg width="12" height="13" viewBox="0 0 15 16.5" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M 7.5 0.5 L 14 3.2 L 14 8.2 C 14 12.2 10.9 14.8 7.5 16 C 4.1 14.8 1 12.2 1 8.2 L 1 3.2 Z"/></svg>
      Akses Khusus Staf Sekolah
    </span>
  </div></div>
            <aside class="auth-hero">
                <div>
                    <span class="auth-trust"><span class="material-symbols-outlined" aria-hidden="true">gpp_good</span> Akses Khusus Staf Sekolah</span>
                    <h2>{{ $headline }}</h2>
                    @if ($description)<p>{{ $description }}</p>@endif
                </div>
                <div class="auth-companion">
                    <x-auth.mascot :pose="$pose" />
                    @if ($twoFactor)
                        <ol class="auth-steps">
                            <li><span>1</span> Buka aplikasi autentikator</li>
                            <li><span>2</span> Pindai QR dan verifikasi kode</li>
                        </ol>
                    @else
                        <span class="auth-companion-label">Sahabat Pendamping</span>
                    @endif
                </div>
            </aside>
            <section class="auth-panel">
                <div class="mobile-reference ref-auth-only hidden"><div style="display:flex;flex-direction:column;align-items:center;text-align:center;gap:7px;padding:4px 0 4px 0;">
    <div style="width:104px;height:104px;border-radius:50%;background:var(--blue-soft);border:1px solid var(--blue-border);display:flex;align-items:center;justify-content:center;overflow:hidden;">
      <img src="{{ asset('maskot_owy/maskot_'.$pose.'.png') }}" alt="Maskot Owy" style="width:86px;height:94px;object-fit:contain;" />
    </div>
    <div style="display:inline-flex;align-items:center;gap:5px;padding:4px 11px;background:var(--soft);border:1px solid var(--border);border-radius:10px;">
      <strong style="font-size:12.5px;font-weight:800;color:var(--ink);">HiOwy!</strong>
      <strong style="font-size:12px;font-weight:800;color:var(--blue);">Portal BK</strong>
    </div>
</div></div>
                <div class="auth-brand"><span class="material-symbols-outlined" aria-hidden="true">verified_user</span>HiOwy!</div>
                {{ $slot }}
            </section>
        </main>
    </div>
    <x-auth.notice />
</body>
</html>
