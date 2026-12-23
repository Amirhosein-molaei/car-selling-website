@extends('home.master')

@section('title', $post->label())

@section('content')
    @php
        $toFa = fn ($value) => strtr((string) $value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', ',' => '٬',
        ]);
    @endphp

    <div class="container-site py-8">
        <nav aria-label="مسیر صفحه" class="breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-fg">خانه</a>
            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
            <a href="{{ route('home.cars') }}" class="hover:text-fg">خرید خودرو</a>
            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
            <span class="text-fg">{{ $post->label() }}</span>
        </nav>

        <div class="grid items-start gap-6 lg:grid-cols-[1fr_22rem]">
            <div class="space-y-6">
                <div data-reveal class="reveal">
                    <div
                        class="relative grid h-64 place-items-center overflow-hidden rounded-2xl bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300 sm:h-96">
                        @if ($post->images->isNotEmpty())
                            <img src="{{ Storage::disk('public')->url($post->images->first()->address) }}"
                                alt="{{ $post->label() }}" class="h-full w-full object-cover">
                        @else
                            <svg class="w-4/5 max-w-xl drop-shadow-2xl" viewBox="0 0 244 92" fill="none"
                                aria-hidden="true">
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
                        @endif
                        <span
                            class="absolute right-4 top-4 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">{{ $post->soled ? 'فروخته‌شده' : 'آگهی خودرو' }}</span>
                    </div>

                    @if ($post->images->count() > 1)
                        <div class="mt-3 grid grid-cols-4 gap-3 sm:grid-cols-6">
                            @foreach ($post->images as $image)
                                <a href="{{ Storage::disk('public')->url($image->address) }}" target="_blank"
                                    class="block h-16 overflow-hidden rounded-xl border border-line transition hover:border-mint-400">
                                    <img src="{{ Storage::disk('public')->url($image->address) }}" alt="تصویر آگهی"
                                        class="h-full w-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <section data-reveal class="card reveal p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-black sm:text-3xl">{{ $post->label() }}</h1>
                            <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-muted">
                                <span class="flex items-center gap-1.5"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>{{ $post->city }}{{ $post->district ? '، '.$post->district : '' }}</span>
                                <span class="flex items-center gap-1.5"><svg class="h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 6v6l4 2" />
                                    </svg>{{ $post->created_at?->diffForHumans() }}</span>
                            </p>
                        </div>
                        <div class="flex gap-2">
                            @include('home.partials.favorite-button', ['post' => $post, 'favoriteIds' => $favoriteIds, 'variant' => 'detail'])
                        </div>
                    </div>

                    @if (! $post->isApproved())
                        <p class="mt-4 rounded-xl border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm font-bold text-amber-600">
                            این آگهی هنوز تایید نشده است و فقط برای تو نمایش داده می‌شود.
                        </p>
                    @endif

                    <dl class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        <div class="flex items-center gap-3 rounded-xl border border-line p-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M8 2v3" />
                                    <path d="M16 2v3" />
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <path d="M3 9h18" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs text-muted">سال ساخت</dt>
                                <dd class="mt-1 text-sm font-bold">{{ $post->year ?: '—' }}</dd>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-line p-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="m12 14 4-4" />
                                    <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs text-muted">کارکرد</dt>
                                <dd class="mt-1 text-sm font-bold">
                                    {{ $post->mileage === null ? '—' : ($post->mileage === 0 ? 'صفر کیلومتر' : $toFa(number_format($post->mileage)).' کیلومتر') }}
                                </dd>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-line p-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <circle cx="12" cy="12" r="2" />
                                    <circle cx="12" cy="12" r="8" />
                                    <path d="M12 22v-2" />
                                    <path d="M12 2v2" />
                                    <path d="M14 12h8" />
                                    <path d="M2 12h2" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs text-muted">گیربکس</dt>
                                <dd class="mt-1 text-sm font-bold">{{ $post->gearbox ?: '—' }}</dd>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-line p-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="M14 21V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v16" />
                                    <path d="M2 21h13" />
                                    <path d="M3 9h11" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs text-muted">سوخت</dt>
                                <dd class="mt-1 text-sm font-bold">{{ $post->fuel ?: '—' }}</dd>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-line p-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <circle cx="13.5" cy="6.5" r=".5" fill="currentColor" />
                                    <circle cx="17.5" cy="10.5" r=".5" fill="currentColor" />
                                    <circle cx="6.5" cy="12.5" r=".5" fill="currentColor" />
                                    <circle cx="8.5" cy="7.5" r=".5" fill="currentColor" />
                                    <path
                                        d="M12 22a1 1 0 0 1 0-20 10 9 0 0 1 10 9 5 5 0 0 1-5 5h-2.25a1.75 1.75 0 0 0-1.4 2.8l.3.4a1.75 1.75 0 0 1-1.4 2.8z" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs text-muted">رنگ بدنه</dt>
                                <dd class="mt-1 text-sm font-bold">{{ $post->color ?: '—' }}</dd>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-line p-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-mint-400/15 text-mint-600 dark:text-mint-400">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    aria-hidden="true">
                                    <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                    <path d="M7 14h.01" />
                                    <path d="M17 14h.01" />
                                    <rect width="18" height="8" x="3" y="10" rx="2" />
                                    <path d="M5 18v2" />
                                    <path d="M19 18v2" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-xs text-muted">نوع بدنه</dt>
                                <dd class="mt-1 text-sm font-bold">{{ $post->body ?: '—' }}</dd>
                            </div>
                        </div>
                    </dl>
                </section>

                <section data-reveal class="card reveal p-6">
                    <h2 class="mb-4 text-lg font-black">توضیحات فروشنده</h2>
                    <p class="whitespace-pre-line text-sm leading-8 text-muted">{{ $post->description ?: 'توضیحی ثبت نشده است.' }}</p>

                    @if ($post->options)
                        <h2 class="mb-4 mt-8 text-lg font-black">امکانات</h2>
                        <ul class="grid gap-3 text-sm sm:grid-cols-2 xl:grid-cols-3">
                            @foreach (array_filter(array_map('trim', explode('،', $post->options))) as $feature)
                                <li class="flex items-center gap-2"><svg class="h-4 w-4 text-mint-600 dark:text-mint-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 6 9 17l-5-5" />
                                    </svg>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            <aside class="space-y-4 lg:sticky lg:top-20">
                <div data-reveal class="card reveal p-6">
                    <p class="text-xs font-bold text-muted">قیمت پیشنهادی</p>
                    <p class="mt-2 text-2xl font-black">
                        @if ($post->price !== null)
                            {{ $toFa(number_format($post->price)) }} <span class="text-sm font-bold text-muted">تومان</span>
                        @else
                            توافقی
                        @endif
                    </p>

                    <div class="mt-5 flex items-center gap-2 border-t border-line pt-5">
                        @include('home.partials.favorite-button', ['post' => $post, 'favoriteIds' => $favoriteIds, 'variant' => 'detail'])
                        <span class="text-sm font-bold">{{ in_array($post->id, $favoriteIds, true) ? 'در علاقه‌مندی‌ها' : 'ذخیره در علاقه‌مندی‌ها' }}</span>
                    </div>

                    <div class="mt-5 border-t border-line pt-5">
                        <p class="text-xs font-bold text-muted">فروشنده</p>
                        <p class="mt-2 font-bold">{{ $post->user?->profileName() ?? '—' }}</p>
                        @if ($post->phone)
                            <a href="tel:{{ $post->phone }}" dir="ltr"
                                class="btn btn-primary mt-4 w-full justify-center">{{ $post->phone }}</a>
                        @endif
                    </div>
                </div>

                @auth
                    @if (auth()->id() === $post->user_id)
                        <div data-reveal class="card reveal p-6">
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
                <div data-reveal class="reveal mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="accent-text mb-2 text-sm font-bold">پیشنهاد ما</p>
                        <h2 class="text-2xl font-black sm:text-3xl">آگهی‌های مشابه</h2>
                    </div>
                    <a href="{{ route('home.cars') }}" class="btn btn-ghost">مشاهده همه</a>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($related as $relatedPost)
                        @include('home.partials.post-card', ['post' => $relatedPost, 'favoriteIds' => $favoriteIds])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
