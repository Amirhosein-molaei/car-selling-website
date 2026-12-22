@extends('admin.master')

@section('title', 'مشاهده شرکت سازنده')
@section('heading', 'جزئیات شرکت سازنده')

@section('content')
    <section data-reveal class="card reveal p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if ($company->logo)
                    <img src="{{ Storage::disk('public')->url($company->logo) }}" alt="{{ $company->persian_name }}"
                        class="h-16 w-16 rounded-xl border border-line object-cover">
                @else
                    <span class="icon-tile h-16 w-16 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                            class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M3 21h18" />
                            <path d="M5 21V7l8-4v18" />
                            <path d="M19 21V11l-6-4" />
                            <path d="M9 9v.01" />
                            <path d="M9 12v.01" />
                            <path d="M9 15v.01" />
                            <path d="M9 18v.01" />
                        </svg></span>
                @endif
                <div>
                    <h2 class="text-xl font-black">{{ $company->persian_name }}</h2>
                    <p class="mt-1 text-sm text-muted" dir="ltr">{{ $company->english_name }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.company.edit', $company) }}" class="btn btn-primary py-2.5">ویرایش</a>
                <a href="{{ route('admin.company.index') }}" class="btn btn-ghost py-2.5">بازگشت به لیست</a>
            </div>
        </div>

        <dl class="mt-8 grid gap-5 sm:grid-cols-3">
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">کشور</dt>
                <dd class="mt-2 font-bold">{{ $company->country?->persian_name ?? '—' }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">وضعیت</dt>
                <dd class="mt-2">
                    @if ($company->status)
                        <span class="badge badge-active">فعال</span>
                    @else
                        <span class="badge badge-danger">غیرفعال</span>
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">تاریخ ثبت</dt>
                <dd class="mt-2 font-bold">{{ $company->created_at->format('Y/m/d H:i') }}</dd>
            </div>
        </dl>
    </section>
@endsection
