@props(['schoolName', 'portal' => 'bk', 'notifications' => [], 'reportCount' => 0])
@php
    $user = Auth::user();
    $profileName = $user?->name ?? 'Staf Sekolah';
    $userAvatar = $user?->avatar;
    $avatarExists = $userAvatar && file_exists(public_path($userAvatar));
    $profileImage = $avatarExists ? $userAvatar : ($portal === 'walas' ? 'images/walas/ratna.jpg' : 'images/bk/counselor.jpg');
    $walasStaff = $user && $user->normalizedRole() === 'walas'
        ? rescue(fn() => \Illuminate\Support\Facades\DB::table('staff_members')->where('email', strtolower($user->email))->first(), null, false)
        : null;
    $walasTitle = $walasStaff && !empty($walasStaff->class_name) ? 'Wali Kelas ' . $walasStaff->class_name : 'Wali Kelas';
    $selectedAcademicYear = \App\Support\AcademicYearService::selected();
    $currentAcademicYear = \App\Support\AcademicYearService::current();
    $academicYearLabel = \App\Support\AcademicYearService::label($selectedAcademicYear);
    $academicYearOptions = \App\Support\AcademicYearService::options();
    $currentSemesterLabel = \App\Support\AcademicYearService::semesterLabel();
    $notifCount = $portal === 'bk'
        ? rescue(fn() => \App\Support\AcademicYearService::applyToReports(\App\Models\StudentReport::active()->production()->where('status', 'belum_dibaca'))->count(), 0, false)
        : (int) $reportCount;

    $profileRole = $user ? match($user->normalizedRole()) {
        'kesiswaan' => 'Kesiswaan',
        'walas' => $walasTitle,
        'bk' => 'Guru BK / Konselor Inti',
        default => 'Staf Sekolah',
    } : 'Staf Sekolah';
@endphp
<header class="staff-topbar sticky top-0 z-20 min-h-16 py-2 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 lg:px-8 flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="staff-web-brand hidden">
    <button type="button" aria-label="Buka navigasi" aria-controls="bk-sidebar" :aria-expanded="sidebarOpen" @click="closeOverlays(); sidebarOpen = true; $nextTick(() => document.querySelector('#bk-sidebar button').focus())">
        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
    </button>
    <strong>HiOwy!</strong><span>{{ ['bk' => 'Portal BK', 'walas' => 'Wali Kelas', 'kesiswaan' => 'Kesiswaan'][$portal] }}</span>
</div>
@if($portal !== 'walas')
<div class="staff-mobile-school"><strong>{{ $schoolName }}</strong><span>{{ $profileRole }}</span></div>
@endif
@if($portal !== 'walas')
<div class="staff-quick-search relative hidden xl:block w-64">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
<input x-model="quickSearch" @keydown.enter.prevent="searchReports($el.dataset.url)" data-url="{{ route($portal.'.dashboard') }}" aria-label="Cari laporan" class="w-full pl-9 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:bg-white transition-all" placeholder="Pencarian cepat..." type="text">
</div>
@endif
<div class="relative hidden lg:block" x-data="{ academicYearOpen: false }" @keydown.escape.window="academicYearOpen = false" id="academicYearWrapper">
<button type="button" @click="academicYearOpen = !academicYearOpen; notificationsOpen = false; profileOpen = false" :aria-expanded="academicYearOpen" aria-haspopup="listbox" aria-controls="academicYearDropdown" id="academicYearBtn" class="staff-academic-year inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-100/90 hover:bg-blue-100/80 text-slate-700 text-xs font-semibold border border-slate-200 transition-colors cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-400/50">
<span class="material-symbols-outlined text-[16px]">school</span>
<span>{{ $academicYearLabel }}@if($portal === 'walas' && $selectedAcademicYear !== \App\Support\AcademicYearService::ALL)<span class="hidden sm:inline"> · {{ $currentSemesterLabel }}</span>@endif</span>
<span class="material-symbols-outlined text-[16px] transition-transform duration-150" :class="academicYearOpen ? 'rotate-180' : ''">expand_more</span>
</button>
<div id="academicYearDropdown" role="listbox" aria-label="Pilih Tahun Ajaran" x-cloak x-show="academicYearOpen" @click.outside="academicYearOpen = false" x-transition.opacity class="absolute left-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border border-slate-200/80 z-50 overflow-hidden origin-top-left">
<div class="px-4 py-3 border-b border-slate-100 bg-slate-50/70">
<p class="text-xs font-bold text-slate-900">Pilih Tahun Ajaran</p>
<p class="text-[11px] text-slate-500 mt-0.5">Menyaring data laporan, arsip &amp; statistik</p>
</div>
<div class="p-1.5 max-h-72 overflow-y-auto flex flex-col gap-0.5">
@foreach($academicYearOptions as $yearValue => $yearText)
@php
    $isSelectedYear = $selectedAcademicYear === $yearValue;
    $isCurrentYear = $yearValue === $currentAcademicYear;
@endphp
<form method="POST" action="{{ route('staff.academic-year') }}" class="m-0 p-0">
@csrf
<input type="hidden" name="academic_year" value="{{ $yearValue }}">
<button type="submit" role="option" aria-selected="{{ $isSelectedYear ? 'true' : 'false' }}" class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-xs font-semibold transition-colors cursor-pointer text-left {{ $isSelectedYear ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
<span class="flex items-center gap-2 min-w-0">
<span class="material-symbols-outlined text-[16px] shrink-0 {{ $isSelectedYear ? 'text-blue-600' : 'text-slate-400' }}">{{ $yearValue === \App\Support\AcademicYearService::ALL ? 'calendar_view_month' : 'calendar_today' }}</span>
<span class="truncate">{{ $yearText }}</span>
@if($isCurrentYear)
<span class="px-1.5 py-0.5 rounded-md bg-emerald-100 text-emerald-700 text-[10px] font-bold shrink-0">Aktif</span>
@endif
</span>
@if($isSelectedYear)
<span class="material-symbols-outlined text-[17px] text-blue-600 shrink-0">check_circle</span>
@endif
</button>
</form>
@endforeach
</div>
</div>
</div>
</div>
<div class="flex items-center gap-2 sm:gap-4">
@if ($slot->isNotEmpty())<div class="hidden lg:block">{{ $slot }}</div>@endif
<x-theme-toggle />

@if($portal === 'bk')
<div class="relative" id="notificationWrapper">
<button @click="notificationsOpen = !notificationsOpen; profileOpen = false" :aria-expanded="notificationsOpen" aria-controls="notificationDropdown" aria-label="Notifikasi" class="relative w-9 h-9 rounded-lg flex items-center justify-center text-slate-700 bg-slate-100 hover:bg-slate-200/70 transition-colors cursor-pointer" id="notifBellBtn" type="button">
<span class="material-symbols-outlined text-[20px]">notifications</span>
@if($notifCount > 0)
<span  class="absolute top-2 right-2 w-2 h-2 rounded-full bg-rose-500 ring-2 ring-white animate-pulse" x-show="!notificationsRead">
</span>
@endif
</button>
<div @click.outside="notificationsOpen = false" x-cloak x-show="notificationsOpen" x-transition.opacity class="absolute right-0 mt-2.5 w-[380px] bg-white rounded-2xl shadow-2xl border border-slate-200/80 z-50 overflow-hidden transition-all duration-200 origin-top-right " id="notificationDropdown">
<div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
<div class="flex items-center gap-2">
<h3 class="text-sm font-bold text-slate-900">Notifikasi</h3>
<span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 border border-rose-200" x-text="notificationsRead ? '0 Baru' : '{{ $notifCount }} Baru'">{{ $notifCount }} Baru</span>
</div>
<button @click="markNotificationsRead()" class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-colors" id="markAllReadBtn" type="button">
<span x-text="notificationsRead ? 'Semua Dibaca' : 'Tandai Semua Dibaca'">
</span>
</button>
</div>
<div class="px-4 pt-3 pb-2 flex items-center gap-1.5 border-b border-slate-100 bg-white">
<button  class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-100 text-slate-900" type="button" @click="notificationFilter = 'all'" :aria-pressed="notificationFilter === 'all'">Semua</button>
<button   class="px-2.5 py-1 rounded-md text-[11px] font-semibold text-rose-700 hover:bg-rose-50 transition-colors flex items-center gap-1" type="button" @click="notificationFilter = 'urgent'" :aria-pressed="notificationFilter === 'urgent'">
<span class="w-1.5 h-1.5 rounded-full bg-rose-600">
</span> Darurat
      </button>
<button type="button" @click="notificationFilter = 'update'" :aria-pressed="notificationFilter === 'update'" class="px-2.5 py-1 rounded-md text-[11px] font-semibold text-slate-500 hover:text-slate-800 transition-colors">Update</button>
</div>
<div class="divide-y divide-slate-100 max-h-[360px] overflow-y-auto">
<div class="p-4 text-center flex flex-col items-center gap-1.5">
<span class="material-symbols-outlined text-slate-300 text-2xl">notifications_none</span>
<p class="text-xs font-medium text-slate-600">
{{ $notifCount > 0 ? "{$notifCount} laporan baru menunggu ditelaah pada antrean aktif." : 'Belum ada notifikasi baru.' }}
</p>
</div>
</div>
@if(\Illuminate\Support\Facades\Route::has($portal.'.access-log'))
<div class="p-3 border-t border-slate-100 bg-slate-50/70 text-center">
<a class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-blue-600 transition-colors" href="{{ route($portal.'.access-log') }}">
<span>Lihat Log Akses</span>
<span class="material-symbols-outlined text-[14px]">arrow_forward</span>
</a>
</div>
@endif
</div>
</div>
@elseif($portal === 'walas')
<x-walas.notifications :notifications="$notifications" />
@endif
<div class="h-5 w-[1px] bg-slate-200">
</div>
<div class="relative" id="profileWrapper">
<button @click="profileOpen = !profileOpen; notificationsOpen = false" :aria-expanded="profileOpen" aria-controls="profileDropdown" aria-label="Menu profil" class="flex items-center gap-2.5 p-1 rounded-xl hover:bg-slate-100/80 transition-colors cursor-pointer focus:outline-none" id="profileMenuBtn" type="button">
<span class="staff-avatar-initials hidden" aria-hidden="true">{{ collect(explode(' ', trim($profileName)))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}</span>
<img alt="{{ $profileName }}" class="w-8 h-8 rounded-full object-cover ring-1 ring-slate-200" src="{{ asset($profileImage) }}">
<div class="hidden sm:flex flex-col text-left">
<span class="text-xs font-semibold text-slate-900 leading-tight">{{ $profileName }}</span>
<span class="text-[10px] text-slate-500 font-medium leading-none mt-0.5">{{ $profileRole }}</span>
</div>
<span class="material-symbols-outlined text-[18px] text-slate-400 transition-transform group-hover:text-slate-600">expand_more</span>
</button>
<div @click.outside="profileOpen = false" x-cloak x-show="profileOpen" x-transition.opacity id="profileDropdown" class="absolute right-0 z-50 mt-2.5 flex w-[350px] flex-col gap-3 rounded-[18px] border border-[#E8E2E3] bg-white p-[18px] shadow-[0_20px_44px_rgba(26,29,33,0.18)]">
<h2 class="text-xs font-extrabold uppercase tracking-wide text-slate-500">Profil</h2>
<a href="{{ route($portal.'.profile') }}" class="flex items-center gap-2.5 rounded-xl border border-[#E8E2E3] bg-slate-50 px-3 py-2.5 hover:bg-blue-50">
<span class="material-symbols-outlined grid size-[34px] shrink-0 place-items-center rounded-[10px] bg-blue-50 text-[18px] text-blue-600">person</span>
<span class="flex flex-1 flex-col"><strong class="text-[13px] text-slate-900">Pengaturan Profil</strong><span class="text-[11px] text-slate-500">Data diri &amp; info sekolah</span></span>
<span class="material-symbols-outlined text-[18px] text-slate-500">chevron_right</span>
</a>
<div class="lg:hidden border-t border-slate-100 px-3 py-2.5 bg-slate-50/40">
@include('components.bk.mobile-academic-year')
</div>
@if($portal === 'kesiswaan')
<div class="border-t border-slate-100 p-2"><a href="{{ route('public.learn', ['code' => 'smakita']) }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-xs font-semibold text-slate-700 hover:bg-blue-50"><span class="material-symbols-outlined text-lg">auto_stories</span>Pelajari · Portal Publik</a></div>
@endif
<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit" class="flex w-full cursor-pointer items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5 text-left hover:bg-rose-100">
<span class="material-symbols-outlined grid size-[34px] shrink-0 place-items-center rounded-[10px] bg-rose-100 text-[18px] text-rose-600">logout</span>
<strong class="flex-1 text-[13px] text-rose-800">Keluar Akun</strong>
<span class="material-symbols-outlined text-[18px] text-rose-600">arrow_forward</span>
</button>
</form>
</div>
</div>
</div>
</header>
<div class="staff-web-context hidden">
    @include('components.bk.mobile-academic-year')
    @if($portal === 'bk' && request()->routeIs('bk.dashboard'))
        <nav class="staff-data-modes" aria-label="Sumber data laporan">
            <a href="{{ route('bk.dashboard') }}" @if(request('mode') !== 'latihan') aria-current="page" @endif>Data Asli</a>
            <a href="{{ route('bk.dashboard', ['mode' => 'latihan']) }}" @if(request('mode') === 'latihan') aria-current="page" @endif>Latihan</a>
        </nav>
    @endif
</div>

