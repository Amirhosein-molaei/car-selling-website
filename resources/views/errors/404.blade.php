@extends('home.master')

@section('title', 'صفحه پیدا نشد')

@section('content')
    <section class="page-hero">
        <div class="page-hero__bg" aria-hidden="true"></div>
        <div class="container-site relative flex flex-col items-center py-16 text-center lg:py-24">
            <div data-reveal class="reveal flex w-full max-w-3xl flex-col items-center">
                <p class="text-7xl font-black text-transparent sm:text-8xl"
                    style="background-image: linear-gradient(120deg, #7cf5d0, #a5b4fc, #fbbf24); -webkit-background-clip: text; background-clip: text;">
                    ۴۰۴
                </p>
                <div class="mt-6 w-full max-w-md">
                    @include('home.partials.car-icon', ['class' => 'w-full', 'uid' => 'notfound'])
                </div>

                <h1 class="mt-8 text-2xl font-black sm:text-4xl">صفحه‌ای که دنبالش بودی پیدا نشد</h1>
                <p class="mt-4 max-w-lg leading-8 text-white/70">
                    ممکن است آدرس را اشتباه وارد کرده باشی یا این صفحه جابه‌جا شده باشد.
                    به خانه برگرد و مسیرت را ادامه بده.
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-primary">بازگشت به خانه</a>
                    <a href="{{ route('home.cars') }}" class="btn-glass">مشاهده خودروها</a>
                    <a href="{{ route('home.motorcycles') }}" class="btn-glass">موتورسیکلت‌ها</a>
                </div>
            </div>
        </div>
    </section>
@endsection
