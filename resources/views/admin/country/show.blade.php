@extends('admin.master')

@section('title', 'مشاهده کشور')
@section('heading', 'جزئیات کشور')

@section('content')
    <section data-reveal class="card reveal p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="icon-tile h-16 w-16 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                        class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20" />
                        <path d="M2 12h20" />
                    </svg></span>
                <div>
                    <h2 class="text-xl font-black">{{ $country->persian_name }}</h2>
                    <p class="mt-1 text-sm text-muted" dir="ltr">{{ $country->english_name }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.country.edit', $country) }}" class="btn btn-primary py-2.5">ویرایش</a>
                <a href="{{ route('admin.country.index') }}" class="btn btn-ghost py-2.5">بازگشت به لیست</a>
            </div>
        </div>

        <dl class="mt-8 grid gap-5 sm:grid-cols-3">
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">تعداد شرکت‌های سازنده</dt>
                <dd class="mt-2 font-bold">{{ number_format($country->companies_count) }} شرکت</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">تاریخ ثبت</dt>
                <dd class="mt-2 font-bold">{{ $country->created_at->format('Y/m/d H:i') }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">آخرین به‌روزرسانی</dt>
                <dd class="mt-2 font-bold">{{ $country->updated_at->format('Y/m/d H:i') }}</dd>
            </div>
        </dl>
    </section>
@endsection
