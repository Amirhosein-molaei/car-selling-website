@php
    $toFa = fn ($value) => strtr((string) $value, [
        '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
        '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', ',' => '٬',
    ]);
    $isNew = $post->mileage !== null && (int) $post->mileage === 0;
@endphp

<div data-reveal data-kind="{{ $isNew ? 'new' : 'used' }}" class="reveal">
    <article class="card card-hover group relative h-full overflow-hidden">
        <div class="relative h-44 overflow-hidden bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300">
            @if ($post->images->isNotEmpty())
                <img src="{{ Storage::disk('public')->url($post->images->first()->address) }}"
                    alt="{{ $post->label() }}"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
            @else
                <svg class="absolute inset-x-8 bottom-3 transition-transform duration-500 ease-out group-hover:-translate-x-3 group-hover:scale-105"
                    viewBox="0 0 244 92" fill="none" aria-hidden="true">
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

            <span class="absolute right-3 top-3 rounded-full bg-mint-400 px-3 py-1 text-xs font-bold text-navy-900">
                {{ $post->soled ? 'فروخته‌شده' : ($isNew ? 'صفر' : 'کارکرده') }}
            </span>

            @include('home.partials.favorite-button', ['post' => $post, 'favoriteIds' => $favoriteIds ?? []])
        </div>

        <div class="p-4">
            <h3 class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                <a href="{{ route('home.car', $post) }}" class="after:absolute after:inset-0">{{ $post->label() }}</a>
            </h3>

            <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                @if ($post->year)
                    <li class="flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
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
                    <li class="flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m12 14 4-4" />
                            <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                        </svg>
                        {{ $post->mileage === 0 ? 'صفر کیلومتر' : $toFa(number_format($post->mileage)).' کیلومتر' }}
                    </li>
                @endif
                <li class="flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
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
                <p class="mt-4 border-t border-line pt-4 text-base font-black">
                    {{ $toFa(number_format($post->price)) }} تومان
                </p>
            @endif
        </div>
    </article>
</div>
