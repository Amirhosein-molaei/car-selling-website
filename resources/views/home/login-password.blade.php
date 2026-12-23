@extends('home.master')

@section('title', 'ورود مدیر')

@section('content')
    <div class="container-site grid min-h-[calc(100vh-4rem)] place-items-center py-10">
        <div data-reveal class="card reveal w-full max-w-lg p-6 sm:p-10">
            <h1 class="text-2xl font-black">ورود مدیر</h1>
            <p class="mt-3 text-sm leading-7 text-muted">
                شماره <bdi dir="ltr" class="font-bold text-fg">{{ $phone }}</bdi> دسترسی مدیریت دارد. رمز عبور را وارد کن.
            </p>

            @if ($errors->any())
                <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-bold text-rose-500">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.password.submit') }}" class="mt-8 space-y-5">
                @csrf
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">رمز عبور</span>
                    <input type="password" name="password" dir="ltr" autocomplete="current-password" required
                        class="input" @error('password') aria-invalid="true" @enderror>
                </label>
                <button type="submit" class="btn btn-primary w-full py-3">ورود به پنل مدیریت</button>
            </form>

            <form method="POST" action="{{ route('login.change-phone') }}" class="mt-6 text-center">
                @csrf
                <button type="submit" class="text-sm font-bold text-muted hover:underline">ویرایش شماره</button>
            </form>
        </div>
    </div>
@endsection
