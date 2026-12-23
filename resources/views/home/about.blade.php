@extends('home.master')

@section('title', 'درباره ما')

@section('content')
            <sectionRevert 
                class="relative overflow-hidden bg-gradient-to-bl from-navy-900 via-navy-700 to-plum-900 text-white">
                <div aria-hidden="true"
                    class="absolute -top-24 right-1/4 h-72 w-72 animate-float rounded-full bg-mint-400/20 blur-3xl">
                </div>
                <div aria-hidden="true"
                    class="absolute -bottom-32 left-10 h-96 w-96 animate-float rounded-full bg-plum-500/40 blur-3xl [animation-delay:-3s]">
                </div>
                <div class="container-site relative grid items-center gap-10 py-16 lg:grid-cols-2 lg:py-24">
                    <div data-reveal class="reveal">
                        <p class="mb-4 text-sm font-bold text-mint-300">درباره ما</p>
                        <h1 class="text-3xl font-black leading-[1.5] sm:text-4xl sm:leading-[1.5]">خرید و فروش خودرو را
                            <span class="text-mint-300">ساده و مطمئن</span> کرده‌ایم</h1>
                        <p class="mt-6 max-w-lg leading-8 text-white/70">ماشین‌بان بستری آنلاین است که خریداران و
                            فروشندگان خودرو را در سراسر ایران به هم می‌رساند؛ بدون واسطه‌های اضافه و با اطلاعات شفاف.
                        </p>
                    </div>
                    <div data-reveal class="reveal hidden lg:block" style="transition-delay: 150ms">
                        <svg class="w-full max-w-md animate-float text-mint-300 drop-shadow-2xl" viewBox="0 0 244 92"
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
            </section>

            <section class="container-site grid items-center gap-10 py-16 lg:grid-cols-2">
                <div data-reveal class="reveal">
                    <p class="accent-text mb-2 text-sm font-bold">داستان ما</p>
                    <h2 class="text-2xl font-black sm:text-3xl">از یک مشکل ساده شروع شد</h2>
                </div>
                <div data-reveal class="reveal space-y-4 text-sm leading-8 text-muted" style="transition-delay: 120ms">
                    <p>پیدا کردن خودروی مناسب همیشه زمان‌بر و پر از ابهام بود: آگهی‌های پراکنده، قیمت‌های نامعلوم و ترس
                        از معامله‌ای ناامن. ماشین‌بان را ساختیم تا همه این‌ها را در یک جا کنار هم بگذاریم.</p>
                    <p>اینجا می‌توانید هزاران خودروی صفر و کارکرده را جستجو و مقایسه کنید، آگهی خودتان را در چند دقیقه
                        ثبت کنید و مستقیم با طرف مقابل گفتگو کنید.</p>
                </div>
            </section>

            <section class="container-site pb-16">
                <div data-reveal class="reveal mb-10">
                    <p class="accent-text mb-2 text-sm font-bold">ارزش‌های ما</p>
                    <h2 class="text-2xl font-black sm:text-3xl">آنچه برایمان مهم است</h2>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div data-reveal class="reveal" style="transition-delay: 0ms">
                        <div class="card card-hover group h-full p-6">
                            <span
                                class="icon-tile mb-5 transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg></span>
                            <h3 class="mb-2 font-bold">اعتماد</h3>
                            <p class="text-sm leading-7 text-muted">آگهی‌ها پیش از انتشار بررسی می‌شوند و خودروهای
                                کارشناسی‌شده نشان ویژه دارند.</p>
                        </div>
                    </div>
                    <div data-reveal class="reveal" style="transition-delay: 100ms">
                        <div class="card card-hover group h-full p-6">
                            <span
                                class="icon-tile mb-5 transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg></span>
                            <h3 class="mb-2 font-bold">شفافیت</h3>
                            <p class="text-sm leading-7 text-muted">قیمت، کارکرد و مشخصات فنی بدون پنهان‌کاری و در یک
                                نگاه نمایش داده می‌شود.</p>
                        </div>
                    </div>
                    <div data-reveal class="reveal" style="transition-delay: 200ms">
                        <div class="card card-hover group h-full p-6">
                            <span
                                class="icon-tile mb-5 transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 bg-plum-500/10 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M15.914 4a1.5 1.5 0 0 0-2.474-1.561l-9 9A1.5 1.5 0 0 0 5.5 14h4.002a.5.5 0 0 1 .471.666L8.086 20a1.5 1.5 0 0 0 2.475 1.56l9-9A1.5 1.5 0 0 0 18.5 10h-3.997a.5.5 0 0 1-.472-.667z" />
                                </svg></span>
                            <h3 class="mb-2 font-bold">سرعت</h3>
                            <p class="text-sm leading-7 text-muted">ثبت آگهی در چند دقیقه و پیدا کردن خودروی دلخواه در
                                چند ثانیه.</p>
                        </div>
                    </div>
                    <div data-reveal class="reveal" style="transition-delay: 300ms">
                        <div class="card card-hover group h-full p-6">
                            <span
                                class="icon-tile mb-5 transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110 bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white"><svg
                                    class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M3 11h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zm0 0a9 9 0 1 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2z" />
                                    <path d="M21 16v2a4 4 0 0 1-4 4h-5" />
                                </svg></span>
                            <h3 class="mb-2 font-bold">پشتیبانی</h3>
                            <p class="text-sm leading-7 text-muted">تیم پشتیبانی ما در تمام مراحل خرید و فروش کنار
                                شماست.</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="container-site pb-16">
                <div
                    class="grid grid-cols-2 gap-8 rounded-3xl bg-gradient-to-l from-navy-700 to-plum-700 px-6 py-12 text-white shadow-xl shadow-plum-900/20 lg:grid-cols-4">
                    <div class="text-center">
                        <p class="text-3xl font-black text-mint-300 sm:text-4xl"><span
                                data-count-to="48000">۴۸٬۰۰۰</span>+</p>
                        <p class="mt-2 text-sm text-white/70">آگهی فعال</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-mint-300 sm:text-4xl"><span
                                data-count-to="1200">۱٬۲۰۰</span>+</p>
                        <p class="mt-2 text-sm text-white/70">نمایشگاه معتبر</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-mint-300 sm:text-4xl"><span data-count-to="31">۳۱</span></p>
                        <p class="mt-2 text-sm text-white/70">استان تحت پوشش</p>
                    </div>
                    <div class="text-center">
                        <p class="text-3xl font-black text-mint-300 sm:text-4xl"><span data-count-to="96">۹۶</span>٪</p>
                        <p class="mt-2 text-sm text-white/70">رضایت کاربران</p>
                    </div>
                </div>
            </section>

            <section class="container-site pb-16">
                <div data-reveal class="reveal mb-10">
                    <p class="accent-text mb-2 text-sm font-bold">چطور کار می‌کند؟</p>
                    <h2 class="text-2xl font-black sm:text-3xl">در سه قدم به خودروی بعدی‌ات برس</h2>
                </div>
                <ol class="grid gap-5 md:grid-cols-3">
                    <li data-reveal class="reveal" style="transition-delay: 0ms">
                        <div class="card card-hover group relative h-full overflow-hidden p-6">
                            <span
                                class="absolute -top-3 left-3 text-8xl font-black text-plum-500/15 transition-colors duration-300 group-hover:text-mint-400/25 dark:text-plum-500/25">۱</span>
                            <h3 class="relative mb-2 font-bold">جستجو و مقایسه</h3>
                            <p class="relative text-sm leading-7 text-muted">با فیلترهای قیمت، رنگ، سال و برند، خودروی
                                مناسب را پیدا کن.</p>
                        </div>
                    </li>
                    <li data-reveal class="reveal" style="transition-delay: 120ms">
                        <div class="card card-hover group relative h-full overflow-hidden p-6">
                            <span
                                class="absolute -top-3 left-3 text-8xl font-black text-plum-500/15 transition-colors duration-300 group-hover:text-mint-400/25 dark:text-plum-500/25">۲</span>
                            <h3 class="relative mb-2 font-bold">گفتگو با فروشنده</h3>
                            <p class="relative text-sm leading-7 text-muted">مستقیم با فروشنده تماس بگیر و برای بازدید
                                هماهنگ کن.</p>
                        </div>
                    </li>
                    <li data-reveal class="reveal" style="transition-delay: 240ms">
                        <div class="card card-hover group relative h-full overflow-hidden p-6">
                            <span
                                class="absolute -top-3 left-3 text-8xl font-black text-plum-500/15 transition-colors duration-300 group-hover:text-mint-400/25 dark:text-plum-500/25">۳</span>
                            <h3 class="relative mb-2 font-bold">معامله امن</h3>
                            <p class="relative text-sm leading-7 text-muted">پس از بازدید و کارشناسی، با خیال راحت
                                معامله را نهایی کن.</p>
                        </div>
                    </li>
                </ol>
            </section>

            <section class="container-site pb-20">
                <div data-reveal
                    class="reveal flex flex-col items-center gap-5 rounded-3xl border border-line bg-surface px-6 py-12 text-center">
                    <h2 class="text-2xl font-black">آماده‌ای شروع کنیم؟</h2>
                    <p class="max-w-md text-sm leading-7 text-muted">همین حالا خودروی دلخواهت را پیدا کن یا آگهی خودت را
                        ثبت کن.</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <a href="cars.html" class="btn btn-primary"><svg class="h-4 w-4"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m21 21-4.34-4.34" />
                                <circle cx="11" cy="11" r="8" />
                            </svg>مشاهده آگهی‌ها</a>
                        <a href="register.html" class="btn btn-ghost">ساخت حساب کاربری</a>
                    </div>
                </div>
            </section>
@endsection
