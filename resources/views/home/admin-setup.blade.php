@extends('home.master')

@section('title', 'تکمیل حساب مدیر')

@section('content')
    <div class="container-site grid min-h-[calc(100vh-4rem)] place-items-center py-10">
        <div data-reveal class="card reveal w-full max-w-xl p-6 sm:p-10">
            <h1 class="text-2xl font-black">تکمیل حساب مدیر</h1>
            <p class="mt-3 text-sm leading-7 text-muted">
                شماره <bdi dir="ltr" class="font-bold text-fg">{{ $user->phone }}</bdi> به عنوان مدیر ثبت شد. برای ورود
                بعدی، نام، نام خانوادگی، کد ملی و یک رمز عبور قوی انتخاب کن.
            </p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-bold text-rose-500">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.setup.store') }}" class="mt-8 space-y-5">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">نام</span>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" class="input" required
                            autocomplete="given-name">
                    </label>
                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">نام خانوادگی</span>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" class="input" required
                            autocomplete="family-name">
                    </label>
                </div>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">کد ملی</span>
                    <input type="text" name="national_code" value="{{ old('national_code') }}" dir="ltr" inputmode="numeric"
                        maxlength="10" pattern="[0-9]{10}" class="input" required>
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">رمز عبور</span>
                    <input type="password" name="password" dir="ltr" class="input" required autocomplete="new-password">
                    <span class="mt-1.5 block text-xs text-muted">حداقل ۱۰ کاراکتر، با حرف بزرگ و کوچک، عدد و علامت مثل ! یا @</span>
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">تکرار رمز عبور</span>
                    <input type="password" name="password_confirmation" dir="ltr" class="input" required
                        autocomplete="new-password">
                </label>
                <button type="submit" class="btn btn-primary w-full py-3">ذخیره و ورود به پنل</button>
            </form>
        </div>
    </div>
@endsection
