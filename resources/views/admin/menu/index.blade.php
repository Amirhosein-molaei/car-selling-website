@extends('admin.master')

@section('title', 'لیست منوها')
@section('heading', 'منوها')

@section('content')
    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">منوها</h2>
                <p class="mt-1 text-xs text-muted">مدیریت منوهای سایت — {{ number_format($menus->total()) }} منو</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.menu.index') }}" class="flex items-center gap-2">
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
                <a href="{{ route('admin.menu.create') }}" class="btn btn-primary py-2.5"><svg class="h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>منوی جدید</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">نام منو</th>
                        <th scope="col" class="th">آدرس</th>
                        <th scope="col" class="th">وضعیت</th>
                        <th scope="col" class="th">تاریخ ثبت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($menus as $menu)
                        <tr class="transition-colors hover:bg-bg/70">
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <span class="icon-tile h-9 w-9 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                            class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 6h16" />
                                            <path d="M4 12h16" />
                                            <path d="M4 18h16" />
                                        </svg></span>
                                    <span class="font-bold">{{ $menu->name }}</span>
                                </div>
                            </td>
                            <td class="td"><code class="rounded-lg bg-bg px-2 py-1 text-xs" dir="ltr">{{ $menu->url }}</code></td>
                            <td class="td">
                                @if ($menu->status)
                                    <span class="badge badge-active">فعال</span>
                                @else
                                    <span class="badge badge-danger">غیرفعال</span>
                                @endif
                            </td>
                            <td class="td"><span class="text-muted">{{ $menu->created_at->format('Y/m/d') }}</span></td>
                            <td class="td">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.menu.show', $menu) }}" title="مشاهده" aria-label="مشاهده"
                                        class="action-btn action-view"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg></a>
                                    <a href="{{ route('admin.menu.edit', $menu) }}" title="ویرایش" aria-label="ویرایش"
                                        class="action-btn action-edit"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                            <path d="m15 5 4 4" />
                                        </svg></a>
                                    @if (auth()->user()->isSuperAdmin())
<form method="POST" action="{{ route('admin.menu.destroy', $menu) }}" class="inline"
                                        data-confirm-delete data-confirm-title="حذف منو"
                                        data-confirm-message="منوی «{{ $menu->name }}» حذف شود؟ این عملیات قابل بازگشت نیست.">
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
                            <td colspan="5" class="td py-10 text-center text-muted">
                                هیچ منویی ثبت نشده است.
                                <a href="{{ route('admin.menu.create') }}" class="accent-text font-bold hover:underline">اولین منو را ثبت کن</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
            <p class="text-xs text-muted">
                @if ($menus->total() > 0)
                    نمایش {{ $menus->firstItem() }} تا {{ $menus->lastItem() }} از {{ $menus->total() }} منو
                @else
                    نمایش ۰ منو
                @endif
            </p>
            @if ($menus->lastPage() > 1)
                <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                    @foreach ($menus->getUrlRange(1, $menus->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            @if ($page === $menus->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>
@endsection
