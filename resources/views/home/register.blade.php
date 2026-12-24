@extends('home.master')

@section('title', 'ثبت‌نام')

@section('content')

            <div class="container-site grid min-h-[calc(100vh-4rem)] place-items-center py-10">
                <div data-reveal class="card reveal grid w-full max-w-4xl overflow-hidden lg:grid-cols-2">
                    <div class="p-6 sm:p-10">
                        <h1 class="text-2xl font-black">ساخت حساب کاربری</h1>
                        <p class="mt-3 text-sm leading-7 text-muted">چند ثانیه وقت بگذار و به هزاران آگهی خودرو دسترسی
                            پیدا کن.</p>

                        <!-- After a successful submit the user continues to the code step on the login page. -->
                        <form method="POST" action="#" class="mt-8 space-y-5">
                            <label class="block">
                                <span class="mb-2 block text-xs font-bold text-muted">نام و نام خانوادگی</span>
                                <input type="text" name="name" autocomplete="name" required
                                    placeholder="مثلاً علی محمدی" class="input">
                            </label>

                            <label class="block">
                                <span class="mb-2 block text-xs font-bold text-muted">شماره موبایل</span>
                                <input type="tel" name="phone" dir="ltr" inputmode="numeric" autocomplete="tel" required
                                    pattern="09[0-9]{9}" maxlength="11" placeholder="09123456789"
                                    class="input text-center text-base tracking-widest">
                            </label>

                            <label class="flex items-start gap-2 text-sm leading-6 text-muted">
                                <input type="checkbox" name="terms" required class="checkbox mt-1">
                                <span><a href="#" class="accent-text font-bold hover:underline">قوانین و مقررات</a>
                                    ماشین‌بان را می‌پذیرم.</span>
                            </label>

                            <button type="submit" class="btn btn-primary w-full py-3">ثبت‌نام و دریافت کد</button>
                        </form>

                        <p class="mt-6 text-center text-sm text-muted">
                            قبلاً ثبت‌نام کرده‌ای؟ <a href="{{ route('login') }}"
                                class="accent-text font-bold hover:underline">وارد شو</a>
                        </p>
                    </div>

                    <div class="auth-panel">
                        <div class="relative">
                            <p class="text-xs font-bold text-amber-300">ماشین‌بان</p>
                            <h2 class="mt-2 text-2xl font-black leading-10">به <span class="text-mint-300">ماشین‌بان</span>
                                خوش آمدی</h2>
                            <ul class="mt-6 space-y-3 text-sm text-white/80">
                                <li class="flex items-center gap-2"><svg class="h-4 w-4 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>ثبت رایگان آگهی خودرو و موتورسیکلت</li>
                                <li class="flex items-center gap-2"><svg class="h-4 w-4 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>ذخیره وسیله‌های مورد علاقه</li>
                                <li class="flex items-center gap-2"><svg class="h-4 w-4 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>گفتگوی مستقیم با فروشنده</li>
                            </ul>
                        </div>
                        <div class="auth-panel__svg">
                            @include('home.partials.car-icon', ['class' => 'w-full', 'uid' => 'register'])
                        </div>
                    </div>
                </div>
            </div>
@endsection
