@extends('admin.master')

@section('title', 'پشتیبانی')
@section('heading', 'پشتیبانی')

@section('content')
    <div class="grid grid-cols-2 gap-4 xl:grid-cols-5">
        <div data-reveal class="card reveal p-5">
            <p class="text-xs text-muted">همه گفتگوها</p>
            <p class="mt-2 text-2xl font-black">{{ number_format($counts['all']) }}</p>
        </div>
        <div data-reveal class="card reveal p-5">
            <p class="text-xs text-muted">دیده‌نشده</p>
            <p class="mt-2 text-2xl font-black text-rose-500">{{ number_format($counts['unseen']) }}</p>
        </div>
        <div data-reveal class="card reveal p-5">
            <p class="text-xs text-muted">دیده‌شده</p>
            <p class="mt-2 text-2xl font-black text-amber-500">{{ number_format($counts['seen']) }}</p>
        </div>
        <div data-reveal class="card reveal p-5">
            <p class="text-xs text-muted">پاسخ‌داده‌شده</p>
            <p class="mt-2 text-2xl font-black text-mint-600 dark:text-mint-400">{{ number_format($counts['answered']) }}</p>
        </div>
        <div data-reveal class="card reveal p-5">
            <p class="text-xs text-muted">بسته‌شده</p>
            <p class="mt-2 text-2xl font-black text-muted">{{ number_format($counts['finished']) }}</p>
        </div>
    </div>

    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">گفتگوهای پشتیبانی</h2>
                <p class="mt-1 text-xs text-muted">پیام‌های کاربران — {{ number_format($conversations->total()) }} گفتگو</p>
            </div>
            <form method="GET" action="{{ route('admin.support.index') }}" class="flex flex-wrap items-center gap-2">
                <label class="relative"><span class="sr-only">جستجو</span>
                    <input type="search" name="q" value="{{ $search }}" placeholder="نام، شماره یا متن پیام…"
                        class="input w-56 py-2.5 pe-10">
                    <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-muted"><svg
                            class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m21 21-4.34-4.34" />
                            <circle cx="11" cy="11" r="8" />
                        </svg></span>
                </label>
                <label><span class="sr-only">وضعیت</span>
                    <select name="status" class="field w-40 py-2.5" onchange="this.form.submit()">
                        <option value="" @selected($status === '')>همه وضعیت‌ها</option>
                        <option value="unseen" @selected($status === 'unseen')>دیده‌نشده</option>
                        <option value="seen" @selected($status === 'seen')>دیده‌شده</option>
                        <option value="answered" @selected($status === 'answered')>پاسخ‌داده‌شده</option>
                        <option value="finished" @selected($status === 'finished')>بسته‌شده</option>
                    </select>
                </label>
                <button type="submit" class="btn btn-ghost py-2.5">جستجو</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[55rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">کاربر</th>
                        <th scope="col" class="th">آخرین پیام</th>
                        <th scope="col" class="th">وضعیت</th>
                        <th scope="col" class="th">آخرین بروزرسانی</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($conversations as $conversation)
                        <tr class="transition-colors hover:bg-bg/70">
                            <td class="td">
                                <span class="font-bold">{{ $conversation->user?->profileName() ?? 'کاربر مهمان' }}</span>
                                @if ($conversation->user?->phone)
                                    <span class="block text-xs text-muted" dir="ltr">{{ $conversation->user->phone }}</span>
                                @endif
                            </td>
                            <td class="td">
                                @if ($conversation->latestMessage)
                                    @if (filled($conversation->latestMessage->body))
                                        <span class="block max-w-xs truncate text-muted"
                                            title="{{ $conversation->latestMessage->body }}">{{ $conversation->latestMessage->body }}</span>
                                    @else
                                        <span class="text-muted">تصویر</span>
                                    @endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="td">
                                <span class="{{ $conversation->statusBadgeClass() }}">{{ $conversation->statusLabel() }}</span>
                            </td>
                            <td class="td">
                                <span
                                    class="text-muted">{{ ($conversation->last_message_at ?? $conversation->created_at)?->format('Y/m/d H:i') }}</span>
                            </td>
                            <td class="td">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.support.show', $conversation) }}"
                                        class="btn btn-ghost px-3 py-1.5 text-xs">مشاهده و پاسخ</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="td text-center text-muted">گفتگویی یافت نشد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($conversations->hasPages())
            <div class="border-t border-line p-4">{{ $conversations->links() }}</div>
        @endif
    </section>
@endsection
