<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#070b26">

    <title>@yield('title') - ماشین‌بان</title>

    <script>
        (function () {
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
    <script src="{{ asset('js/mobileMenu.js') }}" defer></script>
    <script src="{{ asset('js/reveal.js') }}" defer></script>
    <script src="{{ asset('js/counters.js') }}" defer></script>
    <script src="{{ asset('js/carFilter.js') }}" defer></script>
    <script src="{{ asset('js/home.js') }}" defer></script>
    <script src="{{ asset('js/cursor.js') }}" defer></script>
    <script src="{{ asset('js/support.js') }}" defer></script>
    @stack('scripts')
</head>

<body class="font-sans antialiased">
    <div class="scroll-progress" aria-hidden="true"></div>

    <div class="flex min-h-screen flex-col">
        <header class="site-header">
            <div class="container-site site-header__inner">
                <a href="{{ route('home') }}" class="site-logo" aria-label="ماشین‌بان — صفحه اصلی">
                    <span class="logo-mark">
                        <img class="logo-badge" src="{{ asset('images/car-badge.jpg') }}" alt="ماشین‌بان"
                            width="256" height="256" decoding="async">
                    </span>
                    <span class="logo-text">
                        <strong>ماشین‌بان</strong>
                        <small>بازار خودرو و موتورسیکلت</small>
                    </span>
                </a>

                <nav class="site-nav" aria-label="منوی اصلی">
                    <a href="{{ route('home.cars') }}" @if (request()->routeIs('home.cars', 'home.car')) aria-current="page" @endif>خودروها</a>
                    <a href="{{ route('home.motorcycles') }}" @if (request()->routeIs('home.motorcycles', 'home.motorcycle')) aria-current="page" @endif>موتورسیکلت‌ها</a>
                    <a href="{{ route('home') }}#sell">فروش وسیله</a>
                    <a href="{{ route('home') }}#services">خدمات</a>
                    <a href="{{ route('home') }}#about">درباره ما</a>
                </nav>

                <div class="header-actions">
                    <a href="{{ auth()->check() ? route('dashboard.car-create') : route('login') }}" class="btn btn-primary hidden !py-2.5 sm:inline-flex">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                        ثبت آگهی
                    </a>

                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                            class="btn btn-ghost hidden !py-2.5 sm:inline-flex">داشبورد</a>
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline-flex">
                            @csrf
                            <button type="submit" class="btn btn-ghost !py-2.5">خروج</button>
                        </form>
                    @else
                        <a href="@yield('account-href', route('login'))" class="btn btn-ghost hidden !py-2.5 sm:inline-flex">@yield('account-label', 'ورود / ثبت‌نام')</a>
                    @endauth

                    <button type="button" data-theme-toggle aria-label="تغییر حالت روشن و تاریک"
                        class="icon-btn relative" title="حالت روشن / تاریک">
                        <svg class="absolute h-5 w-5 rotate-90 scale-0 opacity-0 transition-all duration-500 dark:rotate-0 dark:scale-100 dark:opacity-100"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path
                                d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401" />
                        </svg>
                    </button>

                    <button type="button" data-menu-toggle aria-label="منو" aria-expanded="false"
                        aria-controls="mobile-menu" class="icon-btn group lg:hidden">
                        <svg class="h-5 w-5 group-aria-expanded:hidden" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 5h16" />
                            <path d="M4 12h16" />
                            <path d="M4 19h16" />
                        </svg>
                        <svg class="hidden h-5 w-5 group-aria-expanded:block" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <nav id="mobile-menu" data-menu data-open="false"
                class="grid grid-rows-[0fr] overflow-hidden transition-[grid-template-rows] duration-300 data-[open=true]:grid-rows-[1fr] lg:hidden">
                <div class="min-h-0">
                    <div class="container-site">
                        <div class="mobile-nav">
                            <a href="{{ route('home.cars') }}">خودروها</a>
                            <a href="{{ route('home.motorcycles') }}">موتورسیکلت‌ها</a>
                            <a href="{{ route('home') }}#featured">آگهی‌های ویژه</a>
                            <a href="{{ route('home') }}#sell">فروش وسیله</a>
                            <a href="{{ route('home') }}#services">خدمات</a>
                            <a href="{{ route('home') }}#about">درباره ما</a>

                            @auth
                                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                                    class="btn btn-ghost mt-2 sm:hidden">داشبورد</a>
                                <form method="POST" action="{{ route('logout') }}" class="mt-1 sm:hidden">
                                    @csrf
                                    <button type="submit" class="btn btn-danger w-full">خروج</button>
                                </form>
                            @else
                                <a href="@yield('account-href', route('login'))" class="btn btn-ghost mt-2 sm:hidden">@yield('account-label', 'ورود / ثبت‌نام')</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer id="about" class="site-footer">
            <div class="container-site footer-grid">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="site-logo !text-white">
                        <span class="logo-mark">
                            <img class="logo-badge" src="{{ asset('images/car-badge.jpg') }}" alt="ماشین‌بان"
                                width="256" height="256" decoding="async">
                        </span>
                        <span class="logo-text">
                            <strong>ماشین‌بان</strong>
                            <small class="!text-white/60">بازار خودرو و موتورسیکلت</small>
                        </span>
                    </a>
                    <p>
                        ماشین‌بان مرجع خرید و فروش خودرو و موتورسیکلت در سراسر ایران است؛ با آگهی‌های
                        شفاف، جستجوی دقیق و معامله‌ای مطمئن.
                    </p>
                    <div class="footer-badges">
                        <span>آگهی‌های بررسی‌شده</span>
                        <span>پشتیبانی گفتگویی</span>
                        <span>قیمت شفاف</span>
                    </div>
                </div>

                <div>
                    <h3 class="footer-title">خرید و فروش</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}#featured">آگهی‌های ویژه</a></li>
                        <li><a href="{{ route('home.cars') }}">خرید خودرو</a></li>
                        <li><a href="{{ route('home.motorcycles') }}">خرید موتورسیکلت</a></li>
                        <li><a href="{{ auth()->check() ? route('dashboard.car-create') : route('login') }}">ثبت آگهی</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-title">خدمات</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}#services">کارشناسی خودرو</a></li>
                        <li><a href="{{ route('home') }}#services">مقایسه خودرو</a></li>
                        <li><a href="{{ route('home') }}#services">قیمت روز بازار</a></li>
                        <li><a href="{{ route('home') }}#services">مشاوره خرید</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-title">شرکت</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}#about">درباره ما</a></li>
                        <li><a href="{{ route('support.chat') }}">پشتیبانی</a></li>
                        <li><a href="{{ route('dashboard.messages') }}">پیام‌های من</a></li>
                        <li><a href="{{ route('home') }}#sell">راهنمای فروش</a></li>
                    </ul>
                </div>
            </div>

            <div class="container-site footer-bottom">
                <span>© ماشین‌بان — تمامی حقوق محفوظ است.</span>
                <span>طراحی‌شده برای خرید و فروش هوشمند در ایران</span>
            </div>
        </footer>
    </div>

    @include('home.partials.support-widget')
</body>

</html>
