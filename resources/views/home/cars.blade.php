@extends('home.master')

@section('title', 'خرید خودرو')

@push('scripts')
        <script src="{{ asset('js/toggle.js') }}" defer></script>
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
                    <span class="text-fg">خرید خودرو</span>
                </nav>

                <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-black sm:text-3xl">خرید خودرو</h1>
                        <p class="mt-2 text-sm text-muted"><span class="accent-text font-bold">۴۸٬۲۱۰</span> آگهی پیدا
                            شد</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" data-toggle="#filters" aria-expanded="false" aria-controls="filters"
                            class="btn btn-ghost lg:hidden">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M10 5H3" />
                                <path d="M12 19H3" />
                                <path d="M14 3v4" />
                                <path d="M16 17v4" />
                                <path d="M21 12h-9" />
                                <path d="M21 19h-5" />
                                <path d="M21 5h-7" />
                                <path d="M8 10v4" />
                                <path d="M8 12H3" />
                            </svg>
                            فیلترها
                        </button>
                        <label class="flex items-center gap-2 text-sm text-muted">
                            <span class="hidden sm:inline">مرتب‌سازی:</span>
                            <select name="sort" form="filters" class="field w-44 py-2.5">
                                <option>جدیدترین</option>
                                <option>ارزان‌ترین</option>
                                <option>گران‌ترین</option>
                                <option>کم‌کارکردترین</option>
                            </select>
                        </label>
                    </div>
                </div>

                <div class="grid items-start gap-6 lg:grid-cols-[18rem_1fr]">
                    <form id="filters" method="GET" action="cars.html"
                        class="card hidden space-y-6 p-5 lg:sticky lg:top-20 lg:block">
                        <fieldset>
                            <legend class="filter-title">برند و مدل</legend>
                            <div class="space-y-3">
                                <select name="brand" class="field">
                                    <option value="">همه برندها</option>
                                    <option>پژو</option>
                                    <option>سمند</option>
                                    <option>تویوتا</option>
                                    <option>هیوندای</option>
                                    <option>کیا</option>
                                    <option>رنو</option>
                                    <option>چری</option>
                                    <option>جک</option>
                                </select>
                                <select name="model" class="field">
                                    <option value="">همه مدل‌ها</option>
                                    <option>۲۰۶</option>
                                    <option>۲۰۷</option>
                                    <option>پارس</option>
                                    <option>۴۰۵</option>
                                </select>
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="filter-title">قیمت (تومان)</legend>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="text" inputmode="numeric" name="min_price" placeholder="از"
                                    aria-label="حداقل قیمت" class="input">
                                <input type="text" inputmode="numeric" name="max_price" placeholder="تا"
                                    aria-label="حداکثر قیمت" class="input">
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="filter-title">سال ساخت</legend>
                            <div class="grid grid-cols-2 gap-3">
                                <select name="min_year" aria-label="از سال" class="field">
                                    <option value="">از</option>
                                    <option>۱۴۰۳</option>
                                    <option>۱۴۰۲</option>
                                    <option>۱۴۰۱</option>
                                    <option>۱۴۰۰</option>
                                    <option>۱۳۹۹</option>
                                    <option>۱۳۹۸</option>
                                    <option>۱۳۹۷</option>
                                    <option>۱۳۹۶</option>
                                    <option>۱۳۹۵</option>
                                    <option>۱۳۹۴</option>
                                    <option>۱۳۹۳</option>
                                    <option>۱۳۹۲</option>
                                    <option>۱۳۹۱</option>
                                    <option>۱۳۹۰</option>
                                </select>
                                <select name="max_year" aria-label="تا سال" class="field">
                                    <option value="">تا</option>
                                    <option>۱۴۰۳</option>
                                    <option>۱۴۰۲</option>
                                    <option>۱۴۰۱</option>
                                    <option>۱۴۰۰</option>
                                    <option>۱۳۹۹</option>
                                    <option>۱۳۹۸</option>
                                    <option>۱۳۹۷</option>
                                    <option>۱۳۹۶</option>
                                    <option>۱۳۹۵</option>
                                    <option>۱۳۹۴</option>
                                    <option>۱۳۹۳</option>
                                    <option>۱۳۹۲</option>
                                    <option>۱۳۹۱</option>
                                    <option>۱۳۹۰</option>
                                </select>
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="filter-title">کارکرد</legend>
                            <select name="max_mileage" class="field">
                                <option value="">همه</option>
                                <option>صفر کیلومتر</option>
                                <option>تا ۲۰ هزار کیلومتر</option>
                                <option>تا ۵۰ هزار کیلومتر</option>
                                <option>تا ۱۰۰ هزار کیلومتر</option>
                            </select>
                        </fieldset>

                        <fieldset>
                            <legend class="filter-title">رنگ بدنه</legend>
                            <div class="flex flex-wrap gap-3">
                                <label title="سفید"><input type="checkbox" name="color[]" value="white"
                                        class="peer sr-only"><span class="swatch"
                                        style="background: #ffffff"></span><span class="sr-only">سفید</span></label>
                                <label title="مشکی"><input type="checkbox" name="color[]" value="black"
                                        class="peer sr-only"><span class="swatch"
                                        style="background: #111827"></span><span class="sr-only">مشکی</span></label>
                                <label title="نقره‌ای"><input type="checkbox" name="color[]" value="silver"
                                        class="peer sr-only"><span class="swatch"
                                        style="background: #c0c5ce"></span><span class="sr-only">نقره‌ای</span></label>
                                <label title="خاکستری"><input type="checkbox" name="color[]" value="gray"
                                        class="peer sr-only"><span class="swatch"
                                        style="background: #6b7280"></span><span class="sr-only">خاکستری</span></label>
                                <label title="آبی"><input type="checkbox" name="color[]" value="blue"
                                        class="peer sr-only"><span class="swatch"
                                        style="background: #2a4699"></span><span class="sr-only">آبی</span></label>
                                <label title="قرمز"><input type="checkbox" name="color[]" value="red"
                                        class="peer sr-only"><span class="swatch"
                                        style="background: #b91c1c"></span><span class="sr-only">قرمز</span></label>
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="filter-title">نوع بدنه</legend>
                            <div class="flex flex-wrap gap-2">
                                <label><input type="checkbox" name="body[]" value="سدان" class="peer sr-only"><span
                                        class="chip">سدان</span></label>
                                <label><input type="checkbox" name="body[]" value="شاسی‌بلند" class="peer sr-only"><span
                                        class="chip">شاسی‌بلند</span></label>
                                <label><input type="checkbox" name="body[]" value="هاچ‌بک" class="peer sr-only"><span
                                        class="chip">هاچ‌بک</span></label>
                                <label><input type="checkbox" name="body[]" value="کوپه" class="peer sr-only"><span
                                        class="chip">کوپه</span></label>
                                <label><input type="checkbox" name="body[]" value="وانت" class="peer sr-only"><span
                                        class="chip">وانت</span></label>
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend class="filter-title">گیربکس</legend>
                            <div class="flex flex-wrap gap-2">
                                <label><input type="radio" name="gearbox" value="همه" class="peer sr-only" checked><span
                                        class="chip">همه</span></label>
                                <label><input type="radio" name="gearbox" value="اتوماتیک" class="peer sr-only"><span
                                        class="chip">اتوماتیک</span></label>
                                <label><input type="radio" name="gearbox" value="دنده‌ای" class="peer sr-only"><span
                                        class="chip">دنده‌ای</span></label>
                            </div>
                        </fieldset>

                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="inspected" value="1" class="checkbox">
                            فقط خودروهای کارشناسی‌شده
                        </label>

                        <div class="flex gap-2 border-t border-line pt-5">
                            <button type="submit" class="btn btn-primary flex-1">اعمال فیلتر</button>
                            <button type="reset" class="btn btn-ghost">حذف</button>
                        </div>
                    </form>

                    <div>
                        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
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
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۱٬۱۵۰٬۰۰۰٬۰۰۰
                                            تومان</p>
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
                                        <span
                                            class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">ویژه</span>
                                        <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                            class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۳٬۸۵۰٬۰۰۰٬۰۰۰
                                            تومان</p>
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
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۲٬۴۸۰٬۰۰۰٬۰۰۰
                                            تومان</p>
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
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۴٬۲۰۰٬۰۰۰٬۰۰۰
                                            تومان</p>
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
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۷۲۰٬۰۰۰٬۰۰۰ تومان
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
                                            class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">ویژه</span>
                                        <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                            class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                                        d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                    <circle cx="12" cy="10" r="3" />
                                                </svg>تبریز</li>
                                        </ul>
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۲٬۶۵۰٬۰۰۰٬۰۰۰
                                            تومان</p>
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
                                            class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">صفر</span>
                                        <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                            class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۱٬۶۹۰٬۰۰۰٬۰۰۰
                                            تومان</p>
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
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="p-4">
                                        <h3
                                            class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                            <a href="car.html" class="after:absolute after:inset-0">رنو ساندرو
                                                استپ‌وی</a>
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
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۱٬۰۵۰٬۰۰۰٬۰۰۰
                                            تومان</p>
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
                                            class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">کارشناسی‌شده</span>
                                        <button type="button" aria-label="افزودن به علاقه‌مندی‌ها"
                                            class="absolute left-3 top-3 z-10 grid h-9 w-9 place-items-center rounded-full bg-black/25 text-white backdrop-blur transition hover:scale-110 hover:bg-white hover:text-plum-700">
                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="p-4">
                                        <h3
                                            class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                            <a href="car.html" class="after:absolute after:inset-0">پژو ۲۰۶ تیپ ۵</a>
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
                                                </svg>۱۴۰۰</li>
                                            <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m12 14 4-4" />
                                                    <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                                </svg>۵۲٬۰۰۰ کیلومتر</li>
                                            <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path
                                                        d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                    <circle cx="12" cy="10" r="3" />
                                                </svg>قم</li>
                                        </ul>
                                        <p class="mt-4 border-t border-line pt-4 text-base font-black">۸۹۰٬۰۰۰٬۰۰۰ تومان
                                        </p>
                                    </div>
                                </article>
                            </div>
                        </div>

                        <nav aria-label="صفحه‌بندی" class="mt-10 flex flex-wrap items-center justify-center gap-2">
                            <a href="#"
                                class="grid h-10 min-w-10 place-items-center rounded-xl border border-line px-3 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                                aria-label="صفحه قبل"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg></a>
                            <a href="#"
                                class="grid h-10 min-w-10 place-items-center rounded-xl border border-line px-3 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                                aria-current="page">۱</a>
                            <a href="#"
                                class="grid h-10 min-w-10 place-items-center rounded-xl border border-line px-3 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۲</a>
                            <a href="#"
                                class="grid h-10 min-w-10 place-items-center rounded-xl border border-line px-3 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۳</a>
                            <span class="px-1 text-muted">…</span>
                            <a href="#"
                                class="grid h-10 min-w-10 place-items-center rounded-xl border border-line px-3 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۱۲</a>
                            <a href="#"
                                class="grid h-10 min-w-10 place-items-center rounded-xl border border-line px-3 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                                aria-label="صفحه بعد"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg></a>
                        </nav>
                    </div>
                </div>
            </div>
@endsection
