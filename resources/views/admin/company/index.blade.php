@extends('admin.master')

@section('title', 'لیست شرکت‌های سازنده')
@section('heading', 'شرکت‌های سازنده')

@section('content')
    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">شرکت‌های سازنده</h2>
                <p class="mt-1 text-xs text-muted">مدیریت شرکت‌های سازنده خودرو — {{ number_format($companies->total()) }} شرکت</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.company.index') }}" class="flex items-center gap-2">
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
                <a href="{{ route('admin.company.create') }}" class="btn btn-primary py-2.5"><svg class="h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>شرکت جدید</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">شرکت</th>
                        <th scope="col" class="th">نام انگلیسی</th>
                        <th scope="col" class="th">کشور</th>
                        <th scope="col" class="th">وضعیت</th>
                        <th scope="col" class="th">تاریخ ثبت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($companies as $company)
                        <tr class="transition-colors hover:bg-bg/70">
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    @if ($company->logo)
                                        <img src="{{ Storage::disk('public')->url($company->logo) }}" alt="{{ $company->persian_name }}"
                                            class="h-9 w-9 shrink-0 rounded-lg object-cover">
                                    @else
                                        <span class="icon-tile h-9 w-9 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                                class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 21h18" />
                                                <path d="M5 21V7l8-4v18" />
                                                <path d="M19 21V11l-6-4" />
                                                <path d="M9 9v.01" />
                                                <path d="M9 12v.01" />
                                                <path d="M9 15v.01" />
                                                <path d="M9 18v.01" />
                                            </svg></span>
                                    @endif
                                    <span class="font-bold">{{ $company->persian_name }}</span>
                                </div>
                            </td>
                            <td class="td"><bdi dir="ltr">{{ $company->english_name }}</bdi></td>
                            <td class="td">{{ $company->country?->persian_name ?? '—' }}</td>
                            <td class="td">
                                @if ($company->status)
                                    <span class="badge badge-active">فعال</span>
                                @else
                                    <span class="badge badge-danger">غیرفعال</span>
                                @endif
                            </td>
                            <td class="td"><span class="text-muted">{{ $company->created_at->format('Y/m/d') }}</span></td>
                            <td class="td">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.company.show', $company) }}" title="مشاهده" aria-label="مشاهده"
                                        class="action-btn action-view"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg></a>
                                    <a href="{{ route('admin.company.edit', $company) }}" title="ویرایش" aria-label="ویرایش"
                                        class="action-btn action-edit"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                            <path d="m15 5 4 4" />
                                        </svg></a>
                                    @if (auth()->user()->isSuperAdmin())
<form method="POST" action="{{ route('admin.company.destroy', $company) }}" class="inline"
                                        data-confirm-delete data-confirm-title="حذف شرکت سازنده"
                                        data-confirm-message="شرکت «{{ $company->persian_name }}» حذف شود؟ این عملیات قابل بازگشت نیست.">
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
                            <td colspan="6" class="td py-10 text-center text-muted">
                                هیچ شرکت سازنده‌ای ثبت نشده است.
                                <a href="{{ route('admin.company.create') }}" class="accent-text font-bold hover:underline">اولین شرکت را ثبت کن</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
            <p class="text-xs text-muted">
                @if ($companies->total() > 0)
                    نمایش {{ $companies->firstItem() }} تا {{ $companies->lastItem() }} از {{ $companies->total() }} شرکت
                @else
                    نمایش ۰ شرکت
                @endif
            </p>
            @if ($companies->lastPage() > 1)
                <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                    @foreach ($companies->getUrlRange(1, $companies->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            @if ($page === $companies->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>
@endsection
