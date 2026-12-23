@extends('admin.master')

@section('title', 'لیست آگهی‌ها')
@section('heading', 'آگهی‌ها')

@section('content')
    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">آگهی‌ها</h2>
                <p class="mt-1 text-xs text-muted">مدیریت آگهی‌های خودرو — {{ number_format($posts->total()) }} آگهی</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.post.index') }}" class="flex flex-wrap items-center gap-2">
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
                    <label><span class="sr-only">وضعیت تایید</span>
                        <select name="status" class="field w-40 py-2.5" onchange="this.form.submit()">
                            <option value="" @selected($status === '')>همه وضعیت‌ها</option>
                            <option value="1" @selected($status === '1')>تاییدشده</option>
                            <option value="0" @selected($status === '0')>تاییدنشده</option>
                        </select>
                    </label>
                    <button type="submit" class="btn btn-ghost py-2.5">جستجو</button>
                </form>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[60rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">خودرو</th>
                        <th scope="col" class="th">فروشنده</th>
                        <th scope="col" class="th">قیمت</th>
                        <th scope="col" class="th">رنگ</th>
                        <th scope="col" class="th">شهر</th>
                        <th scope="col" class="th">وضعیت</th>
                        <th scope="col" class="th">تاریخ ثبت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($posts as $post)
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
                                        <span class="font-bold">{{ $post->car?->name ?? trim(($post->brand ?? '').' '.($post->model ?? '')) ?: '—' }}</span>
                                        <span class="block text-xs text-muted">{{ $post->company?->persian_name ?? ($post->brand ?? '—') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="td">{{ $post->user?->name ?: ($post->user?->profileName() ?? '—') }}</td>
                            <td class="td">
                                @if ($post->price !== null)
                                    <span class="font-bold">{{ number_format($post->price) }}</span>
                                    <span class="text-xs text-muted">تومان</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="td">{{ $post->color }}</td>
                            <td class="td">{{ $post->city }}</td>
                            <td class="td">
                                <div class="flex flex-wrap items-center gap-1">
                                    @if ($post->isApproved())
                                        <span class="badge badge-active">تاییدشده</span>
                                    @else
                                        <span class="badge badge-danger">تاییدنشده</span>
                                    @endif
                                    @if ($post->soled)
                                        <span class="badge badge-sold">فروخته‌شده</span>
                                    @endif
                                    @if ($post->cancelled)
                                        <span class="badge badge-sold">لغوشده</span>
                                    @endif
                                </div>
                            </td>
                            <td class="td"><span class="text-muted">{{ $post->created_at->format('Y/m/d') }}</span></td>
                            <td class="td">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.post.show', $post) }}" title="مشاهده" aria-label="مشاهده"
                                        class="action-btn action-view"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg></a>
                                    <a href="{{ route('admin.post.images', $post) }}" title="تصاویر آگهی"
                                        aria-label="تصاویر آگهی" class="action-btn action-edit"><svg class="h-4 w-4"
                                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <rect width="18" height="18" x="3" y="3" rx="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                        </svg></a>
                                    @if ($post->isApproved())
                                        <form method="POST" action="{{ route('admin.post.disapprove', $post) }}" class="inline">
                                            @csrf
                                            <button type="submit" title="لغو تایید" aria-label="لغو تایید"
                                                class="action-btn action-delete"><svg class="h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M18 6 6 18" />
                                                    <path d="m6 6 12 12" />
                                                </svg></button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('admin.post.approve', $post) }}" class="inline">
                                            @csrf
                                            <button type="submit" title="تایید" aria-label="تایید"
                                                class="action-btn action-view"><svg class="h-4 w-4"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M20 6 9 17l-5-5" />
                                                </svg></button>
                                        </form>
                                    @endif
                                    @if (auth()->user()->isSuperAdmin())
<form method="POST" action="{{ route('admin.post.destroy', $post) }}" class="inline"
                                        data-confirm-delete data-confirm-title="حذف آگهی"
                                        data-confirm-message="آگهی «{{ $post->label() }}» حذف شود؟ این عملیات قابل بازگشت نیست.">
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
                                @if ($status === '0')
                                    هیچ آگهی تاییدنشده‌ای وجود ندارد.
                                @elseif ($status === '1')
                                    هیچ آگهی تاییدشده‌ای وجود ندارد.
                                @else
                                    هیچ آگهی‌ای ثبت نشده است.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
            <p class="text-xs text-muted">
                @if ($posts->total() > 0)
                    نمایش {{ $posts->firstItem() }} تا {{ $posts->lastItem() }} از {{ $posts->total() }} آگهی
                @else
                    نمایش ۰ آگهی
                @endif
            </p>
            @if ($posts->lastPage() > 1)
                <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                    @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            @if ($page === $posts->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>
@endsection
