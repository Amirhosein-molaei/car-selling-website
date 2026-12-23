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

                    <div
                        class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-bl from-navy-900 via-navy-700 to-plum-900 p-10 text-white lg:flex">
                        <div aria-hidden="true"
                            class="absolute -left-16 -top-16 h-56 w-56 animate-float rounded-full bg-mint-400/20 blur-3xl">
                        </div>
                        <div aria-hidden="true"
                            class="absolute -bottom-20 right-0 h-64 w-64 animate-float rounded-full bg-plum-500/40 blur-3xl [animation-delay:-3s]">
                        </div>
                        <div class="relative">
                            <h2 class="text-2xl font-black leading-10">به <span class="text-mint-300">ماشین‌بان</span>
                                خوش آمدی</h2>
                            <ul class="mt-6 space-y-3 text-sm text-white/80">
                                <li class="flex items-center gap-2"><svg class="h-4 w-4 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>ثبت رایگان آگهی</li>
                                <li class="flex items-center gap-2"><svg class="h-4 w-4 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>ذخیره خودروهای مورد علاقه</li>
                                <li class="flex items-center gap-2"><svg class="h-4 w-4 text-mint-300"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>گفتگوی مستقیم با فروشنده</li>
                            </ul>
                        </div>
                        <svg class="relative w-full animate-float text-mint-300 drop-shadow-2xl" viewBox="0 0 244 92"
                            fill="none" aria-hidden="true">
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
                </div>
            </div>
@endsection
