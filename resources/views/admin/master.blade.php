<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - ماشین‌بان</title>
    <script>
        (function() {
            var saved = localStorage.getItem('theme');
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/support.css') }}">
    <script src="{{ asset('js/onceInView.js') }}" defer></script>
    <script src="{{ asset('js/theme.js') }}" defer></script>
    <script src="{{ asset('js/reveal.js') }}" defer></script>
    <script src="{{ asset('js/counters.js') }}" defer></script>
    <script src="{{ asset('js/cursor.js') }}" defer></script>
    <script src="{{ asset('js/admin.js') }}" defer></script>
    @stack('scripts')
</head>

<body class="font-sans antialiased">
    <div class="flex min-h-screen">
        <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-navy-900/60 backdrop-blur-sm lg:hidden"></div>

        <!-- Sidebar (right side in RTL). Add new routes as .admin-link items inside <nav>. -->
        <aside id="sidebar" data-sidebar data-collapsed="false" data-open="false" aria-label="منوی مدیریت"
            class="group/side fixed inset-y-0 right-0 z-50 flex w-64 translate-x-full flex-col border-l border-line bg-surface transition-all duration-300 data-[open=true]:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:data-[collapsed=true]:w-20">
            <div
                class="flex h-16 shrink-0 items-center gap-3 border-b border-line px-5 lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0">
                <span class="logo-mark shrink-0 !h-10 !w-10">
                    <img class="logo-badge" src="{{ asset('images/car-badge.jpg') }}" alt="ماشین‌بان"
                        width="256" height="256" decoding="async">
                </span>
                <span class="text-lg font-black lg:group-data-[collapsed=true]/side:hidden">ماشین‌بان <span
                        class="block text-xs font-bold text-muted">پنل مدیریت</span></span>
            </div>
            <nav class="flex-1 overflow-y-auto overflow-x-hidden p-3">
                <p
                    class="mb-2 mt-5 px-3.5 text-xs font-bold text-muted/70 first:mt-0 lg:group-data-[collapsed=true]/side:hidden">
                    اصلی</p>
                <a href="{{ route('admin.dashboard') }}" title="داشبورد"@if (request()->routeIs('admin.dashboard')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect width="7" height="9" x="3" y="3" rx="1" />
                        <rect width="7" height="5" x="14" y="3" rx="1" />
                        <rect width="7" height="9" x="14" y="12" rx="1" />
                        <rect width="7" height="5" x="3" y="16" rx="1" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">داشبورد</span></a>
                <a href="{{ route('admin.car.index') }}" title="خودروها"@if (request()->routeIs('admin.car.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                        <path d="M7 14h.01" />
                        <path d="M17 14h.01" />
                        <rect width="18" height="8" x="3" y="10" rx="2" />
                        <path d="M5 18v2" />
                        <path d="M19 18v2" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">خودروها</span></a>
                <a href="{{ route('admin.post.index', ['status' => '0']) }}" title="آگهی‌های در انتظار"@if (request()->routeIs('admin.post.index') && request('status') === '0') aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 6v6l4 2" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">آگهی‌های در انتظار</span></a>
                <p
                    class="mb-2 mt-5 px-3.5 text-xs font-bold text-muted/70 first:mt-0 lg:group-data-[collapsed=true]/side:hidden">
                    مدیریت</p>
                @if (auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.user.index') }}" title="کاربران"@if (request()->routeIs('admin.user.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <path d="M16 3.128a4 4 0 0 1 0 7.744" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <circle cx="9" cy="7" r="4" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">کاربران</span></a>
                @endif
                <a href="#" title="برندها و مدل‌ها"
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z" />
                        <circle cx="7.5" cy="7.5" r=".5" fill="currentColor" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">برندها و مدل‌ها</span></a>
                <a href="{{ route('admin.company.index') }}" title="شرکت‌های سازنده"@if (request()->routeIs('admin.company.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M3 21h18" />
                        <path d="M5 21V7l8-4v18" />
                        <path d="M19 21V11l-6-4" />
                        <path d="M9 9v.01" />
                        <path d="M9 12v.01" />
                        <path d="M9 15v.01" />
                        <path d="M9 18v.01" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">شرکت‌های سازنده</span></a>
                <a href="{{ route('admin.motorcycle.index') }}" title="موتورسیکلت‌ها"@if (request()->routeIs('admin.motorcycle.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="5.5" cy="17.5" r="3.5" />
                        <circle cx="18.5" cy="17.5" r="3.5" />
                        <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" />
                        <path d="M12 17.5V14l-3-3 4-3 2 3h2" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">موتورسیکلت‌ها</span></a>
                <a href="{{ route('admin.country.index') }}" title="کشورها"@if (request()->routeIs('admin.country.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                        <path d="M2 12h20" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">کشورها</span></a>
                <a href="{{ route('admin.post.index') }}" title="آگهی‌ها"@if (request()->routeIs('admin.post.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="M9 13h6" />
                        <path d="M9 17h6" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">آگهی‌ها</span></a>
                <a href="{{ route('admin.support.index') }}" title="پشتیبانی"@if (request()->routeIs('admin.support.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">پشتیبانی</span></a>
                
                <a href="#" title="گزارش‌ها"
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z" />
                        <path d="M14 2v5a1 1 0 0 0 1 1h5" />
                        <path d="M10 9H8" />
                        <path d="M16 13H8" />
                        <path d="M16 17H8" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">گزارش‌ها</span></a>
                <p
                    class="mb-2 mt-5 px-3.5 text-xs font-bold text-muted/70 first:mt-0 lg:group-data-[collapsed=true]/side:hidden">
                    سیستم</p>
                <a href="{{ route('admin.menu.index') }}" title="منوها"@if (request()->routeIs('admin.menu.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 6h16" />
                        <path d="M4 12h16" />
                        <path d="M4 18h16" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">منوها</span></a>
                <a href="{{ route('admin.setting.index') }}" title="تنظیمات"@if (request()->routeIs('admin.setting.*')) aria-current="page"@endif
                    class="admin-link lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                        class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
                        <circle cx="12" cy="12" r="3" />
                    </svg><span class="lg:group-data-[collapsed=true]/side:hidden">تنظیمات</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="خروج"
                        class="admin-link w-full lg:group-data-[collapsed=true]/side:justify-center lg:group-data-[collapsed=true]/side:px-0"><svg
                            class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="m16 17 5-5-5-5" />
                            <path d="M21 12H9" />
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        </svg><span class="lg:group-data-[collapsed=true]/side:hidden">خروج</span></button>
                </form>
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header
                class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-line bg-bg/80 px-4 backdrop-blur-lg sm:px-6">
                <button type="button" data-sidebar-toggle aria-label="باز و بسته کردن منو" aria-expanded="true"
                    aria-controls="sidebar"
                    class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400"><svg
                        class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 5h16" />
                        <path d="M4 12h16" />
                        <path d="M4 19h16" />
                    </svg></button>
                <h1 class="text-lg font-black">@yield('heading')</h1>

                <div class="ms-auto flex items-center gap-2">
                    <button type="button" aria-label="اعلان‌ها"
                        class="relative grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-amber-500 hover:text-amber-500">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M10.268 21a2 2 0 0 0 3.464 0" />
                            <path
                                d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326" />
                        </svg><span
                            class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-bg"></span>
                    </button>
                    <button type="button" data-theme-toggle aria-label="تغییر حالت روشن و تاریک"
                        class="relative grid h-10 w-10 place-items-center rounded-xl border border-line text-fg transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400">
                        <svg class="absolute h-5 w-5 rotate-90 scale-0 opacity-0 transition-all duration-500 dark:rotate-0 dark:scale-100 dark:opacity-100"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2" />
                            <path d="M12 20v2" />
                            <path d="m4.93 4.93 1.41 1.41" />
                            <path d="m17.66 17.66 1.41 1.41" />
                            <path d="M2 12h2" />
                            <path d="M20 12h2" />
                            <path d="m6.34 17.66-1.41 1.41" />
                            <path d="m19.07 4.93-1.41 1.41" />
                        </svg>
                        <svg class="absolute h-5 w-5 transition-all duration-500 dark:rotate-90 dark:scale-0 dark:opacity-0"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401" />
                        </svg>
                    </button>
                    <span
                        class="grid h-10 w-10 place-items-center rounded-full bg-gradient-to-br from-navy-500 to-plum-700 text-sm font-black text-mint-300"
                        title="{{ auth()->user()->fullName() }} — {{ auth()->user()->roleLabel() }}">{{ \Illuminate\Support\Str::substr(auth()->user()->fullName(), 0, 1) }}</span>
                </div>
            </header>

            <main class="space-y-6 p-4 sm:p-6">
                @if (session('success'))
                    <div data-reveal class="reveal flex items-center gap-2 rounded-xl border border-mint-400/40 bg-mint-400/10 px-4 py-3 text-sm font-bold text-mint-600 dark:text-mint-400">
                        <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><path d="m9 12 2 2 4-4" /></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div data-reveal class="reveal rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-bold text-rose-500">
                        <p class="mb-1">لطفاً خطاهای زیر را برطرف کنید:</p>
                        <ul class="list-inside list-disc space-y-1 text-xs font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Delete confirm dialog. Forms with data-confirm-delete open it instead of the browser alert. -->
    <div id="confirm-modal" class="modal" data-confirm-modal hidden>
        <div class="modal-backdrop" data-modal-dismiss></div>
        <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title"
            aria-describedby="confirm-modal-text" tabindex="-1">
            <div class="flex items-start gap-4">
                <span class="modal-icon" aria-hidden="true"><svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18" />
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        <path d="M10 11v6" />
                        <path d="M14 11v6" />
                    </svg></span>
                <div class="min-w-0">
                    <h2 id="confirm-modal-title" class="modal-title" data-modal-title>حذف مورد</h2>
                    <p id="confirm-modal-text" class="modal-text" data-modal-text>آیا از حذف این مورد مطمئن هستید؟</p>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-ghost" data-modal-cancel>انصراف</button>
                <button type="button" class="btn btn-danger" data-modal-accept>
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M3 6h18" />
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                    </svg>بله، حذف شود</button>
            </div>
        </div>
    </div>
</body>

</html>
