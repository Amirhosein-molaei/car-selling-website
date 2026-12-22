@extends('admin.master')

@section('title', 'مشاهده خودرو')
@section('heading', 'جزئیات خودرو')

@section('content')
    <section data-reveal class="card reveal p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="icon-tile h-16 w-16 bg-sky-500/15 text-sky-600 dark:text-sky-400"><svg class="h-6 w-6"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                        <path d="M7 14h.01" />
                        <path d="M17 14h.01" />
                        <rect width="18" height="8" x="3" y="10" rx="2" />
                        <path d="M5 18v2" />
                        <path d="M19 18v2" />
                    </svg></span>
                <div>
                    <h2 class="text-xl font-black">{{ $car->name }}</h2>
                    <p class="mt-1 text-sm text-muted">
                        {{ $car->model ?: '—' }}
                        @if ($car->company)
                            · {{ $car->company->persian_name }}
                        @endif
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.car.edit', $car) }}" class="btn btn-primary py-2.5">ویرایش</a>
                <a href="{{ route('admin.car.index') }}" class="btn btn-ghost py-2.5">بازگشت به لیست</a>
            </div>
        </div>

        <dl class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">شرکت سازنده</dt>
                <dd class="mt-2 font-bold">
                    @if ($car->company)
                        <a href="{{ route('admin.company.show', $car->company) }}" class="accent-text hover:underline">{{ $car->company->persian_name }}</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">سال ساخت</dt>
                <dd class="mt-2 font-bold">{{ $car->year }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">نوع بدنه</dt>
                <dd class="mt-2 font-bold">{{ $car->typeLabel() }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">گیربکس</dt>
                <dd class="mt-2 font-bold">{{ $car->gearbox }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">نوع سوخت</dt>
                <dd class="mt-2 font-bold">{{ $car->fuelTypeLabel() }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">پیشرانه</dt>
                <dd class="mt-2 font-bold">{{ $car->powertrain }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">حجم موتور</dt>
                <dd class="mt-2 font-bold">{{ $car->engine_displacement }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">محور محرک</dt>
                <dd class="mt-2 font-bold">{{ $car->drive_axle }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">قدرت موتور</dt>
                <dd class="mt-2 font-bold">{{ $car->horse_power }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">گشتاور</dt>
                <dd class="mt-2 font-bold">{{ $car->torque }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">شتاب ۰ تا ۱۰۰</dt>
                <dd class="mt-2 font-bold">{{ $car->acceleration }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">وضعیت</dt>
                <dd class="mt-2">
                    @if ($car->status)
                        <span class="badge badge-active">فعال</span>
                    @else
                        <span class="badge badge-danger">غیرفعال</span>
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">تاریخ ثبت</dt>
                <dd class="mt-2 font-bold">{{ $car->created_at->format('Y/m/d H:i') }}</dd>
            </div>
        </dl>
    </section>
@endsection
