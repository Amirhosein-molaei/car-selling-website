<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - ماشین‌بان</title>

    <script>
        (function () {
            var saved = localStorage.getItem('theme');
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/onceInView.js') }}" defer></script>
    <script src="{{ asset('js/theme.js') }}" defer></script>
    <script src="{{ asset('js/mobileMenu.js') }}" defer></script>
    <script src="{{ asset('js/reveal.js') }}" defer></script>
    <script src="{{ asset('js/counters.js') }}" defer></script>
    <script src="{{ asset('js/carFilter.js') }}" defer></script>
    @stack('scripts')
</head>

<body class="font-sans antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-40 border-b border-line bg-bg/80 backdrop-blur-lg">
            <div class="container-site flex h-16 items-center gap-8">
                <a href="{{ route('home') }}" class="group flex items-center gap-2 text-xl font-black">
                    <span
                        class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-navy-500 to-plum-700 text-mint-300 transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-105">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                            <path d="M7 14h.01" />
                            <path d="M17 14h.01" />
                            <rect width="18" height="8" x="3" y="10" rx="2" />
                            <path d="M5 18v2" />
                            <path d="M19 18v2" />
                        </svg>
                    </span>
                    ماشین‌بان
                </a>

                <nav class="hidden items-center gap-7 lg:flex">
                    <a href="{{ route('home') }}#featured" class="nav-link">خرید خودرو</a>
                    <a href="{{ route('home') }}#sell" class="nav-link">فروش خودرو</a>
                    <a href="{{ route('home') }}#services" class="nav-link">خدمات</a>
                    <a href="{{ route('home') }}#about" class="nav-link">درباره ما</a>
                </nav>

                <div class="ms-auto flex items-center gap-2">
                    <a href="{{ route('home') }}#sell" class="btn btn-primary hidden sm:inline-flex">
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
                            class="btn btn-ghost hidden sm:inline-flex">داشبورد</a>
                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline-flex">
                            @csrf
                            <button type="submit" class="btn btn-danger">خروج</button>
                        </form>
                    @else
                        <a href="@yield('account-href', route('login'))" class="btn btn-ghost hidden sm:inline-flex">@yield('account-label', 'ورود / ثبت‌نام')</a>
                    @endauth

                    <button type="button" data-menu-toggle aria-label="منو" aria-expanded="false"
                        aria-controls="mobile-menu"
                        class="group grid h-10 w-10 place-items-center rounded-xl border border-line lg:hidden">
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

                    <button type="button" data-theme-toggle aria-label="تغییر حالت روشن و تاریک"
                        class="relative grid h-10 w-10 place-items-center rounded-xl border border-line text-fg transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400">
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
                </div>
            </div>

            <nav id="mobile-menu" data-menu data-open="false"
                class="grid grid-rows-[0fr] overflow-hidden transition-[grid-template-rows] duration-300 data-[open=true]:grid-rows-[1fr] lg:hidden">
                <div class="min-h-0">
                    <div class="container-site flex flex-col gap-1 border-t border-line py-3">
                        <a href="{{ route('home') }}#featured" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-surface">
                            خرید خودرو
                        </a>
                        <a href="{{ route('home') }}#sell" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-surface">
                            فروش خودرو
                        </a>
                        <a href="{{ route('home') }}#services"
                            class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-surface">
                            خدمات
                        </a>
                        <a href="{{ route('home') }}#about" class="rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-surface">
                            درباره ما
                        </a>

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
            </nav>
        </header>

        <main class="flex-1">
                @yield('content')
            </main>

        <footer id="about" class="border-t border-line bg-surface">
            <div class="container-site grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <a href="{{ route('home') }}" class="group flex items-center gap-2 text-xl font-black">
                        <span
                            class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-navy-500 to-plum-700 text-mint-300 transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-105">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                <path d="M7 14h.01" />
                                <path d="M17 14h.01" />
                                <rect width="18" height="8" x="3" y="10" rx="2" />
                                <path d="M5 18v2" />
                                <path d="M19 18v2" />
                            </svg>
                        </span>
                        ماشین‌بان
                    </a>
                    <p class="mt-4 max-w-sm text-sm leading-7 text-muted">
                        ماشین‌بان مرجع خرید و فروش خودرو در سراسر ایران است؛ با آگهی‌های
                        کارشناسی‌شده، قیمت‌های شفاف و معامله‌ای مطمئن.
                    </p>
                </div>

                <div>
                    <h3 class="mb-4 text-sm font-bold">خرید و فروش</h3>
                    <ul class="space-y-3 text-sm text-muted">
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                خرید خودرو
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                ثبت آگهی
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                قیمت روز خودرو
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                خودروهای صفر
                            </a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="mb-4 text-sm font-bold">خدمات</h3>
                    <ul class="space-y-3 text-sm text-muted">
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                کارشناسی خودرو
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                مقایسه خودرو
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                استعلام خلافی
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                بیمه خودرو
                            </a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="mb-4 text-sm font-bold">شرکت</h3>
                    <ul class="space-y-3 text-sm text-muted">
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                درباره ما
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                تماس با ما
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                قوانین و مقررات
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="inline-block transition hover:-translate-x-1 hover:text-mint-600 dark:hover:text-mint-400">
                                سوالات متداول
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-line py-5 text-center text-xs text-muted">
                © ماشین‌بان — تمامی حقوق محفوظ است.
            </div>
        </footer>
    </div>
</body>

</html>