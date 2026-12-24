@extends('admin.master')

@section('title', 'پنل مدیریت')
@section('heading', 'داشبورد')

@section('content')
    <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        <div data-reveal class="card card-hover reveal p-5" style="transition-delay: 0ms">
            <div class="flex items-center justify-between">
                <span class="icon-tile bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg class="h-5 w-5"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1" />
                        <path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4" />
                    </svg></span>
                <span class="badge badge-active"><svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 7h6v6" />
                        <path d="m22 7-8.5 8.5-5-5L2 17" />
                    </svg>+۱۲٪</span>
            </div>
            <p class="mt-4 text-2xl font-black">۴۸٫۲ میلیارد</p>
            <p class="mt-1 text-xs text-muted">فروش این ماه (تومان)</p>
        </div>
        <div data-reveal class="card card-hover reveal p-5" style="transition-delay: 80ms">
            <div class="flex items-center justify-between">
                <span class="icon-tile bg-sky-500/15 text-sky-600 dark:text-sky-400"><svg class="h-5 w-5"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                        <path d="M7 14h.01" />
                        <path d="M17 14h.01" />
                        <rect width="18" height="8" x="3" y="10" rx="2" />
                        <path d="M5 18v2" />
                        <path d="M19 18v2" />
                    </svg></span>
                <span class="badge badge-active"><svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 7h6v6" />
                        <path d="m22 7-8.5 8.5-5-5L2 17" />
                    </svg>+۴٪</span>
            </div>
            <p class="mt-4 text-2xl font-black">۱۲٬۴۸۰</p>
            <p class="mt-1 text-xs text-muted">آگهی فعال</p>
        </div>
        <div data-reveal class="card card-hover reveal p-5" style="transition-delay: 160ms">
            <div class="flex items-center justify-between">
                <span class="icon-tile bg-plum-500/15 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                        class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <line x1="19" x2="19" y1="8" y2="14" />
                        <line x1="22" x2="16" y1="11" y2="11" />
                    </svg></span>
                <span class="badge badge-active"><svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 7h6v6" />
                        <path d="m22 7-8.5 8.5-5-5L2 17" />
                    </svg>+۹٪</span>
            </div>
            <p class="mt-4 text-2xl font-black">۸۶۲</p>
            <p class="mt-1 text-xs text-muted">کاربر جدید</p>
        </div>
        <div data-reveal class="card card-hover reveal p-5" style="transition-delay: 240ms">
            <div class="flex items-center justify-between">
                <span class="icon-tile bg-amber-500/15 text-amber-600 dark:text-amber-400">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M5 22h14" />
                        <path d="M5 2h14" />
                        <path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22" />
                        <path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2" />
                    </svg>
                </span>
                <span class="badge badge-danger">
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M16 17h6v-6" />
                        <path d="m22 17-8.5-8.5-5 5L2 7" />
                    </svg>−۳٪
                </span>
            </div>
            <p class="mt-4 text-2xl font-black">۳۷</p>
            <p class="mt-1 text-xs text-muted">آگهی در انتظار تایید</p>
        </div>
    </div>

    @if (auth()->user()->isSuperAdmin())
        @php
            $chartColors = ['#6d5dfc', '#0f766e', '#f59e0b', '#38bdf8', '#f43f5e', '#8b5cf6', '#14b8a6', '#ec4899'];
            $replyTotal = array_sum(array_column($replyStats, 'count'));
            $accumulated = 0;
            $replySegments = [];
            foreach ($replyStats as $index => $row) {
                $start = $replyTotal > 0 ? ($accumulated / $replyTotal) * 360 : 0;
                $accumulated += $row['count'];
                $end = $replyTotal > 0 ? ($accumulated / $replyTotal) * 360 : 0;
                $replySegments[] = [
                    'name' => $row['name'],
                    'count' => $row['count'],
                    'percent' => $replyTotal > 0 ? round(($row['count'] / $replyTotal) * 100, 1) : 0,
                    'color' => $chartColors[$index % count($chartColors)],
                    'start' => $start,
                    'end' => $end,
                ];
            }
            $replyGradient = $replyTotal > 0
                ? 'conic-gradient(' . collect($replySegments)->map(fn ($segment) => "{$segment['color']} {$segment['start']}deg {$segment['end']}deg")->implode(', ') . ')'
                : 'conic-gradient(rgb(var(--line)) 0deg 360deg)';
        @endphp

        <section data-reveal class="card reveal p-6" data-admin-reply-chart>
            <h2 class="text-lg font-black">پاسخ‌های مدیران</h2>
            <p class="mb-5 mt-1 text-xs text-muted">تعداد پیام‌های پاسخ‌داده‌شده توسط هر مدیر</p>

            @if ($replyTotal > 0)
                <div class="flex flex-wrap items-center justify-center gap-8">
                    <div class="support-donut" style="background: {{ $replyGradient }}" role="img"
                        aria-label="نمودار تعداد پاسخ‌های هر مدیر">
                        <div class="support-donut__hole">
                            <p class="text-xl font-black">{{ number_format($replyTotal) }}</p>
                            <p class="text-xs text-muted">پاسخ</p>
                        </div>
                    </div>
                    <ul class="min-w-[14rem] space-y-3 text-sm">
                        @foreach ($replySegments as $segment)
                            <li class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $segment['color'] }}"></span>
                                <span class="font-bold">{{ $segment['name'] }}</span>
                                <span class="ms-auto font-bold">{{ number_format($segment['count']) }}</span>
                                <span class="w-12 text-xs text-muted">{{ $segment['percent'] }}٪</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="text-sm text-muted">هنوز پاسخی ثبت نشده است.</p>
            @endif
        </section>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <section data-reveal class="card reveal p-6 lg:col-span-2">
            <h2 class="text-lg font-black">فروش و آگهی‌ها</h2>
            <p class="mb-5 mt-1 text-xs text-muted">۱۲ ماه گذشته (میلیارد تومان)</p>
            <div class="mb-4 flex gap-5 text-xs"><span class="flex items-center gap-2"><span
                        class="h-1 w-6 rounded bg-mint-400"></span>فروش</span><span class="flex items-center gap-2"><span
                        class="h-1 w-6 rounded border-t-2 border-dashed border-plum-500"></span>آگهی جدید</span></div><svg
                viewBox="0 0 600 220" class="h-auto w-full" role="img"
                aria-label="نمودار فروش و آگهی‌های جدید در ۱۲ ماه گذشته">
                <defs>
                    <linearGradient id="salesFill" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0" stop-color="currentColor" stop-opacity=".35" />
                        <stop offset="1" stop-color="currentColor" stop-opacity="0" />
                    </linearGradient>
                </defs>
                <line x1="10" x2="590" y1="12" y2="12" stroke="currentColor"
                    stroke-dasharray="3 4" class="text-line" />
                <line x1="10" x2="590" y1="62" y2="62" stroke="currentColor"
                    stroke-dasharray="3 4" class="text-line" />
                <line x1="10" x2="590" y1="114" y2="114" stroke="currentColor"
                    stroke-dasharray="3 4" class="text-line" />
                <line x1="10" x2="590" y1="190" y2="190" stroke="currentColor"
                    stroke-dasharray="3 4" class="text-line" />
                <path
                    d="M590.0,139.1 L537.3,122.2 L484.5,127.8 L431.8,102.4 L379.1,110.9 L326.4,88.3 L273.6,96.8 L220.9,74.2 L168.2,82.6 L115.5,57.2 L62.7,65.7 L10.0,43.1 L10.0,190 L590.0,190 Z"
                    fill="url(#salesFill)" class="text-mint-400" />
                <path
                    d="M590.0,139.1 L537.3,122.2 L484.5,127.8 L431.8,102.4 L379.1,110.9 L326.4,88.3 L273.6,96.8 L220.9,74.2 L168.2,82.6 L115.5,57.2 L62.7,65.7 L10.0,43.1"
                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"
                    class="text-mint-400" />
                <path
                    d="M590.0,105.2 L537.3,93.9 L484.5,74.2 L431.8,82.6 L379.1,60.0 L326.4,65.7 L273.6,43.1 L220.9,51.6 L168.2,26.1 L115.5,34.6 L62.7,12.0 L10.0,20.5"
                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"
                    stroke-dasharray="6 5" class="text-plum-500" />
                <circle cx="590.0" cy="139.1" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>فروردین: ۱۸ میلیارد</title>
                </circle>
                <circle cx="537.3" cy="122.2" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>اردیبهشت: ۲۴ میلیارد</title>
                </circle>
                <circle cx="484.5" cy="127.8" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>خرداد: ۲۲ میلیارد</title>
                </circle>
                <circle cx="431.8" cy="102.4" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>تیر: ۳۱ میلیارد</title>
                </circle>
                <circle cx="379.1" cy="110.9" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>مرداد: ۲۸ میلیارد</title>
                </circle>
                <circle cx="326.4" cy="88.3" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>شهریور: ۳۶ میلیارد</title>
                </circle>
                <circle cx="273.6" cy="96.8" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>مهر: ۳۳ میلیارد</title>
                </circle>
                <circle cx="220.9" cy="74.2" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>آبان: ۴۱ میلیارد</title>
                </circle>
                <circle cx="168.2" cy="82.6" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>آذر: ۳۸ میلیارد</title>
                </circle>
                <circle cx="115.5" cy="57.2" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>دی: ۴۷ میلیارد</title>
                </circle>
                <circle cx="62.7" cy="65.7" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>بهمن: ۴۴ میلیارد</title>
                </circle>
                <circle cx="10.0" cy="43.1" r="3.5"
                    class="fill-current text-mint-400 transition [transform-box:fill-box] origin-center hover:scale-[2]">
                    <title>اسفند: ۵۲ میلیارد</title>
                </circle><text x="590.0" y="212" text-anchor="middle" class="fill-current text-muted"
                    font-size="10">فروردین</text><text x="484.5" y="212" text-anchor="middle"
                    class="fill-current text-muted" font-size="10">خرداد</text><text x="379.1" y="212"
                    text-anchor="middle" class="fill-current text-muted" font-size="10">مرداد</text><text x="273.6"
                    y="212" text-anchor="middle" class="fill-current text-muted" font-size="10">مهر</text><text x="168.2"
                    y="212" text-anchor="middle" class="fill-current text-muted" font-size="10">آذر</text><text x="62.7"
                    y="212" text-anchor="middle" class="fill-current text-muted" font-size="10">بهمن</text>
            </svg>
        </section>
        <section data-reveal class="card reveal p-6 ">
            <h2 class="text-lg font-black">سهم برندها</h2>
            <p class="mb-5 mt-1 text-xs text-muted">بر اساس آگهی‌های فعال</p>
            <div class="relative mx-auto h-44 w-44">
                <svg viewBox="0 0 42 42" class="h-full w-full -rotate-0" role="img"
                    aria-label="سهم برندها از آگهی‌ها">
                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="currentColor"
                        stroke-width="5" class="text-line" />
                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="currentColor"
                        stroke-width="5" stroke-dasharray="37 63" stroke-dashoffset="25"
                        class="text-sky-500 transition hover:opacity-80">
                        <title>پژو: ۳۸٪</title>
                    </circle>
                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="currentColor"
                        stroke-width="5" stroke-dasharray="23 77" stroke-dashoffset="-13"
                        class="text-mint-400 transition hover:opacity-80">
                        <title>هیوندای: ۲۴٪</title>
                    </circle>
                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="currentColor"
                        stroke-width="5" stroke-dasharray="17 83" stroke-dashoffset="-37"
                        class="text-plum-500 transition hover:opacity-80">
                        <title>کیا: ۱۸٪</title>
                    </circle>
                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="currentColor"
                        stroke-width="5" stroke-dasharray="11 89" stroke-dashoffset="-55"
                        class="text-amber-500 transition hover:opacity-80">
                        <title>تویوتا: ۱۲٪</title>
                    </circle>
                    <circle cx="21" cy="21" r="15.9155" fill="none" stroke="currentColor"
                        stroke-width="5" stroke-dasharray="7 93" stroke-dashoffset="-67"
                        class="text-rose-500 transition hover:opacity-80">
                        <title>سایر: ۸٪</title>
                    </circle>
                </svg>
                <div class="absolute inset-0 grid place-content-center text-center">
                    <p class="text-xl font-black">۱۲٬۴۸۰</p>
                    <p class="text-xs text-muted">آگهی</p>
                </div>
            </div>
            <ul class="mt-6 space-y-3 text-sm">
                <li class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-sky-500"></span>پژو<span
                        class="ms-auto font-bold">۳۸٪</span></li>
                <li class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-mint-400"></span>هیوندای<span
                        class="ms-auto font-bold">۲۴٪</span></li>
                <li class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-plum-500"></span>کیا<span
                        class="ms-auto font-bold">۱۸٪</span></li>
                <li class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>تویوتا<span
                        class="ms-auto font-bold">۱۲٪</span></li>
                <li class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>سایر<span
                        class="ms-auto font-bold">۸٪</span></li>
            </ul>
        </section>
    </div>

    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">آخرین آگهی‌ها</h2>
                <p class="mt-1 text-xs text-muted">مدیریت آگهی‌های ثبت‌شده</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <label class="relative"><span class="sr-only">جستجو</span>
                    <input type="search" placeholder="جستجو…" class="input w-48 py-2.5 pe-10">
                    <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-muted"><svg
                            class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m21 21-4.34-4.34" />
                            <circle cx="11" cy="11" r="8" />
                        </svg></span>
                </label>
                <a href="#" class="btn btn-primary py-2.5"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>خودروی جدید</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">خودرو</th>
                        <th scope="col" class="th">فروشنده</th>
                        <th scope="col" class="th">قیمت</th>
                        <th scope="col" class="th">وضعیت</th>
                        <th scope="col" class="th">تاریخ ثبت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-sky-500/15 text-sky-600 dark:text-sky-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">پژو ۲۰۷ پانوراما</span></div>
                        </td>
                        <td class="td">علی محمدی</td>
                        <td class="td"><span class="font-bold">۱٬۱۵۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-active">فعال</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۵</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
                                    class="action-btn action-delete"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">هیوندای توسان</span></div>
                        </td>
                        <td class="td">سارا کریمی</td>
                        <td class="td"><span class="font-bold">۳٬۸۵۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-pending">در انتظار</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۴</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
                                    class="action-btn action-delete"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-plum-500/15 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">چری تیگو ۸ پرو</span></div>
                        </td>
                        <td class="td">رضا احمدی</td>
                        <td class="td"><span class="font-bold">۲٬۴۸۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-active">فعال</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۳</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
                                    class="action-btn action-delete"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-amber-500/15 text-amber-600 dark:text-amber-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">تویوتا کمری</span></div>
                        </td>
                        <td class="td">مریم حسینی</td>
                        <td class="td"><span class="font-bold">۴٬۲۰۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-sold">فروخته‌شده</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۱</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
                                    class="action-btn action-delete"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-sky-500/15 text-sky-600 dark:text-sky-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">سمند سورن پلاس</span></div>
                        </td>
                        <td class="td">حسین رضایی</td>
                        <td class="td"><span class="font-bold">۷۲۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-danger">رد شده</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۰</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
                                    class="action-btn action-delete"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">کیا سراتو</span></div>
                        </td>
                        <td class="td">نگار موسوی</td>
                        <td class="td"><span class="font-bold">۲٬۶۵۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-active">فعال</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۱۹</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
                                    class="action-btn action-delete"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
            <p class="text-xs text-muted">نمایش ۱ تا ۶ از ۴۸ آگهی</p>
            <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                    aria-label="صفحه قبل"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg></a>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                    aria-current="page">۱</a>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۲</a>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۳</a>
                <span class="px-1 text-muted">…</span>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۸</a>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                    aria-label="صفحه بعد"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg></a>
            </nav>
        </div>
    </section>

    <div class="grid items-start gap-6 xl:grid-cols-3">
        <section data-reveal class="card reveal p-6 ">
            <h2 class="text-lg font-black">بازدید هفتگی</h2>
            <p class="mb-5 mt-1 text-xs text-muted">۷ روز گذشته</p>
            <div role="img" aria-label="نمودار بازدید روزانه" class="flex h-52 items-end gap-2 border-b border-line">
                <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۶۴</span>
                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-sky-500 to-navy-500 transition duration-300 group-hover:-translate-y-1 group-hover:brightness-110"
                        style="height: 47%"></div>
                    <span class="text-xs text-muted">ش</span>
                </div>
                <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۹۲</span>
                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-mint-600 to-mint-400 transition duration-300 group-hover:-translate-y-1 group-hover:brightness-110"
                        style="height: 68%"></div>
                    <span class="text-xs text-muted">ی</span>
                </div>
                <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۷۱</span>
                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-plum-700 to-plum-500 transition duration-300 group-hover:-translate-y-1 group-hover:brightness-110"
                        style="height: 53%"></div>
                    <span class="text-xs text-muted">د</span>
                </div>
                <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۱۱۸</span>
                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-amber-500 to-rose-500 transition duration-300 group-hover:-translate-y-1 group-hover:brightness-110"
                        style="height: 87%"></div>
                    <span class="text-xs text-muted">س</span>
                </div>
                <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۱۳۵</span>
                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-sky-500 to-navy-500 transition duration-300 group-hover:-translate-y-1 group-hover:brightness-110"
                        style="height: 100%"></div>
                    <span class="text-xs text-muted">چ</span>
                </div>
                <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۱۰۴</span>
                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-mint-600 to-mint-400 transition duration-300 group-hover:-translate-y-1 group-hover:brightness-110"
                        style="height: 77%"></div>
                    <span class="text-xs text-muted">پ</span>
                </div>
                <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                    <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۸۶</span>
                    <div class="w-full max-w-9 rounded-t-lg bg-gradient-to-t from-plum-700 to-plum-500 transition duration-300 group-hover:-translate-y-1 group-hover:brightness-110"
                        style="height: 64%"></div>
                    <span class="text-xs text-muted">ج</span>
                </div>
            </div>
        </section>
        <div class="xl:col-span-2">
            <section data-reveal class="card reveal overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 p-5">
                    <div>
                        <h2 class="text-lg font-black">کاربران</h2>
                        <p class="mt-1 text-xs text-muted">آخرین کاربران ثبت‌نام‌شده</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <label class="relative"><span class="sr-only">جستجو</span>
                            <input type="search" placeholder="جستجو…" class="input w-48 py-2.5 pe-10">
                            <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-muted"><svg
                                    class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m21 21-4.34-4.34" />
                                    <circle cx="11" cy="11" r="8" />
                                </svg></span>
                        </label>
                        <a href="#" class="btn btn-primary py-2.5"><svg class="h-4 w-4"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            </svg>کاربر جدید</a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[40rem] text-sm">
                        <thead class="bg-bg text-xs text-muted">
                            <tr>
                                <th scope="col" class="th">کاربر</th>
                                <th scope="col" class="th">شهر</th>
                                <th scope="col" class="th">آگهی‌ها</th>
                                <th scope="col" class="th">وضعیت</th>
                                <th scope="col" class="th text-center">عملیات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr class="transition-colors hover:bg-bg/70">
                                <td class="td">
                                    <div class="flex items-center gap-3"><span
                                            class="icon-tile h-9 w-9 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                                class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg></span>
                                        <div>
                                            <p class="font-bold">علی محمدی</p>
                                            <p class="mt-0.5 text-xs text-muted" dir="ltr">۰۹۱۲ ۳۴۵ ۶۷۸۹</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="td">تهران</td>
                                <td class="td">۳</td>
                                <td class="td"><span class="badge badge-active">فعال</span></td>
                                <td class="td">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="#" title="مشاهده" aria-label="مشاهده"
                                            class="action-btn action-view"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg></a>
                                        <a href="#" title="ویرایش" aria-label="ویرایش"
                                            class="action-btn action-edit"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                                <path d="m15 5 4 4" />
                                            </svg></a>
                                        <button type="button" title="حذف" aria-label="حذف"
                                            class="action-btn action-delete"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="transition-colors hover:bg-bg/70">
                                <td class="td">
                                    <div class="flex items-center gap-3"><span
                                            class="icon-tile h-9 w-9 bg-plum-500/15 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                                                class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg></span>
                                        <div>
                                            <p class="font-bold">سارا کریمی</p>
                                            <p class="mt-0.5 text-xs text-muted" dir="ltr">۰۹۳۵ ۱۲۳ ۴۵۶۷</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="td">اصفهان</td>
                                <td class="td">۱</td>
                                <td class="td"><span class="badge badge-active">فعال</span></td>
                                <td class="td">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="#" title="مشاهده" aria-label="مشاهده"
                                            class="action-btn action-view"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg></a>
                                        <a href="#" title="ویرایش" aria-label="ویرایش"
                                            class="action-btn action-edit"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                                <path d="m15 5 4 4" />
                                            </svg></a>
                                        <button type="button" title="حذف" aria-label="حذف"
                                            class="action-btn action-delete"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="transition-colors hover:bg-bg/70">
                                <td class="td">
                                    <div class="flex items-center gap-3"><span
                                            class="icon-tile h-9 w-9 bg-amber-500/15 text-amber-600 dark:text-amber-400"><svg
                                                class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg></span>
                                        <div>
                                            <p class="font-bold">رضا احمدی</p>
                                            <p class="mt-0.5 text-xs text-muted" dir="ltr">۰۹۱۹ ۸۷۶ ۵۴۳۲</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="td">شیراز</td>
                                <td class="td">۵</td>
                                <td class="td"><span class="badge badge-active">فعال</span></td>
                                <td class="td">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="#" title="مشاهده" aria-label="مشاهده"
                                            class="action-btn action-view"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg></a>
                                        <a href="#" title="ویرایش" aria-label="ویرایش"
                                            class="action-btn action-edit"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                                <path d="m15 5 4 4" />
                                            </svg></a>
                                        <button type="button" title="حذف" aria-label="حذف"
                                            class="action-btn action-delete"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="transition-colors hover:bg-bg/70">
                                <td class="td">
                                    <div class="flex items-center gap-3"><span
                                            class="icon-tile h-9 w-9 bg-sky-500/15 text-sky-600 dark:text-sky-400"><svg
                                                class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg></span>
                                        <div>
                                            <p class="font-bold">مریم حسینی</p>
                                            <p class="mt-0.5 text-xs text-muted" dir="ltr">۰۹۱۱ ۲۲۲ ۳۳۳۳</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="td">مشهد</td>
                                <td class="td">۰</td>
                                <td class="td"><span class="badge badge-pending">تایید نشده</span></td>
                                <td class="td">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="#" title="مشاهده" aria-label="مشاهده"
                                            class="action-btn action-view"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg></a>
                                        <a href="#" title="ویرایش" aria-label="ویرایش"
                                            class="action-btn action-edit"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                                <path d="m15 5 4 4" />
                                            </svg></a>
                                        <button type="button" title="حذف" aria-label="حذف"
                                            class="action-btn action-delete"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg></button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="transition-colors hover:bg-bg/70">
                                <td class="td">
                                    <div class="flex items-center gap-3"><span
                                            class="icon-tile h-9 w-9 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                                class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg></span>
                                        <div>
                                            <p class="font-bold">حسین رضایی</p>
                                            <p class="mt-0.5 text-xs text-muted" dir="ltr">۰۹۳۶ ۴۴۴ ۵۵۵۵</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="td">تبریز</td>
                                <td class="td">۲</td>
                                <td class="td"><span class="badge badge-danger">مسدود</span></td>
                                <td class="td">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="#" title="مشاهده" aria-label="مشاهده"
                                            class="action-btn action-view"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg></a>
                                        <a href="#" title="ویرایش" aria-label="ویرایش"
                                            class="action-btn action-edit"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                                <path d="m15 5 4 4" />
                                            </svg></a>
                                        <button type="button" title="حذف" aria-label="حذف"
                                            class="action-btn action-delete"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
                    <p class="text-xs text-muted">نمایش ۱ تا ۵ از ۸۶۲ کاربر</p>
                    <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                        <a href="#"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            aria-label="صفحه قبل"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m9 18 6-6-6-6" />
                            </svg></a>
                        <a href="#"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            aria-current="page">۱</a>
                        <a href="#"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۲</a>
                        <a href="#"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۳</a>
                        <span class="px-1 text-muted">…</span>
                        <a href="#"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۸</a>
                        <a href="#"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            aria-label="صفحه بعد"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m15 18-6-6 6-6" />
                            </svg></a>
                    </nav>
                </div>
            </section>
        </div>
    </div>
@endsection
