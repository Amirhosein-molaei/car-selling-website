@extends('home.master')

@section('title', 'پژو ۲۰۷ پانوراما')

@push('scripts')
        <script src="{{ asset('js/gallery.js') }}" defer></script>
@endpush

@section('content')

            <div class="container-site py-8">
                <nav aria-label="مسیر صفحه" class="breadcrumb">
                    <a href="index.html" class="hover:text-fg">خانه</a>
                    <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    <a href="cars.html" class="hover:text-fg">خرید خودرو</a>
                    <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    <span class="text-fg">پژو ۲۰۷ پانوراما</span>
                </nav>

                <div class="grid items-start gap-6 lg:grid-cols-[1fr_22rem]">
                    <div class="space-y-6">
                        <div data-gallery data-reveal class="reveal">
                            <div data-gallery-main
                                class="relative grid h-64 place-items-center overflow-hidden rounded-2xl bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300 transition-colors duration-500 sm:h-96">
                                <svg class="w-4/5 max-w-xl drop-shadow-2xl" viewBox="0 0 244 92" fill="none"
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
                                <span
                                    class="absolute right-4 top-4 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">کارشناسی‌شده</span>
                            </div>
                            <div class="mt-3 grid grid-cols-4 gap-3">
                                <button type="button" data-gallery-thumb
                                    data-tone="from-navy-700 to-navy-500 text-mint-300" aria-current="true"
                                    aria-label="تصویر ۱"
                                    class="h-20 overflow-hidden rounded-xl bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300 opacity-60 ring-mint-400 ring-offset-2 ring-offset-bg transition hover:opacity-100 aria-[current=true]:opacity-100 aria-[current=true]:ring-2">
                                    <svg class="mx-auto mt-4 w-4/5" viewBox="0 0 244 92" fill="none" aria-hidden="true">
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
                                </button>
                                <button type="button" data-gallery-thumb
                                    data-tone="from-plum-900 to-plum-500 text-mint-300" aria-current="false"
                                    aria-label="تصویر ۲"
                                    class="h-20 overflow-hidden rounded-xl bg-gradient-to-br from-plum-900 to-plum-500 text-mint-300 opacity-60 ring-mint-400 ring-offset-2 ring-offset-bg transition hover:opacity-100 aria-[current=true]:opacity-100 aria-[current=true]:ring-2">
                                    <svg class="mx-auto mt-4 w-4/5" viewBox="0 0 244 92" fill="none" aria-hidden="true">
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
                                </button>
                                <button type="button" data-gallery-thumb
                                    data-tone="from-navy-900 to-plum-700 text-mint-400" aria-current="false"
                                    aria-label="تصویر ۳"
                                    class="h-20 overflow-hidden rounded-xl bg-gradient-to-br from-navy-900 to-plum-700 text-mint-400 opacity-60 ring-mint-400 ring-offset-2 ring-offset-bg transition hover:opacity-100 aria-[current=true]:opacity-100 aria-[current=true]:ring-2">
                                    <svg class="mx-auto mt-4 w-4/5" viewBox="0 0 244 92" fill="none" aria-hidden="true">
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
                                </button>
                                <button type="button" data-gallery-thumb
                                    data-tone="from-plum-700 to-navy-700 text-mint-300" aria-current="false"
                                    aria-label="تصویر ۴"
                                    class="h-20 overflow-hidden rounded-xl bg-gradient-to-br from-plum-700 to-navy-700 text-mint-300 opacity-60 ring-mint-400 ring-offset-2 ring-offset-bg transition hover:opacity-100 aria-[current=true]:opacity-100 aria-[current=true]:ring-2">
                                    <svg class="mx-auto mt-4 w-4/5" viewBox="0 0 244 92" fill="none" aria-hidden="true">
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
                                </button>
                            </div>
                        </div>

                        <section data-reveal class="card reveal p-6">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <h1 class="text-2xl font-black sm:text-3xl">پژو ۲۰۷ پانوراما</h1>
                                    <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-muted">
                                        <span class="flex items-center gap-1.5"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>تهران، سعادت‌آباد</span>
                                        <span class="flex items-center gap-1.5"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10" />
                                                <path d="M12 6v6l4 2" />
                                            </svg>۲ ساعت پیش</span>
                                    </p>
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                        class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                        </svg></button>
                                    <button type="button" aria-label="اشتراک‌گذاری"
                                        class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="18" cy="5" r="3" />
                                            <circle cx="6" cy="12" r="3" />
                                            <circle cx="18" cy="19" r="3" />
                                            <line x1="8.59" x2="15.42" y1="13.51" y2="17.49" />
                                            <line x1="15.41" x2="8.59" y1="6.51" y2="10.49" />
                                        </svg></button>
                                </div>
                            </div>

                            <dl class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                                <div
                                    class="flex items-center gap-3 rounded-xl border border-line p-4 transition hover:border-mint-400/60">
                                    <span
                                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg></span>
                                    <div>
                                        <dt class="text-xs text-muted">سال ساخت</dt>
                                        <dd class="mt-1 text-sm font-bold">۱۴۰۲</dd>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 rounded-xl border border-line p-4 transition hover:border-mint-400/60">
                                    <span
                                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg></span>
                                    <div>
                                        <dt class="text-xs text-muted">کارکرد</dt>
                                        <dd class="mt-1 text-sm font-bold">۱۸٬۰۰۰ کیلومتر</dd>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 rounded-xl border border-line p-4 transition hover:border-mint-400/60">
                                    <span
                                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M11 10.27 7 3.34" />
                                            <path d="m11 13.73-4 6.93" />
                                            <path d="M12 22v-2" />
                                            <path d="M12 2v2" />
                                            <path d="M14 12h8" />
                                            <path d="m17 20.66-1-1.73" />
                                            <path d="m17 3.34-1 1.73" />
                                            <path d="M2 12h2" />
                                            <path d="m20.66 17-1.73-1" />
                                            <path d="m20.66 7-1.73 1" />
                                            <path d="m3.34 17 1.73-1" />
                                            <path d="m3.34 7 1.73 1" />
                                            <circle cx="12" cy="12" r="2" />
                                            <circle cx="12" cy="12" r="8" />
                                        </svg></span>
                                    <div>
                                        <dt class="text-xs text-muted">گیربکس</dt>
                                        <dd class="mt-1 text-sm font-bold">اتوماتیک</dd>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 rounded-xl border border-line p-4 transition hover:border-mint-400/60">
                                    <span
                                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M14 13h2a2 2 0 0 1 2 2v2a2 2 0 0 0 4 0v-6.998a2 2 0 0 0-.59-1.42L18 5" />
                                            <path d="M14 21V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v16" />
                                            <path d="M2 21h13" />
                                            <path d="M3 9h11" />
                                        </svg></span>
                                    <div>
                                        <dt class="text-xs text-muted">سوخت</dt>
                                        <dd class="mt-1 text-sm font-bold">بنزین</dd>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 rounded-xl border border-line p-4 transition hover:border-mint-400/60">
                                    <span
                                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M12 22a1 1 0 0 1 0-20 10 9 0 0 1 10 9 5 5 0 0 1-5 5h-2.25a1.75 1.75 0 0 0-1.4 2.8l.3.4a1.75 1.75 0 0 1-1.4 2.8z" />
                                            <circle cx="13.5" cy="6.5" r=".5" fill="currentColor" />
                                            <circle cx="17.5" cy="10.5" r=".5" fill="currentColor" />
                                            <circle cx="6.5" cy="12.5" r=".5" fill="currentColor" />
                                            <circle cx="8.5" cy="7.5" r=".5" fill="currentColor" />
                                        </svg></span>
                                    <div>
                                        <dt class="text-xs text-muted">رنگ بدنه</dt>
                                        <dd class="mt-1 text-sm font-bold">سفید</dd>
                                    </div>
                                </div>
                                <div
                                    class="flex items-center gap-3 rounded-xl border border-line p-4 transition hover:border-mint-400/60">
                                    <span
                                        class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                            <path d="M7 14h.01" />
                                            <path d="M17 14h.01" />
                                            <rect width="18" height="8" x="3" y="10" rx="2" />
                                            <path d="M5 18v2" />
                                            <path d="M19 18v2" />
                                        </svg></span>
                                    <div>
                                        <dt class="text-xs text-muted">نوع بدنه</dt>
                                        <dd class="mt-1 text-sm font-bold">هاچ‌بک</dd>
                                    </div>
                                </div>
                            </dl>
                        </section>

                        <section data-reveal class="card reveal p-6">
                            <h2 class="mb-4 text-lg font-black">توضیحات فروشنده</h2>
                            <p class="text-sm leading-8 text-muted">
                                خودرو بدون رنگ و بدون تصادف، تک‌برگ سند و بیمه کامل تا پایان سال. سرویس‌های دوره‌ای
                                در نمایندگی انجام شده و لاستیک‌ها نو هستند. بازدید در محل با هماهنگی قبلی.
                            </p>

                            <h2 class="mb-4 mt-8 text-lg font-black">امکانات</h2>
                            <ul class="grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-3">
                                <li class="flex items-center gap-2"><svg
                                        class="h-4 w-4 text-mint-600 dark:text-mint-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>سقف پانوراما</li>
                                <li class="flex items-center gap-2"><svg
                                        class="h-4 w-4 text-mint-600 dark:text-mint-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>دوربین دنده عقب</li>
                                <li class="flex items-center gap-2"><svg
                                        class="h-4 w-4 text-mint-600 dark:text-mint-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>کروز کنترل</li>
                                <li class="flex items-center gap-2"><svg
                                        class="h-4 w-4 text-mint-600 dark:text-mint-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>سنسور پارک</li>
                                <li class="flex items-center gap-2"><svg
                                        class="h-4 w-4 text-mint-600 dark:text-mint-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>صندلی گرم‌کن‌دار</li>
                                <li class="flex items-center gap-2"><svg
                                        class="h-4 w-4 text-mint-600 dark:text-mint-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>کیلس استارت</li>
                            </ul>
                        </section>
                    </div>

                    <aside class="space-y-5 lg:sticky lg:top-20">
                        <div data-reveal class="card reveal p-6">
                            <p class="text-xs text-muted">قیمت</p>
                            <p class="mt-2 text-2xl font-black">۱٬۱۵۰٬۰۰۰٬۰۰۰ <span
                                    class="text-sm font-bold text-muted">تومان</span></p>

                            <div class="my-5 flex items-center gap-3 border-y border-line py-5">
                                <span
                                    class="grid h-12 w-12 place-items-center rounded-full bg-gradient-to-br from-navy-500 to-plum-700 text-mint-300"><svg
                                        class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                    </svg></span>
                                <div>
                                    <p class="text-sm font-bold">علی محمدی</p>
                                    <p class="mt-1 flex items-center gap-1 text-xs text-muted"><svg
                                            class="h-3.5 w-3.5 text-mint-600 dark:text-mint-400"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76" />
                                            <path d="m16 9-5.5 5.5L8 12" />
                                        </svg>فروشنده تاییدشده</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <a href="tel:" class="btn btn-primary w-full"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" />
                                    </svg>نمایش شماره تماس</a>
                                <a href="#" class="btn btn-ghost w-full"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719" />
                                    </svg>گفتگو با فروشنده</a>
                            </div>
                        </div>

                        <div data-reveal
                            class="reveal rounded-2xl bg-gradient-to-bl from-navy-700 to-plum-700 p-6 text-white"
                            style="transition-delay: 120ms">
                            <h2 class="mb-4 flex items-center gap-2 font-bold"><svg class="h-5 w-5 text-mint-300"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>نکات خرید امن</h2>
                            <ul class="space-y-3 text-sm leading-7 text-white/80">
                                <li class="flex gap-2"><svg class="mt-1 h-4 w-4 shrink-0 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>قبل از معامله، خودرو را حضوری ببینید.</li>
                                <li class="flex gap-2"><svg class="mt-1 h-4 w-4 shrink-0 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>از کارشناسی معتبر کمک بگیرید.</li>
                                <li class="flex gap-2"><svg class="mt-1 h-4 w-4 shrink-0 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>پیش از انتقال سند، مبلغی پرداخت نکنید.</li>
                            </ul>
                        </div>
                    </aside>
                </div>

                <section class="pt-16">
                    <h2 data-reveal class="reveal mb-8 text-2xl font-black">خودروهای مشابه</h2>
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <div data-reveal class="reveal">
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
                                        class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">ویژه</span>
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
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8 2v3" />
                                                <path d="M16 2v3" />
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <path d="M3 9h18" />
                                            </svg>۲۰۱۸</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m12 14 4-4" />
                                                <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                            </svg>۶۴٬۰۰۰ کیلومتر</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>اصفهان</li>
                                    </ul>
                                    <p class="mt-4 border-t border-line pt-4 text-base font-black">۳٬۸۵۰٬۰۰۰٬۰۰۰ تومان
                                    </p>
                                </div>
                            </article>
                        </div>
                        <div data-reveal class="reveal">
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
                                        class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">صفر</span>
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
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8 2v3" />
                                                <path d="M16 2v3" />
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <path d="M3 9h18" />
                                            </svg>۱۴۰۳</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m12 14 4-4" />
                                                <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                            </svg>صفر کیلومتر</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>تهران</li>
                                    </ul>
                                    <p class="mt-4 border-t border-line pt-4 text-base font-black">۲٬۴۸۰٬۰۰۰٬۰۰۰ تومان
                                    </p>
                                </div>
                            </article>
                        </div>
                        <div data-reveal class="reveal">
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
                                        class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">کارشناسی‌شده</span>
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
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8 2v3" />
                                                <path d="M16 2v3" />
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <path d="M3 9h18" />
                                            </svg>۲۰۱۶</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m12 14 4-4" />
                                                <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                            </svg>۹۲٬۰۰۰ کیلومتر</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>شیراز</li>
                                    </ul>
                                    <p class="mt-4 border-t border-line pt-4 text-base font-black">۴٬۲۰۰٬۰۰۰٬۰۰۰ تومان
                                    </p>
                                </div>
                            </article>
                        </div>
                        <div data-reveal class="reveal">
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
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8 2v3" />
                                                <path d="M16 2v3" />
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <path d="M3 9h18" />
                                            </svg>۱۴۰۱</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m12 14 4-4" />
                                                <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                            </svg>۳۵٬۰۰۰ کیلومتر</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>مشهد</li>
                                    </ul>
                                    <p class="mt-4 border-t border-line pt-4 text-base font-black">۷۲۰٬۰۰۰٬۰۰۰ تومان</p>
                                </div>
                            </article>
                        </div>
                    </div>
                </section>
            </div>
@endsection
