@php
    $toFa = fn ($value) => strtr((string) $value, [
        '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
        '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', ',' => '٬',
    ]);
    $isMoto = $vehicle === 'motorcycle';
    $currentBrand = $filters['brand'] ?? '';
    $currentModel = $filters['model'] ?? '';
    $currentBody = $filters['body'] ?? '';
    $currentMaxPrice = $filters['max_price'] ?? '';
    $currentSort = $filters['sort'] ?? 'newest';
@endphp

<section class="page-hero">
    <div class="page-hero__bg {{ $isMoto ? 'page-hero__bg--moto' : '' }}" aria-hidden="true"></div>
    <div class="container-site page-hero__content">
        <div>
            <nav aria-label="مسیر صفحه" class="page-hero__crumb">
                <a href="{{ route('home') }}">خانه</a>
                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>{{ $title }}</span>
            </nav>
            <h1 class="page-hero__title">{{ $title }}</h1>
            <p class="page-hero__text">
                @if ($isMoto)
                    موتورسیکلت‌های تاییدشده را با فیلتر برند، دسته‌بندی و سقف قیمت پیدا کن.
                @else
                    خودروهای تاییدشده را با فیلتر برند، مدل، نوع بدنه و سقف قیمت پیدا کن.
                @endif
            </p>
            <div class="vehicle-switch" aria-label="نوع وسیله">
                <a href="{{ route('home.cars') }}" @if (! $isMoto) aria-current="page" @endif>
                    خودرو
                </a>
                <a href="{{ route('home.motorcycles') }}" @if ($isMoto) aria-current="page" @endif>
                    موتورسیکلت
                </a>
            </div>
        </div>
        <div class="page-hero__icon">
            @include($isMoto ? 'home.partials.motorcycle-icon' : 'home.partials.car-icon', [
                'class' => 'w-full',
                'uid' => $isMoto ? 'listmoto' : 'listcar',
            ])
        </div>
    </div>
</section>

<div class="container-site py-8">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="listing-count">
            <strong>{{ $toFa(number_format($posts->total())) }}</strong> آگهی {{ $isMoto ? 'موتورسیکلت' : 'خودرو' }} پیدا شد
        </p>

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
                <select name="sort" form="filters" class="field w-44 py-2.5" onchange="this.form.submit()">
                    <option value="newest" @selected($currentSort === 'newest')>جدیدترین</option>
                    <option value="cheapest" @selected($currentSort === 'cheapest')>ارزان‌ترین</option>
                    <option value="expensive" @selected($currentSort === 'expensive')>گران‌ترین</option>
                    <option value="lowest_mileage" @selected($currentSort === 'lowest_mileage')>کم‌کارکردترین</option>
                </select>
            </label>
        </div>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-[18rem_1fr]">
        <form id="filters" method="GET" action="{{ $route }}"
            class="filter-panel hidden space-y-5 lg:sticky lg:top-24 lg:block">
            <fieldset>
                <legend class="filter-title">برند و مدل</legend>
                <div class="space-y-3">
                    <select name="brand" class="field">
                        <option value="">همه برندها</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand }}" @selected($currentBrand === $brand)>{{ $brand }}</option>
                        @endforeach
                    </select>
                    <select name="model" class="field">
                        <option value="">همه مدل‌ها</option>
                        @foreach ($models as $model)
                            <option value="{{ $model }}" @selected($currentModel === $model)>{{ $model }}</option>
                        @endforeach
                    </select>
                </div>
            </fieldset>

            <fieldset>
                <legend class="filter-title">سقف قیمت (تومان)</legend>
                <select name="max_price" class="field">
                    <option value="">بدون محدودیت</option>
                    <option value="500000000" @selected($currentMaxPrice === '500000000')>تا ۵۰۰ میلیون</option>
                    <option value="1000000000" @selected($currentMaxPrice === '1000000000')>تا ۱ میلیارد</option>
                    <option value="2000000000" @selected($currentMaxPrice === '2000000000')>تا ۲ میلیارد</option>
                    <option value="5000000000" @selected($currentMaxPrice === '5000000000')>تا ۵ میلیارد</option>
                </select>
            </fieldset>

            <fieldset>
                <legend class="filter-title">{{ $isMoto ? 'دسته‌بندی' : 'نوع بدنه' }}</legend>
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm">
                        <input type="radio" name="body" value="" class="checkbox" @checked($currentBody === '')>
                        همه
                    </label>
                    @foreach ($bodies as $body)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="radio" name="body" value="{{ $body }}" class="checkbox"
                                @checked($currentBody === $body)>
                            {{ $body }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="flex gap-2 border-t border-line pt-5">
                <button type="submit" class="btn btn-primary flex-1">اعمال فیلتر</button>
                <a href="{{ $route }}" class="btn btn-ghost">حذف</a>
            </div>
        </form>

        <div>
            @if ($posts->isNotEmpty())
                <div class="post-grid">
                    @foreach ($posts as $post)
                        @include('home.partials.post-card', ['post' => $post, 'favoriteIds' => $favoriteIds])
                    @endforeach
                </div>

                @if ($posts->lastPage() > 1)
                    <nav aria-label="صفحه‌بندی" class="pagination-nav">
                        @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                            <a href="{{ $url }}"
                                @if ($page === $posts->currentPage()) aria-current="page" @endif>{{ $toFa($page) }}</a>
                        @endforeach
                    </nav>
                @endif
            @else
                <div class="empty-state">
                    @include($isMoto ? 'home.partials.motorcycle-icon' : 'home.partials.car-icon', [
                        'class' => 'w-56 opacity-80',
                        'uid' => 'empty'.$vehicle,
                    ])
                    <p class="font-bold">آگهی‌ای با این فیلترها پیدا نشد</p>
                    <p class="text-sm text-muted">فیلترها را عوض کن یا همه آگهی‌ها را ببین.</p>
                    <a href="{{ $route }}" class="btn btn-primary">مشاهده همه آگهی‌ها</a>
                </div>
            @endif
        </div>
    </div>
</div>
