@extends('home.master')

@section('title', 'خرید و فروش خودرو و موتورسیکلت')

@section('content')
    @php
        $brands = ['پژو', 'سمند', 'تویوتا', 'هیوندای', 'کیا', 'بنز', 'بی‌ام‌و', 'رنو', 'چری', 'ام‌وی‌ام', 'جک', 'نیسان'];
    @endphp

    {{-- Hero --}}
    <section class="hero" data-hero>
        <div class="hero__bg" aria-hidden="true"></div>
        <div class="hero__overlay" aria-hidden="true"></div>
        <div class="hero__glow hero__glow--a" aria-hidden="true"></div>
        <div class="hero__glow hero__glow--b" aria-hidden="true"></div>
        <div class="speed-lines" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
        </div>

        <div class="container-site hero__inner">
            <div class="hero__content">
                <span class="hero__badge">بیش از ۴۸ هزار آگهی فعال خودرو و موتورسیکلت</span>
                <h1 class="hero__title">
                    وسیله‌ی بعدی‌ات را
                    <span class="hero__title-accent">هوشمندانه پیدا کن</span>
                </h1>
                <p class="hero__text">
                    از میان هزاران خودروی صفر و کارکرده و موتورسیکلت‌های محبوب جستجو کن، قیمت‌ها را مقایسه کن
                    و با خیال راحت معامله کن.
                </p>
                <div class="hero__actions">
                    <a href="{{ route('home.cars') }}" class="btn btn-primary">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m21 21-4.34-4.34" />
                            <circle cx="11" cy="11" r="8" />
                        </svg>
                        مشاهده خودروها
                    </a>
                    <a href="{{ route('home.motorcycles') }}" class="btn-glass">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="5.5" cy="17.5" r="3.5" />
                            <circle cx="18.5" cy="17.5" r="3.5" />
                            <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" />
                            <path d="M5.5 17.5 8 9l3 6h5l2.5 2.5" />
                            <path d="M11 9h4l2-3h2" />
                        </svg>
                        بازار موتورسیکلت
                    </a>
                </div>
                <div class="hero__trust">
                    <span class="hero__trust-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76" />
                            <path d="m16 9-5.5 5.5L8 12" />
                        </svg>
                        آگهی‌های بررسی‌شده
                    </span>
                    <span class="hero__trust-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        معامله امن
                    </span>
                    <span class="hero__trust-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M16 7h6v6" />
                            <path d="m22 7-8.5 8.5-5-5L2 17" />
                        </svg>
                        قیمت شفاف بازار
                    </span>
                </div>
            </div>

            <div class="hero__stage" data-hero-layer="1.2">
                <div class="hero__stage-card">
                    <div class="hero__float hero__float--a">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76" />
                            <path d="m16 9-5.5 5.5L8 12" />
                        </svg>
                        کارشناسی‌شده
                    </div>
                    <div class="hero__float hero__float--b">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M12 2v20" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                        بهترین قیمت
                    </div>
                    <div class="hero__float hero__float--c">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                        معامله امن
                    </div>
                    <div class="hero__car" data-hero-layer="0.6">
                        @include('home.partials.car-icon', ['class' => 'w-full', 'uid' => 'hero'])
                    </div>
                    <span class="hero__hint">
                        <span>● خودروهای صفر</span>
                        <span>● کارکرده</span>
                        <span>● موتورسیکلت</span>
                    </span>
                </div>
            </div>
        </div>
        <div class="road-strip" aria-hidden="true"></div>
    </section>

    {{-- Search panel --}}
    <div class="container-site">
        <div data-reveal class="reveal search-panel">
            <div class="search-panel__head">
                <div class="search-tabs" role="tablist" aria-label="نوع وسیله">
                    <a href="{{ route('home.cars') }}" class="search-tab is-active">خودرو</a>
                    <a href="{{ route('home.motorcycles') }}" class="search-tab">موتورسیکلت</a>
                    <a href="{{ route('home') }}#featured" class="search-tab">همه آگهی‌ها</a>
                </div>
                <span class="text-xs font-bold text-muted">جستجوی سریع در بازار</span>
            </div>
            <form method="GET" action="{{ route('home.cars') }}" class="search-panel__grid">
                <label>
                    <span class="search-panel__label">برند</span>
                    <select name="brand" class="field">
                        <option value="">همه برندها</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand }}">{{ $brand }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    <span class="search-panel__label">نوع بدنه</span>
                    <select name="body" class="field">
                        <option value="">همه بدنه‌ها</option>
                        <option value="سدان">سدان</option>
                        <option value="شاسی‌بلند">شاسی‌بلند</option>
                        <option value="هاچ‌بک">هاچ‌بک</option>
                        <option value="کوپه">کوپه</option>
                        <option value="وانت">وانت</option>
                    </select>
                </label>
                <label>
                    <span class="search-panel__label">سقف قیمت</span>
                    <select name="max_price" class="field">
                        <option value="">بدون محدودیت</option>
                        <option value="500000000">تا ۵۰۰ میلیون</option>
                        <option value="1000000000">تا ۱ میلیارد</option>
                        <option value="2000000000">تا ۲ میلیارد</option>
                        <option value="5000000000">تا ۵ میلیارد</option>
                    </select>
                </label>
                <button type="submit" class="btn btn-primary h-[46px] px-8">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m21 21-4.34-4.34" />
                        <circle cx="11" cy="11" r="8" />
                    </svg>
                    جستجو
                </button>
            </form>
        </div>
    </div>

    {{-- Brand ticker --}}
    <section aria-label="برندها" class="ticker">
        <div class="ticker__track">
            @foreach ([1, 2] as $round)
                @foreach (array_merge($brands, ['هوندا', 'یاماها', 'سوزوکی', 'کاوازاکی']) as $brand)
                    <a href="{{ route('home.cars') }}" class="ticker__item"
                        @if ($round === 2) aria-hidden="true" tabindex="-1" @endif>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                        {{ $brand }}
                    </a>
                @endforeach
            @endforeach
        </div>
    </section>

    {{-- Vehicle categories --}}
    <section class="container-site section--tight">
        <div class="vehicle-cats">
            <a href="{{ route('home.cars') }}" class="cat-card">
                <span class="cat-card__icon">
                    @include('home.partials.car-icon', ['class' => 'w-full', 'uid' => 'catcar'])
                </span>
                <span class="cat-card__body">
                    <strong>خودروها</strong>
                    <span>سدان، شاسی‌بلند، هاچ‌بک و کوپه</span>
                </span>
            </a>
            <a href="{{ route('home.motorcycles') }}" class="cat-card" style="--cat-glow: rgba(245, 158, 11, 0.22);">
                <span class="cat-card__icon">
                    @include('home.partials.motorcycle-icon', ['class' => 'w-full', 'uid' => 'catmoto'])
                </span>
                <span class="cat-card__body">
                    <strong>موتورسیکلت‌ها</strong>
                    <span>اسپرت، استریت، آفرود و اسکوتر</span>
                </span>
            </a>
            <a href="{{ auth()->check() ? route('dashboard.car-create') : route('login') }}" class="cat-card"
                style="--cat-glow: rgba(13, 190, 140, 0.22);">
                <span class="cat-card__icon">
                    <svg class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M12 3v18" />
                        <path d="M3 12h18" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                </span>
                <span class="cat-card__body">
                    <strong>ثبت آگهی رایگان</strong>
                    <span>وسیله‌ات را در چند دقیقه بفروش</span>
                </span>
            </a>
        </div>
    </section>

    {{-- Services --}}
    <section id="services" class="container-site section">
        <div data-reveal class="reveal section-head">
            <div>
                <p class="eyebrow">خدمات ماشین‌بان</p>
                <h2 class="section-title">هر آنچه برای یک معامله مطمئن نیاز داری</h2>
                <p class="section-sub">از جستجو و مقایسه تا کارشناسی و قیمت‌گذاری، همه در یک مسیر.</p>
            </div>
        </div>

        <div class="service-grid">
            <a href="{{ route('home.cars') }}" data-reveal data-spotlight class="reveal service-card">
                <span class="service-card__icon tone-violet">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m21 21-4.34-4.34" />
                        <circle cx="11" cy="11" r="8" />
                    </svg>
                </span>
                <h3 class="service-card__title">جستجوی هوشمند</h3>
                <p class="service-card__text">فیلتر برند، مدل، نوع بدنه و سقف قیمت برای پیدا کردن سریع وسیله مناسب.</p>
            </a>
            <a href="{{ route('home.motorcycles') }}" data-reveal data-spotlight class="reveal service-card"
                style="transition-delay: 80ms">
                <span class="service-card__icon tone-amber">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="5.5" cy="17.5" r="3.5" />
                        <circle cx="18.5" cy="17.5" r="3.5" />
                        <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" />
                        <path d="M5.5 17.5 8 9l3 6h5l2.5 2.5" />
                        <path d="M11 9h4l2-3h2" />
                    </svg>
                </span>
                <h3 class="service-card__title">بازار موتورسیکلت</h3>
                <p class="service-card__text">موتورسیکلت‌های اسپرت، استریت، آفرود و اسکوتر را در یک صفحه ببین.</p>
            </a>
            <a href="{{ route('home') }}#sell" data-reveal data-spotlight class="reveal service-card"
                style="transition-delay: 160ms">
                <span class="service-card__icon tone-teal">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </span>
                <h3 class="service-card__title">آگهی مطمئن</h3>
                <p class="service-card__text">هر آگهی پیش از نمایش بررسی می‌شود تا اطلاعات شفاف و واقعی ببینی.</p>
            </a>
            <a href="{{ route('home') }}#about" data-reveal data-spotlight class="reveal service-card"
                style="transition-delay: 240ms">
                <span class="service-card__icon tone-sky">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M12 2v20" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </span>
                <h3 class="service-card__title">قیمت روز بازار</h3>
                <p class="service-card__text">قیمت خودروهای صفر و کارکرده را ببین و با آگاهی تصمیم بگیر.</p>
            </a>
        </div>
    </section>

    {{-- Featured cars --}}
    <section id="featured" class="container-site section" data-car-filter>
        <div data-reveal class="reveal section-head">
            <div>
                <p class="eyebrow">تازه‌ترین‌ها</p>
                <h2 class="section-title">آگهی‌های ویژه خودرو</h2>
                <p class="section-sub">خودروهای تاییدشده و آماده معامله.</p>
            </div>

            <div role="tablist" class="search-tabs">
                <button type="button" role="tab" data-filter="all" aria-selected="true"
                    class="search-tab is-active">همه</button>
                <button type="button" role="tab" data-filter="new" aria-selected="false"
                    class="search-tab">صفر کیلومتر</button>
                <button type="button" role="tab" data-filter="used" aria-selected="false"
                    class="search-tab">کارکرده</button>
            </div>
        </div>

        @if ($featuredPosts->isNotEmpty())
            <div class="post-grid post-grid--4">
                @foreach ($featuredPosts as $post)
                    @include('home.partials.post-card', ['post' => $post, 'favoriteIds' => $favoriteIds])
                @endforeach
            </div>
        @else
            <div class="empty-state">
                @include('home.partials.car-icon', ['class' => 'w-56 opacity-80', 'uid' => 'empty'])
                <p class="font-bold">هنوز آگهی تاییدشده‌ای وجود ندارد</p>
                <p class="text-sm text-muted">به زودی آگهی‌های خودرو اینجا نمایش داده می‌شوند.</p>
                <a href="{{ route('home') }}#sell" class="btn btn-primary">ثبت آگهی</a>
            </div>
        @endif

        <div data-reveal class="reveal mt-10 text-center">
            <a href="{{ route('home.cars') }}" class="btn btn-ghost group">
                مشاهده همه خودروها
                <svg class="h-4 w-4 transition-transform group-hover:-translate-x-1"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="m12 19-7-7 7-7" />
                    <path d="M19 12H5" />
                </svg>
            </a>
        </div>
    </section>

    {{-- Motorcycles band --}}
    <section class="container-site section--tight">
        <div data-reveal class="reveal motorcycle-band">
            <div class="motorcycle-band__bg" aria-hidden="true"></div>
            <div class="motorcycle-band__content">
                <div>
                    <p class="eyebrow !text-amber-300">بازار دوچرخ</p>
                    <h2 class="motorcycle-band__title">موتورسیکلت‌های محبوب، یک صفحه جدا</h2>
                    <p class="motorcycle-band__text">
                        از موتورهای اسپرت و استریت تا آفرود و اسکوتر؛ آگهی‌های موتورسیکلت را با فیلترهای مخصوص
                        خودشان ببین و مقایسه کن.
                    </p>
                    <div class="motorcycle-band__chips">
                        <span>اسپرت</span>
                        <span>استریت</span>
                        <span>آفرود</span>
                        <span>کروزر</span>
                        <span>اسکوتر</span>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('home.motorcycles') }}" class="btn btn-primary">مشاهده موتورسیکلت‌ها</a>
                        <a href="{{ auth()->check() ? route('dashboard.car-create') : route('login') }}" class="btn-glass">ثبت
                            آگهی موتورسیکلت</a>
                    </div>
                </div>
                <div class="motorcycle-band__icon">
                    @include('home.partials.motorcycle-icon', ['class' => 'w-full', 'uid' => 'band'])
                </div>
            </div>
        </div>
    </section>

    {{-- Latest motorcycles --}}
    @if ($motorcyclePosts->isNotEmpty())
        <section class="container-site section--tight">
            <div data-reveal class="reveal section-head">
                <div>
                    <p class="eyebrow">تازه‌های دوچرخ</p>
                    <h2 class="section-title">جدیدترین موتورسیکلت‌ها</h2>
                </div>
                <a href="{{ route('home.motorcycles') }}" class="section-link">
                    همه موتورسیکلت‌ها
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                </a>
            </div>
            <div class="post-grid post-grid--4">
                @foreach ($motorcyclePosts as $post)
                    @include('home.partials.post-card', ['post' => $post, 'favoriteIds' => $favoriteIds])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Stats --}}
    <section class="container-site section--tight">
        <div data-reveal class="reveal stats-band">
            <div class="stats-grid">
                <div class="stat-card">
                    <p class="stat-card__value"><span data-count-to="48000">۴۸٬۰۰۰</span>+</p>
                    <p class="stat-card__label">آگهی فعال</p>
                </div>
                <div class="stat-card">
                    <p class="stat-card__value"><span data-count-to="1200">۱٬۲۰۰</span>+</p>
                    <p class="stat-card__label">نمایشگاه معتبر</p>
                </div>
                <div class="stat-card">
                    <p class="stat-card__value"><span data-count-to="31">۳۱</span></p>
                    <p class="stat-card__label">استان تحت پوشش</p>
                </div>
                <div class="stat-card">
                    <p class="stat-card__value"><span data-count-to="96">۹۶</span>٪</p>
                    <p class="stat-card__label">رضایت کاربران</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Sell steps --}}
    <section id="sell" class="container-site section">
        <div data-reveal class="reveal section-head">
            <div>
                <p class="eyebrow">فروش وسیله</p>
                <h2 class="section-title">در سه قدم وسیله‌ات را بفروش</h2>
                <p class="section-sub">ثبت آگهی رایگان است و در چند دقیقه انجام می‌شود.</p>
            </div>
            <a href="{{ auth()->check() ? route('dashboard.car-create') : route('login') }}" class="btn btn-primary">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                ثبت رایگان آگهی
            </a>
        </div>

        <ol class="steps-grid">
            <li data-reveal class="reveal">
                <div class="step-card">
                    <span class="step-num">۱</span>
                    <h3 class="step-card__title">مشخصات را وارد کن</h3>
                    <p class="step-card__text">خودرو یا موتورسیکلت، مدل، سال، کارکرد و قیمت را در فرم ساده ثبت کن.</p>
                </div>
            </li>
            <li data-reveal class="reveal" style="transition-delay: 100ms">
                <div class="step-card">
                    <span class="step-num">۲</span>
                    <h3 class="step-card__title">عکس‌ها را اضافه کن</h3>
                    <p class="step-card__text">چند عکس واضح از بدنه و داخل وسیله بگذار تا خریدار سریع‌تر تصمیم بگیرد.</p>
                </div>
            </li>
            <li data-reveal class="reveal" style="transition-delay: 200ms">
                <div class="step-card">
                    <span class="step-num">۳</span>
                    <h3 class="step-card__title">با خریدار گفتگو کن</h3>
                    <p class="step-card__text">پس از تایید آگهی، مستقیم با خریدار تماس بگیر و معامله را نهایی کن.</p>
                </div>
            </li>
        </ol>
    </section>

    {{-- CTA --}}
    <section class="container-site section--tight pb-20">
        <div data-reveal class="reveal cta-band">
            <div class="cta-band__content">
                <h2 class="cta-band__title">آماده‌ای وسیله‌ی بعدی‌ات را پیدا کنی؟</h2>
                <p class="cta-band__text">
                    همین حالا آگهی‌های خودرو و موتورسیکلت را ببین یا آگهی خودت را رایگان ثبت کن.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="{{ route('home.cars') }}" class="btn btn-primary">مشاهده خودروها</a>
                    <a href="{{ route('home.motorcycles') }}" class="btn-glass">مشاهده موتورسیکلت‌ها</a>
                </div>
            </div>
        </div>
    </section>
@endsection
