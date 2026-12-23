@extends('home.master')

@section('title', 'کد تایید')

@push('scripts')
    <script src="{{ asset('js/otp.js') }}" defer></script>
@endpush

@section('content')
    <div class="container-site grid min-h-[calc(100vh-4rem)] place-items-center py-10">
        <div data-reveal class="card reveal w-full max-w-lg p-6 sm:p-10">
            <h1 class="text-2xl font-black">کد تایید را وارد کن</h1>
            <p class="mt-3 text-sm leading-7 text-muted">
                کد ۶ رقمی به شماره <bdi dir="ltr" class="font-bold text-fg">{{ $phone }}</bdi> فرستاده شد.
            </p>

            @if ($devCode)
                <div class="mt-5 rounded-xl border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm font-bold text-amber-600">
                    حالت آزمایشی (پیامک غیرفعال): کد تایید <bdi dir="ltr">{{ $devCode }}</bdi>
                </div>
            @endif

            @if (session('success'))
                <div class="mt-5 rounded-xl border border-mint-400/40 bg-mint-400/10 px-4 py-3 text-sm font-bold text-mint-600 dark:text-mint-400">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-bold text-rose-500">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($isAdminSetup)
                <p class="mt-3 text-xs text-muted">این شماره دسترسی مدیریت دارد. بعد از تایید کد، نام و رمز عبور را تنظیم می‌کنی.</p>
            @endif

            <form method="POST" action="{{ route('login.verify.submit') }}" class="mt-8 space-y-6">
                @csrf
                <div data-otp dir="ltr" role="group" aria-label="کد تایید" class="flex justify-center gap-2 sm:gap-3">
                    @for ($i = 0; $i < 6; $i++)
                        <input data-otp-box type="text" inputmode="numeric" autocomplete="one-time-code"
                            aria-label="رقم {{ $i + 1 }}" class="otp-input" maxlength="1">
                    @endfor
                    <input data-otp-value type="hidden" name="code">
                </div>
                <button type="submit" class="btn btn-primary w-full py-3">تایید و ورود</button>
            </form>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-4 text-sm">
                <form method="POST" action="{{ route('login.resend') }}">
                    @csrf
                    <button type="submit" class="accent-text font-bold hover:underline">ارسال دوباره کد</button>
                </form>
                <form method="POST" action="{{ route('login.change-phone') }}">
                    @csrf
                    <button type="submit" class="font-bold text-muted hover:underline">ویرایش شماره</button>
                </form>
            </div>
        </div>
    </div>
@endsection
