@extends('admin.master')

@section('title', 'مشاهده آگهی')
@section('heading', 'جزئیات آگهی')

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
                    <h2 class="text-xl font-black">{{ $post->car?->name ?: ($post->label()) }}</h2>
                    <p class="mt-1 text-sm text-muted">{{ $post->company?->persian_name ?? ($post->brand ?? '—') }} · {{ $post->city }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if ($post->isApproved())
                    <form method="POST" action="{{ route('admin.post.disapprove', $post) }}" class="inline">
                        @csrf
                        <button type="submit" class="btn btn-ghost py-2.5">لغو تایید</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.post.approve', $post) }}" class="inline">
                        @csrf
                        <button type="submit" class="btn btn-primary py-2.5">تایید آگهی</button>
                    </form>
                @endif
                <a href="{{ route('admin.post.index') }}" class="btn btn-ghost py-2.5">بازگشت به لیست</a>
            </div>
        </div>

        <dl class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">فروشنده</dt>
                <dd class="mt-2 font-bold">
                    @if ($post->user)
                        {{ $post->user->name ?: $post->user->profileName() }}
                        @if ($post->user->phone)
                            <span class="block text-xs font-medium text-muted" dir="ltr">{{ $post->user->phone }}</span>
                        @endif
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">شرکت سازنده</dt>
                <dd class="mt-2 font-bold">
                    @if ($post->company)
                        <a href="{{ route('admin.company.show', $post->company) }}" class="accent-text hover:underline">{{ $post->company->persian_name }}</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">خودرو</dt>
                <dd class="mt-2 font-bold">
                    @if ($post->car)
                        <a href="{{ route('admin.car.show', $post->car) }}" class="accent-text hover:underline">{{ $post->car->name }}</a>
                        @if ($post->car->model)
                            <span class="block text-xs font-medium text-muted">{{ $post->car->model }}</span>
                        @endif
                    @elseif ($post->model)
                        <span>{{ $post->model }}</span>
                        @if ($post->year)
                            <span class="block text-xs font-medium text-muted">{{ $post->year }}</span>
                        @endif
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">قیمت</dt>
                <dd class="mt-2 font-bold">
                    @if ($post->price !== null)
                        {{ number_format($post->price) }} <span class="text-xs font-medium text-muted">تومان</span>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">رنگ خودرو</dt>
                <dd class="mt-2 font-bold">{{ $post->color }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">شماره تماس آگهی</dt>
                <dd class="mt-2 font-bold" dir="ltr">{{ $post->phone ?: '—' }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">شهر</dt>
                <dd class="mt-2 font-bold">{{ $post->city }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">رنگ‌شدگی</dt>
                <dd class="mt-2 font-bold">{{ $post->has_painting ? 'دارد' : 'ندارد' }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">وضعیت</dt>
                <dd class="mt-2">
                    @if ($post->isApproved())
                        <span class="badge badge-active">تاییدشده</span>
                    @else
                        <span class="badge badge-danger">تاییدنشده</span>
                    @endif
                </dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">فروخته‌شده</dt>
                <dd class="mt-2 font-bold">{{ $post->soled ? 'بله' : 'خیر' }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">لغوشده</dt>
                <dd class="mt-2 font-bold">{{ $post->cancelled ? 'بله' : 'خیر' }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">دلیل لغو</dt>
                <dd class="mt-2 font-bold">{{ $post->cancellationReasonLabel() ?? '—' }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4">
                <dt class="text-xs font-bold text-muted">تاریخ ثبت</dt>
                <dd class="mt-2 font-bold">{{ $post->created_at->format('Y/m/d H:i') }}</dd>
            </div>
            <div class="rounded-xl border border-line bg-bg/50 p-4 sm:col-span-2 lg:col-span-3">
                <dt class="text-xs font-bold text-muted">آپشن‌ها</dt>
                <dd class="mt-2 whitespace-pre-line font-medium leading-7">{{ $post->options ?: '—' }}</dd>
            </div>
        </dl>

        <div class="mt-5 rounded-xl border border-line bg-bg/50 p-4">
            <h3 class="text-xs font-bold text-muted">توضیحات</h3>
            <p class="mt-2 whitespace-pre-line font-medium leading-7">{{ $post->description ?: '—' }}</p>
        </div>
    </section>

    <section data-reveal class="card reveal p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-black">تصاویر آگهی</h2>
                <p class="mt-1 text-xs text-muted">{{ number_format($post->images->count()) }} تصویر</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.post.images', $post) }}" class="btn btn-primary py-2.5">مدیریت تصاویر</a>
            </div>
        </div>
        @if ($post->images->isNotEmpty())
            <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6">
                @foreach ($post->images as $image)
                    <a href="{{ route('admin.post.images', $post) }}"
                        class="group block overflow-hidden rounded-xl border border-line transition hover:border-mint-400">
                        <img src="{{ Storage::disk('public')->url($image->address) }}" alt="تصویر آگهی"
                            class="h-28 w-full object-cover transition group-hover:scale-105">
                    </a>
                @endforeach
            </div>
        @else
            <p class="mt-5 text-sm text-muted">برای این آگهی تصویری ثبت نشده است.</p>
        @endif
    </section>
@endsection
