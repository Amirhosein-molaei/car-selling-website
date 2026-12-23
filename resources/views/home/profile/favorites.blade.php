@extends('home.master')

@section('title', 'علاقه‌مندی‌ها')
@section('account-href', route('dashboard'))
@section('account-label', 'حساب کاربری')

@section('content')
    @php
        $toFa = fn ($value) => strtr((string) $value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', ',' => '٬',
        ]);
    @endphp

    <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
        @include('home.profile.partials.sidebar', ['active' => 'profile-favorites'])

        <div class="min-w-0 space-y-6">
            <div data-reveal class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black sm:text-3xl">علاقه‌مندی‌ها</h1>
                    <p class="mt-2 text-sm text-muted"><span class="accent-text font-bold">{{ $toFa(number_format($favorites->total())) }}</span> خودرو را پسندیده‌ای</p>
                </div>
                <a href="{{ route('home') }}#featured" class="btn btn-ghost"><svg class="h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21 21-4.34-4.34" />
                        <circle cx="11" cy="11" r="8" />
                    </svg>جستجوی خودرو</a>
            </div>

            @if (session('success'))
                <div class="flex items-center gap-2 rounded-xl border border-mint-400/40 bg-mint-400/10 px-4 py-3 text-sm font-bold text-mint-600 dark:text-mint-400">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($favorites->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($favorites as $post)
                        <article data-reveal class="card card-hover group relative h-full overflow-hidden">
                            <div class="relative h-44 overflow-hidden bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300">
                                @if ($post->images->isNotEmpty())
                                    <img src="{{ Storage::disk('public')->url($post->images->first()->address) }}"
                                        alt="{{ $post->label() }}" class="h-full w-full object-cover">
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
                                <form method="POST" action="{{ route('dashboard.favorite.toggle', $post) }}"
                                    class="absolute left-3 top-3 z-10">
                                    @csrf
                                    <button type="submit" aria-label="حذف از علاقه‌مندی‌ها"
                                        class="grid h-9 w-9 place-items-center rounded-full bg-white text-plum-700 shadow transition hover:scale-110 hover:bg-plum-700 hover:text-white">
                                        <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                            <div class="p-4">
                                <h2 class="font-bold transition-colors group-hover:text-mint-600 dark:group-hover:text-mint-400">
                                    {{ $post->label() }}
                                </h2>
                                <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-xs text-muted">
                                    @if ($post->year)
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8 2v3" />
                                                <path d="M16 2v3" />
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <path d="M3 9h18" />
                                            </svg>{{ $post->year }}</li>
                                    @endif
                                    @if ($post->mileage !== null)
                                        <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="m12 14 4-4" />
                                                <path d="M3.34 19a10 10 0 1 1 17.32 0" />
                                            </svg>{{ $toFa(number_format($post->mileage)) }} کیلومتر</li>
                                    @endif
                                    <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>{{ $post->city }}</li>
                                </ul>
                                @if ($post->price !== null)
                                    <p class="mt-4 border-t border-line pt-4 text-base font-black">
                                        {{ $toFa(number_format($post->price)) }} تومان
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="card flex flex-col items-center gap-4 p-12 text-center">
                    <span class="icon-tile bg-plum-500/10 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                        </svg></span>
                    <p class="font-bold">هنوز خودرویی را نپسندیده‌ای</p>
                    <p class="text-sm text-muted">با زدن روی قلب هر آگهی، آن را اینجا ذخیره کن.</p>
                    <a href="{{ route('home') }}#featured" class="btn btn-primary">مشاهده آگهی‌ها</a>
                </div>
            @endif

            @if ($favorites->lastPage() > 1)
                <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                    @foreach ($favorites->getUrlRange(1, $favorites->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            @if ($page === $favorites->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </div>
@endsection
