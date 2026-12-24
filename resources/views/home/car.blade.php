@extends('home.master')

@section('title', $post->label())

@section('content')
    @php
        $toFa = fn ($value) => strtr((string) $value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', ',' => '٬',
        ]);
        $isMoto = $post->isMotorcycle();
        $listRoute = $isMoto ? route('home.motorcycles') : route('home.cars');
        $listLabel = $isMoto ? 'خرید موتورسیکلت' : 'خرید خودرو';
        $isFavorite = in_array($post->id, $favoriteIds, true);
    @endphp

    <div class="container-site py-8">
        <nav aria-label="مسیر صفحه" class="breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-fg">خانه</a>
            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
            <a href="{{ $listRoute }}" class="hover:text-fg">{{ $listLabel }}</a>
            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
            <span class="text-fg">{{ $post->label() }}</span>
        </nav>

        <div class="detail-layout">
            <div class="space-y-6">
                <div data-reveal class="reveal">
                    <div class="gallery__main {{ $isMoto ? 'gallery__main--moto' : '' }}">
                        @if ($post->images->isNotEmpty())
                            <img src="{{ Storage::disk('public')->url($post->images->first()->address) }}"
                                alt="{{ $post->label() }}">
                        @else
                            @include($isMoto ? 'home.partials.motorcycle-icon' : 'home.partials.car-icon', [
                                'class' => 'gallery__art',
                                'uid' => 'detail',
                            ])
                        @endif
                        <span class="gallery__badge">
                            {{ $post->soled ? 'فروخته‌شده' : ($isMoto ? 'آگهی موتورسیکلت' : 'آگهی خودرو') }}
                        </span>
                    </div>

                    @if ($post->images->count() > 1)
                        <div class="gallery__thumbs">
                            @foreach ($post->images as $image)
                                <a href="{{ Storage::disk('public')->url($image->address) }}" target="_blank"
                                    rel="noopener">
                                    <img src="{{ Storage::disk('public')->url($image->address) }}" alt="تصویر آگهی">
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <section data-reveal class="card reveal p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="min-w-0">
                            <span class="post-card__type">{{ $post->vehicleLabel() }}</span>
                            <h1 class="detail-title">{{ $post->label() }}</h1>
                            <div class="detail-meta">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    {{ $post->city }}{{ $post->district ? '، '.$post->district : '' }}
                                </span>
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 6v6l4 2" />
                                    </svg>
                                    {{ $post->created_at?->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            @include('home.partials.favorite-button', ['post' => $post, 'favoriteIds' => $favoriteIds, 'variant' => 'detail'])
                        </div>
                    </div>

                    @if (! $post->isApproved())
                        <p class="alert-error mt-4">
                            این آگهی هنوز تایید نشده است و فقط برای تو نمایش داده می‌شود.
                        </p>
                    @endif

                    <dl class="spec-grid mt-6">
                        <div class="spec-item">
                            <span class="spec-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M8 2v3" />
                                    <path d="M16 2v3" />
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <path d="M3 9h18" />
                                </svg>
                            </span>
                            <div>
                                <dt class="spec-item__label">سال ساخت</dt>
                                <dd class="spec-item__value">{{ $post->year ?: '—' }}</dd>
                            </div>
                        </div>
                        <div class="spec-item">
                            <span class="spec-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m12 14 4-4" />
                                    <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                </svg>
                            </span>
                            <div>
                                <dt class="spec-item__label">کارکرد</dt>
                                <dd class="spec-item__value">
                                    {{ $post->mileage === null ? '—' : ($post->mileage === 0 ? 'صفر کیلومتر' : $toFa(number_format($post->mileage)).' کیلومتر') }}
                                </dd>
                            </div>
                        </div>
                        <div class="spec-item">
                            <span class="spec-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="2" />
                                    <circle cx="12" cy="12" r="8" />
                                    <path d="M12 22v-2" />
                                    <path d="M12 2v2" />
                                    <path d="M14 12h8" />
                                    <path d="M2 12h2" />
                                </svg>
                            </span>
                            <div>
                                <dt class="spec-item__label">گیربکس</dt>
                                <dd class="spec-item__value">{{ $post->gearbox ?: '—' }}</dd>
                            </div>
                        </div>
                        <div class="spec-item">
                            <span class="spec-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 21V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v16" />
                                    <path d="M2 21h13" />
                                    <path d="M3 9h11" />
                                </svg>
                            </span>
                            <div>
                                <dt class="spec-item__label">سوخت</dt>
                                <dd class="spec-item__value">{{ $post->fuel ?: '—' }}</dd>
                            </div>
                        </div>
                        <div class="spec-item">
                            <span class="spec-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M12 22a1 1 0 0 1 0-20 10 9 0 0 1 10 9 5 5 0 0 1-5 5h-2.25a1.75 1.75 0 0 0-1.4 2.8l.3.4a1.75 1.75 0 0 1-1.4 2.8z" />
                                </svg>
                            </span>
                            <div>
                                <dt class="spec-item__label">رنگ</dt>
                                <dd class="spec-item__value">{{ $post->color ?: '—' }}</dd>
                            </div>
                        </div>
                        <div class="spec-item">
                            <span class="spec-item__icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                    <rect width="18" height="8" x="3" y="10" rx="2" />
                                    <path d="M5 18v2" />
                                    <path d="M19 18v2" />
                                </svg>
                            </span>
                            <div>
                                <dt class="spec-item__label">{{ $isMoto ? 'دسته‌بندی' : 'نوع بدنه' }}</dt>
                                <dd class="spec-item__value">{{ $post->body ?: '—' }}</dd>
                            </div>
                        </div>
                    </dl>
                </section>

                <section data-reveal class="card reveal p-6">
                    <h2 class="mb-4 text-lg font-black">توضیحات فروشنده</h2>
                    <p class="whitespace-pre-line text-sm leading-8 text-muted">
                        {{ $post->description ?: 'توضیحی ثبت نشده است.' }}
                    </p>

                    @if ($post->options)
                        <h2 class="mb-4 mt-8 text-lg font-black">امکانات</h2>
                        <ul class="feature-list">
                            @foreach (array_filter(array_map('trim', explode('،', $post->options))) as $feature)
                                <li class="feature-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            <aside class="space-y-5 lg:sticky lg:top-24">
                <div data-reveal class="reveal price-card">
                    <p class="price-label">قیمت پیشنهادی</p>
                    <p class="price-value">
                        @if ($post->price !== null)
                            {{ $toFa(number_format($post->price)) }} <small>تومان</small>
                        @else
                            توافقی
                        @endif
                    </p>

                    <div class="mt-5 flex items-center gap-3 border-t border-line pt-5">
                        @include('home.partials.favorite-button', ['post' => $post, 'favoriteIds' => $favoriteIds, 'variant' => 'detail'])
                        <span class="text-sm font-bold">
                            {{ $isFavorite ? 'در علاقه‌مندی‌ها' : 'ذخیره در علاقه‌مندی‌ها' }}
                        </span>
                    </div>

                    <div class="mt-5 border-t border-line pt-5">
                        <p class="price-label">فروشنده</p>
                        <p class="mt-2 font-bold">{{ $post->user?->profileName() ?? '—' }}</p>
                        @if ($post->phone)
                            <a href="tel:{{ $post->phone }}" dir="ltr"
                                class="btn btn-primary mt-4 w-full justify-center">{{ $post->phone }}</a>
                        @endif
                        <p class="mt-3 text-center text-xs text-muted">برای تماس روی شماره بزن</p>
                    </div>
                </div>

                <div data-reveal class="reveal card p-5">
                    <p class="text-sm font-bold">نکته ایمنی</p>
                    <p class="mt-2 text-xs leading-7 text-muted">
                        پیش از پرداخت هر مبلغی، وسیله را از نزدیک ببین و مدارک آن را بررسی کن.
                    </p>
                </div>

                @auth
                    @if (auth()->id() === $post->user_id)
                        <div data-reveal class="reveal card p-5">
                            <p class="text-sm font-bold">این آگهی مال توست.</p>
                            <div class="mt-4 flex flex-wrap gap-2">
                                <a href="{{ route('dashboard.car-edit', $post) }}" class="btn btn-ghost">ویرایش</a>
                                <a href="{{ route('dashboard.car', $post) }}" class="btn btn-ghost">پنل آگهی</a>
                            </div>
                        </div>
                    @endif
                @endauth
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <section class="pt-16">
                <div data-reveal class="reveal section-head">
                    <div>
                        <p class="eyebrow">پیشنهاد ما</p>
                        <h2 class="section-title">آگهی‌های مشابه</h2>
                    </div>
                    <a href="{{ $listRoute }}" class="btn btn-ghost">مشاهده همه</a>
                </div>
                <div class="post-grid post-grid--4">
                    @foreach ($related as $relatedPost)
                        @include('home.partials.post-card', ['post' => $relatedPost, 'favoriteIds' => $favoriteIds])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
