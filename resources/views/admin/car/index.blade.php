@extends('admin.master')

@section('title', 'لیست خودروها')
@section('heading', 'خودروها')

@section('content')
    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">خودروها</h2>
                <p class="mt-1 text-xs text-muted">مدیریت خودروها — {{ number_format($cars->total()) }} خودرو</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.car.index') }}" class="flex items-center gap-2">
                    <label class="relative"><span class="sr-only">جستجو</span>
                        <input type="search" name="q" value="{{ $search }}" placeholder="جستجو…" class="input w-48 py-2.5 pe-10">
                        <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-muted"><svg
                                class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m21 21-4.34-4.34" />
                                <circle cx="11" cy="11" r="8" />
                            </svg></span>
                    </label>
                    <button type="submit" class="btn btn-ghost py-2.5">جستجو</button>
                </form>
                <a href="{{ route('admin.car.create') }}" class="btn btn-primary py-2.5"><svg class="h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>خودروی جدید</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[56rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">خودرو</th>
                        <th scope="col" class="th">شرکت سازنده</th>
                        <th scope="col" class="th">نوع بدنه</th>
                        <th scope="col" class="th">سال</th>
                        <th scope="col" class="th">گیربکس</th>
                        <th scope="col" class="th">وضعیت</th>
                        <th scope="col" class="th">تاریخ ثبت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($cars as $car)
                        <tr class="transition-colors hover:bg-bg/70">
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <span class="icon-tile h-9 w-9 bg-sky-500/15 text-sky-600 dark:text-sky-400"><svg
                                            class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                            <path d="M7 14h.01" />
                                            <path d="M17 14h.01" />
                                            <rect width="18" height="8" x="3" y="10" rx="2" />
                                            <path d="M5 18v2" />
                                            <path d="M19 18v2" />
                                        </svg></span>
                                    <div>
                                        <span class="font-bold">{{ $car->name }}</span>
                                        @if ($car->model)
                                            <span class="block text-xs text-muted">{{ $car->model }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="td">{{ $car->company?->persian_name ?? '—' }}</td>
                            <td class="td">{{ $car->typeLabel() }}</td>
                            <td class="td"><span class="text-muted">{{ $car->year }}</span></td>
                            <td class="td">{{ $car->gearbox }}</td>
                            <td class="td">
                                @if ($car->status)
                                    <span class="badge badge-active">فعال</span>
                                @else
                                    <span class="badge badge-danger">غیرفعال</span>
                                @endif
                            </td>
                            <td class="td"><span class="text-muted">{{ $car->created_at->format('Y/m/d') }}</span></td>
                            <td class="td">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.car.show', $car) }}" title="مشاهده" aria-label="مشاهده"
                                        class="action-btn action-view"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg></a>
                                    <a href="{{ route('admin.car.edit', $car) }}" title="ویرایش" aria-label="ویرایش"
                                        class="action-btn action-edit"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                            <path d="m15 5 4 4" />
                                        </svg></a>
                                    @if (auth()->user()->isSuperAdmin())
<form method="POST" action="{{ route('admin.car.destroy', $car) }}" class="inline"
                                        data-confirm-delete data-confirm-title="حذف خودرو"
                                        data-confirm-message="خودرو «{{ $car->name }}» حذف شود؟ این عملیات قابل بازگشت نیست.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="حذف" aria-label="حذف"
                                            class="action-btn action-delete"><svg class="h-4 w-4"
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                            </svg></button>
                                    </form>
@endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="td py-10 text-center text-muted">
                                هیچ خودرویی ثبت نشده است.
                                <a href="{{ route('admin.car.create') }}" class="accent-text font-bold hover:underline">اولین خودرو را ثبت کن</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
            <p class="text-xs text-muted">
                @if ($cars->total() > 0)
                    نمایش {{ $cars->firstItem() }} تا {{ $cars->lastItem() }} از {{ $cars->total() }} خودرو
                @else
                    نمایش ۰ خودرو
                @endif
            </p>
            @if ($cars->lastPage() > 1)
                <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                    @foreach ($cars->getUrlRange(1, $cars->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            @if ($page === $cars->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>
@endsection
