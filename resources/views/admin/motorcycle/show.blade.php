@extends('admin.master')

@section('title', 'مشاهده موتورسیکلت')
@section('heading', 'جزئیات موتورسیکلت')

@section('content')
    <section data-reveal class="card reveal p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="icon-tile h-16 w-16 bg-amber-500/15 text-amber-600 dark:text-amber-400"><svg class="h-6 w-6"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="5.5" cy="17.5" r="3.5" />
                        <circle cx="18.5" cy="17.5" r="3.5" />
                        <path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" />
                        <path d="M12 17.5V14l-3-3 4-3 2 3h2" />
                    </svg></span>
                <div>
                    <h2 class="text-xl font-black">{{ $motorcycle->name }}</h2>
                    <p class="mt-1 text-sm text-muted">
                        {{ $motorcycle->model ?: '—' }}
                        @if ($motorcycle->company)
                            · {{ $motorcycle->company->persian_name }}
                        @endif
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.motorcycle.edit', $motorcycle) }}" class="btn btn-primary py-2.5">ویرایش</a>
                <a href="{{ route('admin.motorcycle.index') }}" class="btn btn-ghost py-2.5">بازگشت به لیست</a>
            </div>
        </div>

        <dl class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">شرکت سازنده</dt>
                <dd class="mt-2 font-bold">
                    @if ($motorcycle->company)
                        <a href="{{ route('admin.company.show', $motorcycle->company) }}" class="accent-text hover:underline">{{ $motorcycle->company->persian_name }}</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">سال ساخت</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->year }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">وزن</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->weight }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">گیربکس</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->gearboxLabel() }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">نوع سوخت</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->fuelTypeLabel() }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">پیشرانه</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->powertrain }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">حجم موتور</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->engine_displacement }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">قدرت موتور</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->horse_power }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">گشتاور</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->torque }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">وضعیت</dt>
                <dd class="mt-2">
                    @if ($motorcycle->status)
                        <span class="badge badge-active">فعال</span>
                    @else
                        <span class="badge badge-danger">غیرفعال</span>
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">تاریخ ثبت</dt>
                <dd class="mt-2 font-bold">{{ $motorcycle->created_at->format('Y/m/d H:i') }}</dd>
            </div>
        </dl>
    </section>
@endsection
