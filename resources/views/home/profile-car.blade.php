@extends('home.master')

@section('title', 'آمار آگهی')
@section('account-href', 'profile.html')
@section('account-label', 'حساب کاربری')

@section('content')
            <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
    @include('home.partials.profile-sidebar', ['active' => 'profile-cars'])


                <div class="min-w-0 space-y-6">
                    <nav aria-label="مسیر صفحه" class="breadcrumb !mb-0">
                        <a href="profile-cars.html" class="hover:text-fg">آگهی‌های من</a>
                        <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        <span class="text-fg">پژو ۲۰۷ پانوراما</span>
                    </nav>

                    <section data-reveal class="card reveal flex flex-col gap-5 p-5 sm:flex-row sm:items-center">
                        <div
                            class="grid h-36 shrink-0 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300 sm:h-28 sm:w-48">
                            <svg class="w-4/5 max-w-56" viewBox="0 0 244 92" fill="none" aria-hidden="true">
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
                                <h1 class="text-xl font-black sm:text-2xl">پژو ۲۰۷ پانوراما</h1>
                                <span class="badge badge-active">فعال</span>
                            </div>
                            <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted">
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
                                            d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>تهران</li>
                            </ul>
                            <p class="mt-3 font-black">۱٬۱۵۰٬۰۰۰٬۰۰۰ تومان</p>
                        </div>
                        <div class="flex gap-2 sm:flex-col">
                            <a href="car.html" class="btn btn-ghost flex-1"><svg class="h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 3h6v6" />
                                    <path d="M10 14 21 3" />
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                </svg>مشاهده آگهی</a>
                            <a href="#" class="btn btn-primary flex-1"><svg class="h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                    <path d="m15 5 4 4" />
                                </svg>ویرایش</a>
                        </div>
                    </section>

                    <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
                        <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                            style="transition-delay: 0ms">
                            <span
                                class="icon-tile bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg></span>
                            <div>
                                <p class="text-xl font-black">۸۴۲</p>
                                <p class="mt-1 text-xs text-muted">بازدید کل</p>
                            </div>
                        </div>
                        <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                            style="transition-delay: 80ms">
                            <span class="icon-tile bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg class="h-5 w-5"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 7h6v6" />
                                    <path d="m22 7-8.5 8.5-5-5L2 17" />
                                </svg></span>
                            <div>
                                <p class="text-xl font-black">۸۶</p>
                                <p class="mt-1 text-xs text-muted">بازدید امروز</p>
                            </div>
                        </div>
                        <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                            style="transition-delay: 160ms">
                            <span
                                class="icon-tile bg-plum-500/10 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" />
                                </svg></span>
                            <div>
                                <p class="text-xl font-black">۳۷</p>
                                <p class="mt-1 text-xs text-muted">نمایش شماره تماس</p>
                            </div>
                        </div>
                        <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                            style="transition-delay: 240ms">
                            <span
                                class="icon-tile bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                </svg></span>
                            <div>
                                <p class="text-xl font-black">۲۱</p>
                                <p class="mt-1 text-xs text-muted">افزودن به علاقه‌مندی</p>
                            </div>
                        </div>
                    </div>

                    <section data-reveal class="card reveal p-6">
                        <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
                            <h2 class="text-lg font-black">بازدید ۷ روز گذشته</h2>
                            <p class="text-sm text-muted">مجموع: <span class="accent-text font-bold">۶۷۰</span> بازدید
                            </p>
                        </div>
                        <div role="img" aria-label="نمودار بازدید روزانه در هفته گذشته"
                            class="flex h-56 items-end gap-2 border-b border-line sm:gap-4">
                            <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۶۴</span>
                                <div class="w-full max-w-10 rounded-t-lg bg-gradient-to-t from-navy-500 to-plum-500 transition-all duration-300 group-hover:from-mint-600 group-hover:to-mint-400"
                                    style="height: 47%"></div>
                                <span class="text-xs text-muted">ش</span>
                            </div>
                            <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۹۲</span>
                                <div class="w-full max-w-10 rounded-t-lg bg-gradient-to-t from-navy-500 to-plum-500 transition-all duration-300 group-hover:from-mint-600 group-hover:to-mint-400"
                                    style="height: 68%"></div>
                                <span class="text-xs text-muted">ی</span>
                            </div>
                            <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۷۱</span>
                                <div class="w-full max-w-10 rounded-t-lg bg-gradient-to-t from-navy-500 to-plum-500 transition-all duration-300 group-hover:from-mint-600 group-hover:to-mint-400"
                                    style="height: 53%"></div>
                                <span class="text-xs text-muted">د</span>
                            </div>
                            <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۱۱۸</span>
                                <div class="w-full max-w-10 rounded-t-lg bg-gradient-to-t from-navy-500 to-plum-500 transition-all duration-300 group-hover:from-mint-600 group-hover:to-mint-400"
                                    style="height: 87%"></div>
                                <span class="text-xs text-muted">س</span>
                            </div>
                            <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۱۳۵</span>
                                <div class="w-full max-w-10 rounded-t-lg bg-gradient-to-t from-navy-500 to-plum-500 transition-all duration-300 group-hover:from-mint-600 group-hover:to-mint-400"
                                    style="height: 100%"></div>
                                <span class="text-xs text-muted">چ</span>
                            </div>
                            <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۱۰۴</span>
                                <div class="w-full max-w-10 rounded-t-lg bg-gradient-to-t from-navy-500 to-plum-500 transition-all duration-300 group-hover:from-mint-600 group-hover:to-mint-400"
                                    style="height: 77%"></div>
                                <span class="text-xs text-muted">پ</span>
                            </div>
                            <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <span class="text-xs font-bold opacity-0 transition group-hover:opacity-100">۸۶</span>
                                <div class="w-full max-w-10 rounded-t-lg bg-gradient-to-t from-navy-500 to-plum-500 transition-all duration-300 group-hover:from-mint-600 group-hover:to-mint-400"
                                    style="height: 64%"></div>
                                <span class="text-xs text-muted">ج</span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
@endsection
