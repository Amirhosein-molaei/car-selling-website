@php
    $toFa = fn ($value) => strtr((string) $value, [
        '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
        '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', ',' => '٬',
    ]);
    $isNew = $post->mileage !== null && (int) $post->mileage === 0;
    $isMoto = $post->isMotorcycle();
    $url = $post->publicUrl();
@endphp

<div data-reveal data-kind="{{ $isNew ? 'new' : 'used' }}" class="reveal h-full">
    <article class="post-card group">
        <div class="post-card__media {{ $isMoto ? 'post-card__media--moto' : '' }}">
            @if ($post->images->isNotEmpty())
                <img src="{{ Storage::disk('public')->url($post->images->first()->address) }}"
                    alt="{{ $post->label() }}" loading="lazy">
            @else
                @include($isMoto ? 'home.partials.motorcycle-icon' : 'home.partials.car-icon', [
                    'class' => 'post-card__art',
                ])
            @endif

            <div class="post-card__badges">
                <span class="post-card__badge {{ $post->soled ? 'post-card__badge--sold' : ($isNew ? 'post-card__badge--new' : '') }}">
                    {{ $post->soled ? 'فروخته‌شده' : ($isNew ? 'صفر' : 'کارکرده') }}
                </span>
            </div>

            @include('home.partials.favorite-button', ['post' => $post, 'favoriteIds' => $favoriteIds ?? []])
        </div>

        <div class="post-card__body">
            <span class="post-card__type">
                @if ($isMoto)
                    موتورسیکلت
                @else
                    خودرو
                @endif
            </span>
            <h3 class="post-card__title">
                <a href="{{ $url }}" class="after:absolute after:inset-0">{{ $post->label() }}</a>
            </h3>

            <ul class="post-card__meta">
                @if ($post->year)
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M8 2v3" />
                            <path d="M16 2v3" />
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <path d="M3 9h18" />
                        </svg>
                        {{ $post->year }}
                    </li>
                @endif
                @if ($post->mileage !== null)
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m12 14 4-4" />
                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                        </svg>
                        {{ $post->mileage === 0 ? 'صفر کیلومتر' : $toFa(number_format($post->mileage)).' کیلومتر' }}
                    </li>
                @endif
                <li>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path
                            d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                    {{ $post->city }}
                </li>
            </ul>

            @if ($post->price !== null)
                <p class="post-card__price">
                    {{ $toFa(number_format($post->price)) }} تومان
                    <span>قیمت</span>
                </p>
            @endif
        </div>
    </article>
</div>
