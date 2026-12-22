@extends('home.master')

@section('title', 'خرید و فروش خودرو')

@section('content')
            <section class="relative">
                <div
                    class="relative overflow-hidden bg-gradient-to-bl from-navy-900 via-navy-700 to-plum-900 text-white">
                    <div aria-hidden="true"
                        class="absolute -top-24 right-1/4 h-72 w-72 animate-float rounded-full bg-mint-400/20 blur-3xl">
                    </div>
                    <div aria-hidden="true"
                        class="absolute -bottom-32 left-10 h-96 w-96 animate-float rounded-full bg-plum-500/40 blur-3xl [animation-delay:-3s]">
                    </div>

                    <div
                        class="container-site relative grid items-center gap-12 pb-36 pt-16 lg:grid-cols-2 lg:pb-40 lg:pt-24">
                        <div data-reveal class="reveal">
                            <span
                                class="mb-6 inline-flex items-center gap-2 rounded-full border border-mint-300/30 bg-mint-300/10 px-4 py-1.5 text-xs font-bold text-mint-300">
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z" />
                                    <path d="M20 2v4" />
                                    <path d="M22 4h-4" />
                                    <circle cx="4" cy="20" r="2" />
                                </svg>
                                بیش از ۴۸ هزار آگهی فعال
                            </span>

                            <h1 class="text-4xl font-black leading-[1.35] sm:text-5xl sm:leading-[1.35]">
                                خودروی بعدی‌ات را
                                <span
                                    class="block bg-gradient-to-l from-mint-300 to-mint-400 bg-clip-text text-transparent">
                                    هوشمندانه پیدا کن
                                </span>
                            </h1>

                            <p class="mt-6 max-w-md text-base leading-8 text-white/70">
                                از میان هزاران خودروی صفر و کارکرده جستجو کن، قیمت‌ها را مقایسه کن و
                                با خیال راحت معامله کن.
                            </p>
                        </div>

                        <div class="relative mx-auto hidden w-full max-w-lg lg:block">
                            <div class="absolute inset-8 rounded-full bg-mint-400/20 blur-3xl"></div>
                            <div
                                class="relative rounded-[2rem] border border-white/10 bg-white/5 p-10 backdrop-blur-sm">
                                <svg class="w-full text-mint-300 drop-shadow-2xl" viewBox="0 0 244 92" fill="none"
                                    aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>
                            </div>
                            <div
                                class="absolute flex animate-float items-center gap-2 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm font-bold backdrop-blur-md -top-5 right-6">
                                <svg class="h-5 w-5 text-mint-300" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76" />
                                    <path d="m16 9-5.5 5.5L8 12" />
                                </svg>
                                کارشناسی‌شده
                            </div>
                            <div
                                class="absolute flex animate-float items-center gap-2 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-sm font-bold backdrop-blur-md -bottom-5 left-6 [animation-delay:-3.5s]">
                                <svg class="h-5 w-5 text-mint-300" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                                معامله امن
                            </div>
                        </div>
                    </div>
                </div>

                <div data-reveal class="reveal container-site relative z-10 -mt-20" style="transition-delay: 150ms">
                    <form method="GET" action="cars.html"
                        class="card grid gap-4 p-5 shadow-2xl shadow-navy-900/20 sm:grid-cols-2 lg:grid-cols-[repeat(3,1fr)_auto] lg:items-end lg:p-6">
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">برند</span>
                            <select name="brand" class="field">
                                <option value="">همه برندها</option>
                                <option value="پژو">پژو</option>
                                <option value="سمند">سمند</option>
                                <option value="تویوتا">تویوتا</option>
                                <option value="هیوندای">هیوندای</option>
                                <option value="کیا">کیا</option>
                                <option value="بنز">بنز</option>
                                <option value="بی‌ام‌و">بی‌ام‌و</option>
                                <option value="رنو">رنو</option>
                                <option value="چری">چری</option>
                                <option value="ام‌وی‌ام">ام‌وی‌ام</option>
                                <option value="جک">جک</option>
                                <option value="نیسان">نیسان</option>
                            </select>
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">نوع بدنه</span>
                            <select name="body" class="field">
                                <option value="">همه بدنه‌ها</option>
                                <option value="سدان">سدان</option>
                                <option value="شاسی‌بلند">شاسی‌بلند</option>
                                <option value="هاچ‌بک">هاچ‌بک</option>
                                <option value="کوپه">کوپه</option>
                                <option value="وانت">وانت</option>
                            </select>
                        </label>

                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">سقف قیمت</span>
                            <select name="max_price" class="field">
                                <option value="">بدون محدودیت</option>
                                <option value="500000000">تا ۵۰۰ میلیون</option>
                                <option value="1000000000">تا ۱ میلیارد</option>
                                <option value="2000000000">تا ۲ میلیارد</option>
                                <option value="5000000000">تا ۵ میلیارد</option>
                            </select>
                        </label>

                        <button type="submit" class="btn btn-primary h-[46px] px-8">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m21 21-4.34-4.34" />
                                <circle cx="11" cy="11" r="8" />
                            </svg>
                            جستجو
                        </button>
                    </form>
                </div>
            </section>
            <section aria-label="برندها" class="group overflow-hidden py-12">
                <div class="flex w-max animate-marquee group-hover:[animation-play-state:paused]">
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        پژو
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        سمند
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        تویوتا
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        هیوندای
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        کیا
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        بنز
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        بی‌ام‌و
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        رنو
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        چری
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        ام‌وی‌ام
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        جک
                    </a>
                    <a href="cars.html"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        نیسان
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        پژو
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        سمند
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        تویوتا
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        هیوندای
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        کیا
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        بنز
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        بی‌ام‌و
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        رنو
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        چری
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        ام‌وی‌ام
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        جک
                    </a>
                    <a href="cars.html" aria-hidden="true" tabindex="-1"
                        class="mx-2 rounded-full border border-line bg-surface px-6 py-2.5 text-sm font-bold text-muted transition hover:border-mint-400 hover:text-fg">
                        نیسان
                    </a>
                </div>
            </section>
            <section id="services" class="container-site py-12">
                <div data-reveal class="reveal mb-10 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="accent-text mb-2 text-sm font-bold">خدمات ما</p>
                        <h2 class="text-2xl font-black sm:text-3xl">هر آنچه برای معامله خودرو نیاز داری</h2>
                    </div>

                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div data-reveal class="reveal" style="transition-delay: 0ms">
                        <a href="#" class="card card-hover group block h-full p-6">
                            <span
                                class="mb-5 grid h-12 w-12 place-items-center rounded-xl transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m21 21-4.34-4.34" />
                                    <circle cx="11" cy="11" r="8" />
                                </svg>
                            </span>
                            <h3 class="mb-2 font-bold">خرید خودرو</h3>
                            <p class="text-sm leading-7 text-muted">جستجوی دقیق بین هزاران آگهی با فیلترهای کاربردی.</p>
                        </a>
                    </div>
                    <div data-reveal class="reveal" style="transition-delay: 100ms">
                        <a href="#" class="card card-hover group block h-full p-6">
                            <span
                                class="mb-5 grid h-12 w-12 place-items-center rounded-xl transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 bg-mint-400/15 text-mint-600 dark:text-mint-400">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 7h6v6" />
                                    <path d="m22 7-8.5 8.5-5-5L2 17" />
                                </svg>
                            </span>
                            <h3 class="mb-2 font-bold">قیمت روز</h3>
                            <p class="text-sm leading-7 text-muted">قیمت به‌روز خودروهای صفر و کارکرده در بازار.</p>
                        </a>
                    </div>
                    <div data-reveal class="reveal" style="transition-delay: 200ms">
                        <a href="#" class="card card-hover group block h-full p-6">
                            <span
                                class="mb-5 grid h-12 w-12 place-items-center rounded-xl transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 bg-plum-500/10 text-plum-500 dark:bg-plum-500/30 dark:text-white">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </span>
                            <h3 class="mb-2 font-bold">کارشناسی خودرو</h3>
                            <p class="text-sm leading-7 text-muted">بررسی فنی و بدنه توسط کارشناسان مورد اعتماد.</p>
                        </a>
                    </div>
                    <div data-reveal class="reveal" style="transition-delay: 300ms">
                        <a href="#" class="card card-hover group block h-full p-6">
                            <span
                                class="mb-5 grid h-12 w-12 place-items-center rounded-xl transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 bg-mint-400/15 text-mint-600 dark:text-mint-400">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 3v18" />
                                    <path d="m19 8 3 8a5 5 0 0 1-6 0zV7" />
                                    <path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1" />
                                    <path d="m5 8 3 8a5 5 0 0 1-6 0zV7" />
                                    <path d="M7 21h10" />
                                </svg>
                            </span>
                            <h3 class="mb-2 font-bold">مقایسه خودرو</h3>
                            <p class="text-sm leading-7 text-muted">مشخصات و قیمت چند خودرو را کنار هم ببین.</p>
                        </a>
                    </div>
                </div>
            </section>
            <section id="featured" class="container-site py-12" data-car-filter>
                <div data-reveal class="reveal mb-10 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="accent-text mb-2 text-sm font-bold">تازه‌ترین‌ها</p>
                        <h2 class="text-2xl font-black sm:text-3xl">آگهی‌های ویژه</h2>
                    </div>

                    <div role="tablist" class="flex gap-1 rounded-xl border border-line bg-surface p-1">
                        <button type="button" role="tab" data-filter="all" aria-selected="true"
                            class="rounded-lg px-4 py-2 text-sm font-bold text-muted transition hover:text-fg aria-selected:bg-navy-700 aria-selected:text-white aria-selected:shadow dark:aria-selected:bg-mint-400 dark:aria-selected:text-navy-900">
                            همه
                        </button>
                        <button type="button" role="tab" data-filter="new" aria-selected="false"
                            class="rounded-lg px-4 py-2 text-sm font-bold text-muted transition hover:text-fg aria-selected:bg-navy-700 aria-selected:text-white aria-selected:shadow dark:aria-selected:bg-mint-400 dark:aria-selected:text-navy-900">
                            صفر کیلومتر
                        </button>
                        <button type="button" role="tab" data-filter="used" aria-selected="false"
                            class="rounded-lg px-4 py-2 text-sm font-bold text-muted transition hover:text-fg aria-selected:bg-navy-700 aria-selected:text-white aria-selected:shadow dark:aria-selected:bg-mint-400 dark:aria-selected:text-navy-900">
                            کارکرده
                        </button>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div data-reveal data-kind="used" class="reveal" style="transition-delay: 0ms">
                        <article class="card card-hover group relative h-full overflow-hidden">
                            <div
                                class="relative h-44 overflow-hidden bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300">
                                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>

                                <span
                                    class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">
                                    کارشناسی‌شده
                                </span>

                                <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                    class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    <a href="car.html" class="after:absolute after:inset-0">پژو ۲۰۷ پانوراما</a>
                                </h3>

                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>
                                        ۱۴۰۲
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>
                                        ۱۸٬۰۰۰ کیلومتر
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        تهران
                                    </li>
                                </ul>

                                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                    ۱٬۱۵۰٬۰۰۰٬۰۰۰ تومان
                                </p>
                            </div>
                        </article>
                    </div>
                    <div data-reveal data-kind="used" class="reveal" style="transition-delay: 80ms">
                        <article class="card card-hover group relative h-full overflow-hidden">
                            <div
                                class="relative h-44 overflow-hidden bg-gradient-to-br from-plum-900 to-plum-500 text-mint-300">
                                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>

                                <span
                                    class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">
                                    ویژه
                                </span>

                                <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                    class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    <a href="car.html" class="after:absolute after:inset-0">هیوندای توسان</a>
                                </h3>

                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>
                                        ۲۰۱۸
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>
                                        ۶۴٬۰۰۰ کیلومتر
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        اصفهان
                                    </li>
                                </ul>

                                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                    ۳٬۸۵۰٬۰۰۰٬۰۰۰ تومان
                                </p>
                            </div>
                        </article>
                    </div>
                    <div data-reveal data-kind="new" class="reveal" style="transition-delay: 160ms">
                        <article class="card card-hover group relative h-full overflow-hidden">
                            <div
                                class="relative h-44 overflow-hidden bg-gradient-to-br from-navy-900 to-plum-700 text-mint-400">
                                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>

                                <span
                                    class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">
                                    صفر
                                </span>

                                <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                    class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    <a href="car.html" class="after:absolute after:inset-0">چری تیگو ۸ پرو</a>
                                </h3>

                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>
                                        ۱۴۰۳
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>
                                        صفر کیلومتر
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        تهران
                                    </li>
                                </ul>

                                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                    ۲٬۴۸۰٬۰۰۰٬۰۰۰ تومان
                                </p>
                            </div>
                        </article>
                    </div>
                    <div data-reveal data-kind="used" class="reveal" style="transition-delay: 240ms">
                        <article class="card card-hover group relative h-full overflow-hidden">
                            <div
                                class="relative h-44 overflow-hidden bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300">
                                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>

                                <span
                                    class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">
                                    کارشناسی‌شده
                                </span>

                                <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                    class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    <a href="car.html" class="after:absolute after:inset-0">تویوتا کمری</a>
                                </h3>

                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>
                                        ۲۰۱۶
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>
                                        ۹۲٬۰۰۰ کیلومتر
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        شیراز
                                    </li>
                                </ul>

                                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                    ۴٬۲۰۰٬۰۰۰٬۰۰۰ تومان
                                </p>
                            </div>
                        </article>
                    </div>
                    <div data-reveal data-kind="used" class="reveal" style="transition-delay: 0ms">
                        <article class="card card-hover group relative h-full overflow-hidden">
                            <div
                                class="relative h-44 overflow-hidden bg-gradient-to-br from-plum-900 to-plum-500 text-mint-300">
                                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>

                                <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                    class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    <a href="car.html" class="after:absolute after:inset-0">سمند سورن پلاس</a>
                                </h3>

                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>
                                        ۱۴۰۱
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>
                                        ۳۵٬۰۰۰ کیلومتر
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        مشهد
                                    </li>
                                </ul>

                                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                    ۷۲۰٬۰۰۰٬۰۰۰ تومان
                                </p>
                            </div>
                        </article>
                    </div>
                    <div data-reveal data-kind="used" class="reveal" style="transition-delay: 80ms">
                        <article class="card card-hover group relative h-full overflow-hidden">
                            <div
                                class="relative h-44 overflow-hidden bg-gradient-to-br from-navy-900 to-plum-700 text-mint-400">
                                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>

                                <span
                                    class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">
                                    ویژه
                                </span>

                                <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                    class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    <a href="car.html" class="after:absolute after:inset-0">کیا سراتو</a>
                                </h3>

                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>
                                        ۲۰۱۷
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>
                                        ۷۸٬۰۰۰ کیلومتر
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        تبریز
                                    </li>
                                </ul>

                                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                    ۲٬۶۵۰٬۰۰۰٬۰۰۰ تومان
                                </p>
                            </div>
                        </article>
                    </div>
                    <div data-reveal data-kind="new" class="reveal" style="transition-delay: 160ms">
                        <article class="card card-hover group relative h-full overflow-hidden">
                            <div
                                class="relative h-44 overflow-hidden bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300">
                                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>

                                <span
                                    class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">
                                    صفر
                                </span>

                                <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                    class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    <a href="car.html" class="after:absolute after:inset-0">جک اس ۵</a>
                                </h3>

                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>
                                        ۱۴۰۳
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>
                                        صفر کیلومتر
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        کرج
                                    </li>
                                </ul>

                                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                    ۱٬۶۹۰٬۰۰۰٬۰۰۰ تومان
                                </p>
                            </div>
                        </article>
                    </div>
                    <div data-reveal data-kind="used" class="reveal" style="transition-delay: 240ms">
                        <article class="card card-hover group relative h-full overflow-hidden">
                            <div
                                class="relative h-44 overflow-hidden bg-gradient-to-br from-plum-900 to-plum-500 text-mint-300">
                                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
                                    <ellipse cx="122" cy="86" rx="104" ry="5" fill="black" opacity="0.25" />
                                    <path fill="currentColor"
                                        d="M10 62c0-12 8-16 24-19l28-5c12-14 30-22 56-22h32c20 0 34 8 48 22l22 5c10 2 14 9 14 19v4c0 3-2 4-5 4h-23a20 20 0 0 0-40 0H84a20 20 0 0 0-40 0H15c-3 0-5-1-5-4Z" />
                                    <path fill="black" opacity="0.35"
                                        d="M72 38c10-10 24-16 44-16h8v16Zm58-16h20c14 0 26 6 36 16h-56Z" />
                                    <g fill="#0b1437">
                                        <circle cx="64" cy="70" r="15" />
                                        <circle cx="186" cy="70" r="15" />
                                    </g>
                                    <g fill="white" opacity="0.85">
                                        <circle cx="64" cy="70" r="6" />
                                        <circle cx="186" cy="70" r="6" />
                                    </g>
                                </svg>

                                <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                    class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                    </svg>
                                </button>
                            </div>

                            <div class="p-4">
                                <h3
                                    class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    <a href="car.html" class="after:absolute after:inset-0">رنو ساندرو استپ‌وی</a>
                                </h3>

                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>
                                        ۱۳۹۸
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>
                                        ۱۱۰٬۰۰۰ کیلومتر
                                    </li>
                                    <li class="flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        رشت
                                    </li>
                                </ul>

                                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                    ۱٬۰۵۰٬۰۰۰٬۰۰۰ تومان
                                </p>
                            </div>
                        </article>
                    </div>
                </div>

                <div data-reveal class="reveal mt-10 text-center">
                    <a href="cars.html" class="btn btn-ghost group">
                        مشاهده همه آگهی‌ها
                        <svg class="h-4 w-4 transition-transform group-hover:-translate-x-1"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m12 19-7-7 7-7" />
                            <path d="M19 12H5" />
                        </svg>
                    </a>
                </div>
            </section>
            <section class="container-site py-12">
                <div
                    class="grid grid-cols-2 gap-8 rounded-3xl bg-gradient-to-l from-navy-700 to-plum-700 px-6 py-12 text-white shadow-xl shadow-plum-900/20 lg:grid-cols-4">
                    <div class="text-center">
                        <p class="text-3xl font-black text-mint-300 sm:text-4xl">

                            <span data-count-to="48000">۴۸٬۰۰۰</span>+
                        </p>
                        <p class="mt-2 text-sm text-white/70">آگهی فعال</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-mint-300 sm:text-4xl">

                            <span data-count-to="1200">۱٬۲۰۰</span>+
                        </p>
                        <p class="mt-2 text-sm text-white/70">نمایشگاه معتبر</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-mint-300 sm:text-4xl">

                            <span data-count-to="31">۳۱</span>
                        </p>
                        <p class="mt-2 text-sm text-white/70">استان تحت پوشش</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-mint-300 sm:text-4xl">

                            <span data-count-to="96">۹۶</span>٪
                        </p>
                        <p class="mt-2 text-sm text-white/70">رضایت کاربران</p>
                    </div>
                </div>
            </section>
            <section id="sell" class="container-site py-12 pb-20">
                <div data-reveal class="reveal mb-10 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="accent-text mb-2 text-sm font-bold">فروش خودرو</p>
                        <h2 class="text-2xl font-black sm:text-3xl">در سه قدم خودروات را بفروش</h2>
                    </div>

                    <a href="#" class="btn btn-primary">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                        ثبت رایگان آگهی
                    </a>
                </div>

                <ol class="grid gap-5 md:grid-cols-3">
                    <li data-reveal class="reveal" style="transition-delay: 0ms">
                        <div class="card card-hover group relative h-full overflow-hidden p-6">
                            <span
                                class="absolute -top-3 left-3 text-8xl font-black text-plum-500/15 transition-colors duration-300 group-hover:text-mint-400/25 dark:text-plum-500/25">
                                ۱
                            </span>
                            <h3 class="relative mb-2 font-bold">مشخصات را وارد کن</h3>
                            <p class="relative text-sm leading-7 text-muted">برند، مدل، کارکرد و قیمت خودرو را ثبت کن.
                            </p>
                        </div>
                    </li>
                    <li data-reveal class="reveal" style="transition-delay: 120ms">
                        <div class="card card-hover group relative h-full overflow-hidden p-6">
                            <span
                                class="absolute -top-3 left-3 text-8xl font-black text-plum-500/15 transition-colors duration-300 group-hover:text-mint-400/25 dark:text-plum-500/25">
                                ۲
                            </span>
                            <h3 class="relative mb-2 font-bold">عکس‌ها را بارگذاری کن</h3>
                            <p class="relative text-sm leading-7 text-muted">چند عکس واضح، شانس فروش را چند برابر
                                می‌کند.</p>
                        </div>
                    </li>
                    <li data-reveal class="reveal" style="transition-delay: 240ms">
                        <div class="card card-hover group relative h-full overflow-hidden p-6">
                            <span
                                class="absolute -top-3 left-3 text-8xl font-black text-plum-500/15 transition-colors duration-300 group-hover:text-mint-400/25 dark:text-plum-500/25">
                                ۳
                            </span>
                            <h3 class="relative mb-2 font-bold">با خریدار معامله کن</h3>
                            <p class="relative text-sm leading-7 text-muted">خریداران واقعی مستقیم با تو تماس می‌گیرند.
                            </p>
                        </div>
                    </li>
                </ol>
            </section>
@endsection
