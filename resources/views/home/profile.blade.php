@extends('home.master')

@section('title', 'حساب کاربری')
@section('account-href', 'profile.html')
@section('account-label', 'حساب کاربری')

@section('content')
            <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
    @include('home.partials.profile-sidebar', ['active' => 'profile'])


                <div class="min-w-0 space-y-6">
                    <div data-reveal
                        class="reveal relative overflow-hidden rounded-2xl bg-gradient-to-bl from-navy-900 via-navy-700 to-plum-900 p-6 text-white sm:p-8">
                        <div aria-hidden="true"
                            class="absolute -left-10 -top-16 h-48 w-48 animate-float rounded-full bg-mint-400/20 blur-3xl">
                        </div>
                        <p class="relative text-sm text-white/70">خوش آمدی 👋</p>
                        <h1 class="relative mt-2 text-2xl font-black sm:text-3xl">علی محمدی</h1>
                        <p class="relative mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-white/80">
                            <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-mint-300"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" />
                                </svg><bdi dir="ltr">۰۹۱۲ ۳۴۵ ۶۷۸۹</bdi></span>
                            <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-mint-300"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M8 2v3" />
                                    <path d="M16 2v3" />
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <path d="M3 9h18" />
                                </svg>عضویت از فروردین ۱۴۰۳</span>
                            <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-mint-300"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76" />
                                    <path d="m16 9-5.5 5.5L8 12" />
                                </svg>حساب تاییدشده</span>
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
                        <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                            style="transition-delay: 0ms">
                            <span
                                class="icon-tile bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                    <path d="M7 14h.01" />
                                    <path d="M17 14h.01" />
                                    <rect width="18" height="8" x="3" y="10" rx="2" />
                                    <path d="M5 18v2" />
                                    <path d="M19 18v2" />
                                </svg></span>
                            <div>
                                <p class="text-xl font-black">۳</p>
                                <p class="mt-1 text-xs text-muted">آگهی‌های من</p>
                            </div>
                        </div>
                        <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                            style="transition-delay: 80ms">
                            <span class="icon-tile bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg class="h-5 w-5"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg></span>
                            <div>
                                <p class="text-xl font-black">۱٬۲۴۰</p>
                                <p class="mt-1 text-xs text-muted">بازدید کل</p>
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
                                        d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                </svg></span>
                            <div>
                                <p class="text-xl font-black">۱۲</p>
                                <p class="mt-1 text-xs text-muted">علاقه‌مندی‌ها</p>
                            </div>
                        </div>
                        <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                            style="transition-delay: 240ms">
                            <span
                                class="icon-tile bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg></span>
                            <div>
                                <p class="text-xl font-black">۱</p>
                                <p class="mt-1 text-xs text-muted">فروخته‌شده</p>
                            </div>
                        </div>
                    </div>

                    <section data-reveal class="card reveal p-6">
                        <h2 class="mb-6 text-lg font-black">اطلاعات کاربری</h2>

                        <form method="POST" action="#" class="grid gap-5 sm:grid-cols-2">
                            <label class="block">
                                <span class="mb-2 block text-xs font-bold text-muted">نام و نام خانوادگی</span>
                                <input type="text" name="name" value="علی محمدی" autocomplete="name" required
                                    class="input">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-xs font-bold text-muted">شماره موبایل</span>
                                <input type="tel" name="phone" value="09123456789" dir="ltr" readonly
                                    class="input cursor-not-allowed text-center tracking-widest opacity-70">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-xs font-bold text-muted">ایمیل (اختیاری)</span>
                                <input type="email" name="email" dir="ltr" autocomplete="email"
                                    placeholder="you@example.com" class="input">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-xs font-bold text-muted">شهر</span>
                                <select name="city" class="field">
                                    <option>تهران</option>
                                    <option>اصفهان</option>
                                    <option>شیراز</option>
                                    <option>مشهد</option>
                                    <option>تبریز</option>
                                </select>
                            </label>

                            <div class="sm:col-span-2">
                                <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
@endsection
