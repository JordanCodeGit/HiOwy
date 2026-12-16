@props(['title', 'page', 'mode' => '', 'portal' => 'bk', 'reportCount' => null, 'notifications' => []])

<!DOCTYPE html>
<html lang="id" class="bg-background">
<head>
    <meta charset="utf-8">
    <x-theme-preference />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — HiOwy!</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon-owy.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bk-shell min-h-screen bg-background text-on-surface antialiased font-body-md" data-staff-portal="{{ $portal }}" data-staff-page="{{ $page }}" data-staff-login="{{ route('login') }}" x-data="bkShell" @keydown.escape.window="closeOverlays()">
    <a class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:bg-white focus:p-3" href="#bk-content">Lewati navigasi</a>
    @php
        $schoolName = \App\Models\SchoolSetting::get('school_name', 'SMP Telkom Purwokerto');
        $reportCount ??= $portal === 'bk'
            ? \App\Support\AcademicYearService::applyToReports(\App\Models\StudentReport::active()->production())
                ->where('status', 'belum_dibaca')->count()
            : 0;
    @endphp
    <x-bk.sidebar :school-name="$schoolName" :page="$page" :portal="$portal" :report-count="$reportCount" />
    <div class="min-w-0 lg:pl-64">
        <x-bk.header :school-name="$schoolName" :portal="$portal" :notifications="$notifications" :report-count="$reportCount">{{ $toolbar ?? '' }}</x-bk.header>
        <div id="bk-content" tabindex="-1" class="bk-content {{ $mode === 'dashboard' ? 'bk-dashboard-theme' : '' }}">
            @isset($toolbar)<div class="px-4 pt-4 lg:hidden">{{ $toolbar }}</div>@endisset
            {{ $slot }}
            @if($page !== 'report')
                <footer class="staff-web-footer hidden">© {{ now()->year }} {{ $schoolName }} • Portal {{ ['bk' => 'BK', 'kesiswaan' => 'Kesiswaan', 'walas' => 'Wali Kelas'][$portal] }} HiOwy!</footer>
            @endif
        </div>
    </div>
    <x-bk.mobile-nav :portal="$portal" :page="$page" />
    <x-auth.notice />

    <noscript><p class="fixed bottom-0 inset-x-0 z-50 bg-amber-100 p-3 text-center text-sm">Aktifkan JavaScript untuk menggunakan portal staf.</p></noscript>
</body>
</html>
