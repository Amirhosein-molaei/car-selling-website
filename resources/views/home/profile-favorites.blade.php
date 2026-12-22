@extends('home.master')

@section('title', 'علاقه‌مندی‌ها')
@section('account-href', 'profile.html')
@section('account-label', 'حساب کاربری')

@section('content')
            <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
    @include('home.partials.profile-sidebar', ['active' => 'profile-favorites'])


                <div class="min-w-0 space-y-6">
                    <div data-reveal class="reveal flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-black sm:text-3xl">علاقه‌مندی‌ها</h1>
                            <p class="mt-2 text-sm text-muted"><span class="accent-text font-bold">۵</span> خودرو را
                                پسندیده‌ای</p>
                        </div>
                        <a href="cars.html" class="btn btn-ghost"><svg class="h-4 w-4"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m21 21-4.34-4.34" />
                                <circle cx="11" cy="11" r="8" />
                            </svg>جستجوی خودرو</a>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        <div data-reveal class="reveal" style="transition-delay: 0ms">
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
                                    <button type="button" aria-pressed="true" aria-label="حذف از علاقه‌مندی‌ها"
                                        class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-white text-plum-700 shadow transition hover:scale-110 hover:bg-plum-700 hover:text-white">
                                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-4">
                                    <h2
                                        class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                        <a href="car.html" class="after:absolute after:inset-0">هیوندای توسان</a>
                                    </h2>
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
                        <div data-reveal class="reveal" style="transition-delay: 80ms">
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
                                    <button type="button" aria-pressed="true" aria-label="حذف از علاقه‌مندی‌ها"
                                        class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-white text-plum-700 shadow transition hover:scale-110 hover:bg-plum-700 hover:text-white">
                                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-4">
                                    <h2
                                        class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                        <a href="car.html" class="after:absolute after:inset-0">چری تیگو ۸ پرو</a>
                                    </h2>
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
                        <div data-reveal class="reveal" style="transition-delay: 160ms">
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
                                    <button type="button" aria-pressed="true" aria-label="حذف از علاقه‌مندی‌ها"
                                        class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-white text-plum-700 shadow transition hover:scale-110 hover:bg-plum-700 hover:text-white">
                                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-4">
                                    <h2
                                        class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                        <a href="car.html" class="after:absolute after:inset-0">تویوتا کمری</a>
                                    </h2>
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
                        <div data-reveal class="reveal" style="transition-delay: 0ms">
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
                                        class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">صفر</span>
                                    <button type="button" aria-pressed="true" aria-label="حذف از علاقه‌مندی‌ها"
                                        class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-white text-plum-700 shadow transition hover:scale-110 hover:bg-plum-700 hover:text-white">
                                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-4">
                                    <h2
                                        class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                        <a href="car.html" class="after:absolute after:inset-0">جک اس ۵</a>
                                    </h2>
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
                                            </svg>کرج</li>
                                    </ul>
                                    <p class="mt-4 border-t border-line pt-4 text-base font-black">۱٬۶۹۰٬۰۰۰٬۰۰۰ تومان
                                    </p>
                                </div>
                            </article>
                        </div>
                        <div data-reveal class="reveal" style="transition-delay: 80ms">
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
                                    <button type="button" aria-pressed="true" aria-label="حذف از علاقه‌مندی‌ها"
                                        class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-white text-plum-700 shadow transition hover:scale-110 hover:bg-plum-700 hover:text-white">
                                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-4">
                                    <h2
                                        class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                        <a href="car.html" class="after:absolute after:inset-0">رنو ساندرو استپ‌وی</a>
                                    </h2>
                                    <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8 2v3" />
                                                <path d="M16 2v3" />
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <path d="M3 9h18" />
                                            </svg>۱۳۹۸</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m12 14 4-4" />
                                                <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                            </svg>۱۱۰٬۰۰۰ کیلومتر</li>
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                <circle cx="12" cy="10" r="3" />
                                            </svg>رشت</li>
                                    </ul>
                                    <p class="mt-4 border-t border-line pt-4 text-base font-black">۱٬۰۵۰٬۰۰۰٬۰۰۰ تومان
                                    </p>
                                </div>
                            </article>
                        </div>
                    </div>

                    <!-- Empty state: show this block instead of the grid when the user has no favorites. -->
                    <div class="card hidden flex-col items-center gap-4 p-12 text-center">
                        <span class="icon-tile bg-plum-500/10 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                                class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path
                                    d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                            </svg></span>
                        <p class="font-bold">هنوز خودرویی را نپسندیده‌ای</p>
                        <p class="text-sm text-muted">با زدن روی قلب هر آگهی، آن را اینجا ذخیره کن.</p>
                        <a href="cars.html" class="btn btn-primary">مشاهده آگهی‌ها</a>
                    </div>
                </div>
            </div>
@endsection
