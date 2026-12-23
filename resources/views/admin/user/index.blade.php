@extends('admin.master')

@section('title', 'کاربران')
@section('heading', 'کاربران')

@section('content')
    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">کاربران</h2>
                <p class="mt-1 text-xs text-muted">
                    مدیریت دسترسی‌ها — {{ number_format($users->total()) }} کاربر
                </p>
            </div>
            <form method="GET" action="{{ route('admin.user.index') }}" class="flex items-center gap-2">
                <label class="relative"><span class="sr-only">جستجو</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="نام، شماره یا کد ملی…"
                        class="input w-56 py-2.5 pe-10">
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
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[60rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">کاربر</th>
                        <th scope="col" class="th">شماره موبایل</th>
                        <th scope="col" class="th">کد ملی</th>
                        <th scope="col" class="th">نقش</th>
                        <th scope="col" class="th">تاریخ عضویت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($users as $user)
                        @php
                            $isOwner = $user->isOwner();
                            $isSuper = $user->isSuperAdmin();
                            $isAdmin = !$isSuper && $user->isAdmin();
                            $isSelf = auth()->id() === $user->id;
                            $canAct = !$isOwner && !$isSelf;
                        @endphp
                        <tr class="transition-colors hover:bg-bg/70">
                            <td class="td">
                                <span class="font-bold">{{ $user->fullName() }}</span>
                            </td>
                            <td class="td"><bdi dir="ltr">{{ $user->phone }}</bdi></td>
                            <td class="td">
                                @if ($user->national_code)
                                    <bdi dir="ltr">{{ $user->national_code }}</bdi>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="td">
                                @if ($isOwner)
                                    <span class="badge badge-sold">مالک سایت</span>
                                @elseif ($isSuper)
                                    <span class="badge badge-active">مدیر ارشد</span>
                                @elseif ($isAdmin)
                                    <span class="badge badge-active">مدیر</span>
                                @else
                                    <span class="badge badge-sold">کاربر</span>
                                @endif
                            </td>
                            <td class="td"><span class="text-muted">{{ $user->created_at->format('Y/m/d') }}</span></td>
                            <td class="td">
                                <div class="flex flex-wrap items-center justify-center gap-1.5">
                                    @if ($canAct)
                                        @if (!$isSuper)
                                            @if ($isAdmin)
                                                <form method="POST" action="{{ route('admin.user.remove-admin', $user) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-ghost px-3 py-1.5 text-xs">گرفتن دسترسی مدیر</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.user.give-admin', $user) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary px-3 py-1.5 text-xs">مدیر کردن</button>
                                                </form>
                                            @endif
                                        @endif

                                        @if (auth()->user()->isOwner())
                                            @if ($isSuper)
                                                <form method="POST" action="{{ route('admin.user.remove-super-admin', $user) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-ghost px-3 py-1.5 text-xs">گرفتن دسترسی مدیر ارشد</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.user.give-super-admin', $user) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary px-3 py-1.5 text-xs">مدیر ارشد کردن</button>
                                                </form>
                                            @endif
                                        @endif
                                    @else
                                        <span class="text-xs text-muted">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="td py-10 text-center text-muted">
                                کاربری پیدا نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
            <p class="text-xs text-muted">
                @if ($users->total() > 0)
                    نمایش {{ $users->firstItem() }} تا {{ $users->lastItem() }} از {{ $users->total() }} کاربر
                @else
                    نمایش ۰ کاربر
                @endif
            </p>
            @if ($users->lastPage() > 1)
                <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                    @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                            @if ($page === $users->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </section>
@endsection
