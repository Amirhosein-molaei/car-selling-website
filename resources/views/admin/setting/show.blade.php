@extends('admin.master')

@section('title', 'مشاهده تنظیمات')
@section('heading', 'جزئیات تنظیمات')

@section('content')
    <section data-reveal class="card reveal p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if ($setting->logo)
                    <img src="{{ Storage::disk('public')->url($setting->logo) }}" alt="{{ $setting->title }}"
                        class="h-16 w-16 rounded-xl border border-line object-cover">
                @else
                    <span class="icon-tile h-16 w-16 bg-plum-500/15 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                            class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
                            <circle cx="12" cy="12" r="3" />
                        </svg></span>
                @endif
                <div>
                    <h2 class="text-xl font-black">{{ $setting->title ?: 'بدون عنوان' }}</h2>
                    <p class="mt-1 text-sm text-muted">شناسه: {{ $setting->id }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.setting.edit', $setting) }}" class="btn btn-primary py-2.5">ویرایش</a>
                <a href="{{ route('admin.setting.index') }}" class="btn btn-ghost py-2.5">بازگشت به لیست</a>
            </div>
        </div>

        <dl class="mt-8 grid gap-5 sm:grid-cols-2">
            <div class="rounded-xl border border-line bg-bg/50 p-4 sm:col-span-2">
                <dt class="text-xs font-bold text-muted">توضیحات</dt>
                <dd class="mt-2 whitespace-pre-line font-medium leading-7">{{ $setting->description ?: '—' }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4 sm:col-span-2">
                <dt class="text-xs font-bold text-muted">کلمات کلیدی</dt>
                <dd class="mt-2 whitespace-pre-line font-medium leading-7">{{ $setting->keywords ?: '—' }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">لوگو</dt>
                <dd class="mt-2">
                    @if ($setting->logo)
                        <img src="{{ Storage::disk('public')->url($setting->logo) }}" alt="لوگو"
                            class="h-20 w-20 rounded-xl border border-line object-cover">
                    @else
                        <span class="font-bold">—</span>
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">آیکون</dt>
                <dd class="mt-2">
                    @if ($setting->icon)
                        <img src="{{ Storage::disk('public')->url($setting->icon) }}" alt="آیکون"
                            class="h-20 w-20 rounded-xl border border-line object-cover">
                    @else
                        <span class="font-bold">—</span>
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">تاریخ ثبت</dt>
                <dd class="mt-2 font-bold">{{ $setting->created_at->format('Y/m/d H:i') }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">آخرین به‌روزرسانی</dt>
                <dd class="mt-2 font-bold">{{ $setting->updated_at->format('Y/m/d H:i') }}</dd>
            </div>
        </dl>
    </section>
@endsection
