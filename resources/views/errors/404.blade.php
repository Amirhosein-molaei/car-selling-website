@extends('home.master')

@section('title', 'صفحه پیدا نشد')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-bl from-navy-900 via-navy-700 to-plum-900 text-white">
        <div aria-hidden="true"
            class="absolute -top-24 right-1/4 h-72 w-72 animate-float rounded-full bg-mint-400/20 blur-3xl">
        </div>
        <div aria-hidden="true"
            class="absolute -bottom-32 left-10 h-96 w-96 animate-float rounded-full bg-plum-500/40 blur-3xl [animation-delay:-3s]">
        </div>

        <div class="container-site relative flex flex-col items-center py-16 text-center lg:py-24">
            <div data-reveal class="reveal flex flex-col items-center">
                <p class="text-8xl font-black text-mint-300">۴۰۴</p>
                <svg class="mt-8 w-full max-w-md animate-float text-mint-300 drop-shadow-2xl" viewBox="0 0 244 92"
                    fill="none" aria-hidden="true">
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

                <h1 class="mt-8 text-2xl font-black sm:text-4xl">صفحه‌ای که دنبالش بودی پیدا نشد</h1>
                <p class="mt-4 max-w-lg leading-8 text-white/70">
                    ممکن است آدرس را اشتباه وارد کرده باشی یا این صفحه جابه‌جا شده باشد.
                    به خانه برگرد و مسیرت را ادامه بده.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-primary">بازگشت به خانه</a>
                    <a href="{{ route('login') }}" class="btn border border-white/10 bg-white/5 text-white hover:text-mint-300">ورود به حساب</a>
                </div>
            </div>
        </div>
    </section>
@endsection
