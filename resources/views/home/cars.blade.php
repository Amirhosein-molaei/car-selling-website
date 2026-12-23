@extends('home.master')

@section('title', 'خرید خودرو')

@push('scripts')
    <script src="{{ asset('js/toggle.js') }}" defer></script>
@endpush

@section('content')
    @php
        $toFa = fn ($value) => strtr((string) $value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', ',' => '٬',
        ]);
        $currentBrand = $filters['brand'] ?? '';
        $currentModel = $filters['model'] ?? '';
        $currentBody = $filters['body'] ?? '';
        $currentMaxPrice = $filters['max_price'] ?? '';
        $currentSort = $filters['sort'] ?? 'newest';
    @endphp

    <div class="container-site py-8">
        <nav aria-label="مسیر صفحه" class="breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-fg">خانه</a>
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
                <p class="mt-2 text-sm text-muted"><span class="accent-text font-bold">{{ $toFa(number_format($posts->total())) }}</span> آگهی
                    پیدا شد</p>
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
            <form id="filters" method="GET" action="{{ route('home.cars') }}"
                class="card hidden space-y-6 p-5 lg:sticky lg:top-20 lg:block">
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
                    <legend class="filter-title">نوع بدنه</legend>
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
                    <a href="{{ route('home.cars') }}" class="btn btn-ghost">حذف</a>
                </div>
            </form>

            <div>
                @if ($posts->isNotEmpty())
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($posts as $post)
                            @include('home.partials.post-card', ['post' => $post, 'favoriteIds' => $favoriteIds])
                        @endforeach
                    </div>

                    @if ($posts->lastPage() > 1)
                        <nav aria-label="صفحه‌بندی" class="mt-8 flex flex-wrap items-center justify-center gap-1.5">
                            @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                                <a href="{{ $url }}"
                                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                                    @if ($page === $posts->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                            @endforeach
                        </nav>
                    @endif
                @else
                    <div class="card flex flex-col items-center gap-4 p-12 text-center">
                        <span class="icon-tile bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg class="h-5 w-5"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m21 21-4.34-4.34" />
                                <circle cx="11" cy="11" r="8" />
                            </svg></span>
                        <p class="font-bold">آگهی‌ای با این فیلترها پیدا نشد</p>
                        <p class="text-sm text-muted">فیلترها را عوض کن یا همه آگهی‌ها را ببین.</p>
                        <a href="{{ route('home.cars') }}" class="btn btn-primary">مشاهده همه آگهی‌ها</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
