@extends('home.master')

@section('title', 'ورود')

@section('content')
    <div class="container-site grid min-h-[calc(100vh-4rem)] place-items-center py-10">
        <div data-reveal class="card reveal grid w-full max-w-4xl overflow-hidden lg:grid-cols-2">
            <div class="p-6 sm:p-10">
                <h1 class="text-2xl font-black">ورود به حساب</h1>
                <p class="mt-3 text-sm leading-7 text-muted">شماره موبایلت را وارد کن تا کد تایید برایت ارسال
                    شود. با تایید کد، حساب تو ساخته می‌شود یا وارد حساب خودت می‌شوی.</p>

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-bold text-rose-500">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.phone') }}" class="mt-8 space-y-5">
                    @csrf
                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">شماره موبایل</span>
                        <input type="tel" name="phone" value="{{ old('phone') }}" dir="ltr" inputmode="numeric"
                            autocomplete="tel" required pattern="09[0-9]{9}" maxlength="11" placeholder="09123456789"
                            class="input text-center text-base tracking-widest" @error('phone') aria-invalid="true" @enderror>
                    </label>
                    <button type="submit" class="btn btn-primary w-full py-3">دریافت کد تایید</button>
                </form>

                <p class="mt-6 text-center text-xs leading-6 text-muted">
                    ورود مدیران و مدیران ارشد با شماره موبایل و رمز عبور انجام می‌شود.
                </p>
            </div>

            <div class="auth-panel">
                <div class="relative">
                    <p class="text-xs font-bold text-amber-300">ماشین‌بان</p>
                    <h2 class="mt-2 text-2xl font-black leading-10">به <span class="text-mint-300">ماشین‌بان</span> خوش آمدی</h2>
                    <ul class="mt-6 space-y-3 text-sm text-white/80">
                        <li class="flex items-center gap-2">ورود سریع با کد پیامکی</li>
                        <li class="flex items-center gap-2">ثبت رایگان آگهی خودرو و موتورسیکلت</li>
                        <li class="flex items-center gap-2">ذخیره وسیله‌های مورد علاقه</li>
                    </ul>
                </div>
                <div class="auth-panel__svg">
                    @include('home.partials.car-icon', ['class' => 'w-full', 'uid' => 'login'])
                </div>
            </div>
        </div>
    </div>
@endsection
