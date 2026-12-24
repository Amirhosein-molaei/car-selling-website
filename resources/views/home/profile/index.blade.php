@extends('home.master')

@section('title', 'داشبورد')
@section('account-href', route('dashboard'))
@section('account-label', 'حساب کاربری')

@section('content')
    @php
        $toFa = fn ($value) => strtr((string) $value, [
            '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹', ',' => '٬',
        ]);
        $joinedAt = $user->created_at ? $toFa($user->created_at->format('Y/m/d')) : '—';
    @endphp

    <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
        @include('home.profile.partials.sidebar', ['active' => 'profile', 'user' => $user])

        <div class="min-w-0 space-y-6">
            <div data-reveal
                class="reveal relative overflow-hidden rounded-2xl p-6 text-white sm:p-8" style="background: linear-gradient(120deg, #15124a 0%, #4b2bb8 45%, #0d766e 100%);">
                <div aria-hidden="true"
                    class="absolute -left-10 -top-16 h-48 w-48 animate-float rounded-full bg-mint-400/20 blur-3xl">
                </div>
                <div aria-hidden="true"
                    class="pointer-events-none absolute inset-0 opacity-30"
                    style="background: url('{{ asset('images/city-lights.svg') }}') center / cover no-repeat;">
                </div>
                <p class="relative text-sm text-white/70">خوش آمدی 👋</p>
                <h1 class="relative mt-2 text-2xl font-black sm:text-3xl">{{ $displayName }}</h1>
                <p class="relative mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-white/80">
                    @if ($hasName)
                        <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-mint-300"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" />
                            </svg><bdi dir="ltr">{{ $user->phone }}</bdi></span>
                    @endif
                    <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-mint-300"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 2v3" />
                            <path d="M16 2v3" />
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <path d="M3 9h18" />
                        </svg>عضویت از {{ $joinedAt }}</span>
                    <span class="flex items-center gap-1.5"><svg class="h-4 w-4 text-mint-300"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>{{ $user->roleLabel() }}</span>
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
                <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                    style="transition-delay: 0ms">
                    <span
                        class="icon-tile bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white"><svg
                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                            <path d="M7 14h.01" />
                            <path d="M17 14h.01" />
                            <rect width="18" height="8" x="3" y="10" rx="2" />
                            <path d="M5 18v2" />
                            <path d="M19 18v2" />
                        </svg></span>
                    <div>
                        <p class="text-xl font-black">{{ $toFa(number_format($stats['total'])) }}</p>
                        <p class="mt-1 text-xs text-muted">آگهی‌های من</p>
                    </div>
                </div>
                <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                    style="transition-delay: 80ms">
                    <span class="icon-tile bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg class="h-5 w-5"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path
                                d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg></span>
                    <div>
                        <p class="text-xl font-black">{{ $toFa(number_format($stats['approved'])) }}</p>
                        <p class="mt-1 text-xs text-muted">تاییدشده</p>
                    </div>
                </div>
                <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                    style="transition-delay: 160ms">
                    <span
                        class="icon-tile bg-plum-500/10 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 2" />
                        </svg></span>
                    <div>
                        <p class="text-xl font-black">{{ $toFa(number_format($stats['pending'])) }}</p>
                        <p class="mt-1 text-xs text-muted">در انتظار تایید</p>
                    </div>
                </div>
                <div data-reveal class="card card-hover reveal flex items-center gap-3 p-4"
                    style="transition-delay: 240ms">
                    <span
                        class="icon-tile bg-navy-500/10 text-navy-500 dark:bg-navy-500/30 dark:text-white"><svg
                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg></span>
                    <div>
                        <p class="text-xl font-black">{{ $toFa(number_format($stats['sold'])) }}</p>
                        <p class="mt-1 text-xs text-muted">فروخته‌شده</p>
                    </div>
                </div>
            </div>

            <section data-reveal class="card reveal p-6">
                <h2 class="mb-6 text-lg font-black">اطلاعات کاربری</h2>

                @if (session('success'))
                    <div class="mb-5 flex items-center gap-2 rounded-xl border border-mint-400/40 bg-mint-400/10 px-4 py-3 text-sm font-bold text-mint-600 dark:text-mint-400">
                        <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-bold text-rose-500">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('dashboard.profile.update') }}" class="grid gap-5 sm:grid-cols-2">
                    @csrf
                    @method('PATCH')

                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">نام</span>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}"
                            autocomplete="given-name" maxlength="100" class="input">
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">نام خانوادگی</span>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                            autocomplete="family-name" maxlength="100" class="input">
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">شماره موبایل</span>
                        <input type="tel" name="phone" value="{{ $user->phone }}" dir="ltr" readonly
                            class="input cursor-not-allowed text-center tracking-widest opacity-70">
                    </label>

                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">ایمیل (اختیاری)</span>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" dir="ltr"
                            autocomplete="email" placeholder="you@example.com" class="input">
                    </label>

                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection
