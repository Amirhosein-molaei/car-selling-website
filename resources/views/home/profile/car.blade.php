@extends('home.master')

@section('title', $post->label())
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
            @if (session('success'))
                <div class="flex items-center gap-2 rounded-xl border border-mint-400/40 bg-mint-400/10 px-4 py-3 text-sm font-bold text-mint-600 dark:text-mint-400">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div data-reveal class="reveal flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black sm:text-3xl">{{ $post->label() }}</h1>
                    <p class="mt-2 flex flex-wrap items-center gap-2 text-sm text-muted">
                        @if ($post->isApproved())
                            <span class="badge badge-active">تاییدشده</span>
                        @else
                            <span class="badge badge-pending">در انتظار تایید</span>
                        @endif
                        @if ($post->soled)
                            <span class="badge badge-sold">فروخته‌شده</span>
                        @endif
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <form method="POST" action="{{ route('dashboard.favorite.toggle', $post) }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost">
                            <svg class="h-4 w-4 {{ $isFavorite ? 'fill-current' : '' }}"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path
                                    d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                            </svg>
                            {{ $isFavorite ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی‌ها' }}
                        </button>
                    </form>
                    <a href="{{ route('dashboard.car-edit', $post) }}" class="btn btn-primary">ویرایش آگهی</a>
                    <a href="{{ route('dashboard.cars') }}" class="btn btn-ghost">بازگشت به لیست</a>
                </div>
            </div>

            <section data-reveal class="card reveal p-6">
                <h2 class="mb-6 text-lg font-black">مشخصات {{ $post->isMotorcycle() ? 'موتورسیکلت' : 'خودرو' }}</h2>
                <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-xl border border-line bg-bg/50 p-4">
                        <dt class="text-xs font-bold text-muted">برند</dt>
                        <dd class="mt-2 font-bold">{{ $post->brand ?: $post->company?->persian_name ?: '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4">
                        <dt class="text-xs font-bold text-muted">مدل</dt>
                        <dd class="mt-2 font-bold">{{ $post->model ?: $post->car?->name ?: '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4">
                        <dt class="text-xs font-bold text-muted">سال ساخت</dt>
                        <dd class="mt-2 font-bold">{{ $post->year ?: '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4">
                        <dt class="text-xs font-bold text-muted">کارکرد</dt>
                        <dd class="mt-2 font-bold">
                            {{ $post->mileage !== null ? $toFa(number_format($post->mileage)).' کیلومتر' : '—' }}
                        </dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4">
                        <dt class="text-xs font-bold text-muted">قیمت</dt>
                        <dd class="mt-2 font-bold">
                            {{ $post->price !== null ? $toFa(number_format($post->price)).' تومان' : '—' }}
                        </dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4">
                        <dt class="text-xs font-bold text-muted">رنگ بدنه</dt>
                        <dd class="mt-2 font-bold">{{ $post->color ?: '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4">
                        <dt class="text-xs font-bold text-muted">شهر</dt>
                        <dd class="mt-2 font-bold">{{ $post->city }}{{ $post->district ? ' — '.$post->district : '' }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4">
                        <dt class="text-xs font-bold text-muted">گیربکس / سوخت / بدنه</dt>
                        <dd class="mt-2 font-bold">{{ $post->gearbox ?: '—' }} / {{ $post->fuel ?: '—' }} / {{ $post->body ?: '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4 sm:col-span-2 lg:col-span-4">
                        <dt class="text-xs font-bold text-muted">امکانات</dt>
                        <dd class="mt-2 font-medium leading-7">{{ $post->options ?: '—' }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-bg/50 p-4 sm:col-span-2 lg:col-span-4">
                        <dt class="text-xs font-bold text-muted">توضیحات</dt>
                        <dd class="mt-2 whitespace-pre-line font-medium leading-7">{{ $post->description ?: '—' }}</dd>
                    </div>
                </dl>
            </section>

            <section data-reveal class="card reveal p-6">
                <h2 class="mb-4 text-lg font-black">تصاویر آگهی</h2>
                @if ($post->images->isNotEmpty())
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
                        @foreach ($post->images as $image)
                            <a href="{{ Storage::disk('public')->url($image->address) }}" target="_blank"
                                class="block overflow-hidden rounded-xl border border-line transition hover:border-mint-400">
                                <img src="{{ Storage::disk('public')->url($image->address) }}" alt="تصویر آگهی"
                                    class="h-28 w-full object-cover">
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-muted">برای این آگهی تصویری ثبت نشده است.</p>
                @endif
            </section>
        </div>
    </div>
@endsection
