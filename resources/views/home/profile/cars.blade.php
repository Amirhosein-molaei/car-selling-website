@extends('home.master')

@section('title', 'آگهی‌های من')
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
        @include('home.profile.partials.sidebar', ['active' => 'profile-cars'])

        <div class="min-w-0 space-y-6">
            <div data-reveal class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black sm:text-3xl">آگهی‌های من</h1>
                    <p class="mt-2 text-sm text-muted"><span class="accent-text font-bold">{{ $toFa(number_format($posts->total())) }}</span> آگهی ثبت کرده‌ای</p>
                </div>
                <a href="{{ route('dashboard.car-create') }}" class="btn btn-primary"><svg class="h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>ثبت آگهی جدید</a>
            </div>

            @if (session('success'))
                <div class="flex items-center gap-2 rounded-xl border border-mint-400/40 bg-mint-400/10 px-4 py-3 text-sm font-bold text-mint-600 dark:text-mint-400">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-bold text-rose-500">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="space-y-4">
                @forelse ($posts as $post)
                    <article data-reveal
                        class="card card-hover reveal group flex flex-col gap-4 p-4 sm:flex-row sm:items-center">
                        <div
                            class="grid h-32 shrink-0 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-navy-700 to-navy-500 text-mint-300 sm:h-24 sm:w-40">
                            @if ($post->images->isNotEmpty())
                                <img src="{{ Storage::disk('public')->url($post->images->first()->address) }}"
                                    alt="{{ $post->label() }}" class="h-full w-full object-cover">
                            @else
                                <svg class="w-4/5 max-w-48 transition-transform duration-500 group-hover:scale-110"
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
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="font-bold">{{ $post->label() }}</h2>
                                @if ($post->isApproved())
                                    <span class="badge badge-active">تاییدشده</span>
                                @else
                                    <span class="badge badge-pending">در انتظار تایید</span>
                                @endif
                                @if ($post->soled)
                                    <span class="badge badge-sold">فروخته‌شده</span>
                                @endif
                            </div>
                            <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-muted">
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
                                <p class="mt-3 font-black">{{ $toFa(number_format($post->price)) }} تومان</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('dashboard.car', $post) }}" class="btn btn-ghost flex-1 sm:flex-none"><svg
                                    class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>مشاهده</a>
                            <a href="{{ route('dashboard.car-edit', $post) }}" aria-label="ویرایش آگهی"
                                class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400"><svg
                                    class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path
                                        d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                    <path d="m15 5 4 4" />
                                </svg></a>
                            <form method="POST" action="{{ route('dashboard.car-destroy', $post) }}"
                                onsubmit="return confirm('آگهی حذف شود؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="حذف آگهی"
                                    class="grid h-10 w-10 place-items-center rounded-xl border border-line transition hover:border-mint-400 hover:text-mint-600 dark:hover:text-mint-400 hover:!border-plum-500 hover:!text-plum-500"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10 11v6" />
                                        <path d="M14 11v6" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M3 6h18" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg></button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="card flex flex-col items-center gap-4 p-12 text-center">
                        <span class="icon-tile bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg class="h-5 w-5"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                <path d="M7 14h.01" />
                                <path d="M17 14h.01" />
                                <rect width="18" height="8" x="3" y="10" rx="2" />
                                <path d="M5 18v2" />
                                <path d="M19 18v2" />
                            </svg></span>
                        <p class="font-bold">هنوز آگهی ثبت نکرده‌ای</p>
                        <p class="text-sm text-muted">اولین آگهی‌ات را ثبت کن تا خریدارها آن را ببینند.</p>
                        <a href="{{ route('dashboard.car-create') }}" class="btn btn-primary">ثبت آگهی جدید</a>
                    </div>
                @endforelse
            </div>

            @if ($posts->lastPage() > 1)
                <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                    @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            @if ($page === $posts->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </div>
@endsection
