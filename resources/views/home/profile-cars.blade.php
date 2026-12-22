@extends('home.master')

@section('title', 'آگهی‌های من')
@section('account-href', 'profile.html')
@section('account-label', 'حساب کاربری')

@section('content')
            <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
    @include('home.partials.profile-sidebar', ['active' => 'profile-cars'])


                <div class="min-w-0 space-y-6">
                    <div data-reveal class="reveal flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-black sm:text-3xl">آگهی‌های من</h1>
                            <p class="mt-2 text-sm text-muted"><span class="accent-text font-bold">۳</span> آگهی ثبت
                                کرده‌ای</p>
                        </div>
                        <a href="profile-car-create.html" class="btn btn-primary"><svg class="h-4 w-4"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            </svg>ثبت آگهی جدید</a>
                    </div>

                    <div class="space-y-4">
                        <article data-reveal
                            class="card card-hover reveal group flex flex-col gap-4 p-4 sm:flex-row sm:items-center"
                            style="transition-delay: 0ms">
                            <div
                                class="grid h-32 shrink-0 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300 sm:h-24 sm:w-40">
                                <svg class="w-4/5 max-w-48 transition-transform duration-500 group-hover:scale-110"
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
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-bold">پژو ۲۰۷ پانوراما</h2>
                                    <span class="badge badge-active">فعال</span>
                                </div>
                                <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted">
                                    <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>۱۴۰۲</li>
                                    <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>۱۸٬۰۰۰ کیلومتر</li>
                                    <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>۸۴۲ بازدید</li>
                                </ul>
                                <p class="mt-3 font-black">۱٬۱۵۰٬۰۰۰٬۰۰۰ تومان</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="profile-car.html" class="btn btn-ghost flex-1 sm:flex-none"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M16 7h6v6" />
                                        <path d="m22 7-8.5 8.5-5-5L2 17" />
                                    </svg>آمار</a>
                                <a href="#" aria-label="ویرایش آگهی"
                                    class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" aria-label="حذف آگهی"
                                    class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400 hover:!border-plum-500 hover:!text-plum-500"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </article>
                        <article data-reveal
                            class="card card-hover reveal group flex flex-col gap-4 p-4 sm:flex-row sm:items-center"
                            style="transition-delay: 80ms">
                            <div
                                class="grid h-32 shrink-0 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-plum-900 to-plum-500 text-mint-300 sm:h-24 sm:w-40">
                                <svg class="w-4/5 max-w-48 transition-transform duration-500 group-hover:scale-110"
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
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-bold">کیا سراتو</h2>
                                    <span class="badge badge-pending">در انتظار تایید</span>
                                </div>
                                <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted">
                                    <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M8 2v3" />
                                            <path d="M16 2v3" />
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                        </svg>۲۰۱۷</li>
                                    <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m12 14 4-4" />
                                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                        </svg>۷۸٬۰۰۰ کیلومتر</li>
                                    <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>۰ بازدید</li>
                                </ul>
                                <p class="mt-3 font-black">۲٬۶۵۰٬۰۰۰٬۰۰۰ تومان</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="profile-car.html" class="btn btn-ghost flex-1 sm:flex-none"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M16 7h6v6" />
                                        <path d="m22 7-8.5 8.5-5-5L2 17" />
                                    </svg>آمار</a>
                                <a href="#" aria-label="ویرایش آگهی"
                                    class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" aria-label="حذف آگهی"
                                    class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400 hover:!border-plum-500 hover:!text-plum-500"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </article>
                        <article data-reveal
                            class="card card-hover reveal group flex flex-col gap-4 p-4 sm:flex-row sm:items-center"
                            style="transition-delay: 160ms">
                            <div
                                class="grid h-32 shrink-0 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-navy-900 to-plum-700 text-mint-400 sm:h-24 sm:w-40">
                                <svg class="w-4/5 max-w-48 transition-transform duration-500 group-hover:scale-110"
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
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-bold">سمند سورن پلاس</h2>
                                    <span class="badge badge-sold">فروخته‌شده</span>
                                </div>
                                <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted">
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
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>۳۹۸ بازدید</li>
                                </ul>
                                <p class="mt-3 font-black">۷۲۰٬۰۰۰٬۰۰۰ تومان</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="profile-car.html" class="btn btn-ghost flex-1 sm:flex-none"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M16 7h6v6" />
                                        <path d="m22 7-8.5 8.5-5-5L2 17" />
                                    </svg>آمار</a>
                                <a href="#" aria-label="ویرایش آگهی"
                                    class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" aria-label="حذف آگهی"
                                    class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400 hover:!border-plum-500 hover:!text-plum-500"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
@endsection
