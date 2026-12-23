@extends('admin.master')

@section('title', 'تنظیمات')
@section('heading', 'تنظیمات')

@section('content')
    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">تنظیمات سایت</h2>
                <p class="mt-1 text-xs text-muted">
                    @if ($setting)
                        اطلاعات کلی سایت. فقط یک رکورد تنظیمات وجود دارد.
                    @else
                        هنوز تنظیماتی ثبت نشده است.
                    @endif
                </p>
            </div>
            @if (!$setting)
                <a href="{{ route('admin.setting.create') }}" class="btn btn-primary py-2.5"><svg class="h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>ایجاد تنظیمات</a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[48rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">عنوان</th>
                        <th scope="col" class="th">توضیحات</th>
                        <th scope="col" class="th">لوگو</th>
                        <th scope="col" class="th">آیکون</th>
                        <th scope="col" class="th">تاریخ ثبت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @if ($setting)
                        <tr class="transition-colors hover:bg-bg/70">
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <span class="icon-tile h-9 w-9 bg-plum-500/15 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                                            class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg></span>
                                    <span class="font-bold">{{ $setting->title ?: 'بدون عنوان' }}</span>
                                </div>
                            </td>
                            <td class="td">
                                <span class="block max-w-[16rem] truncate text-muted">{{ $setting->description ?: '—' }}</span>
                            </td>
                            <td class="td">
                                @if ($setting->logo)
                                    <img src="{{ Storage::disk('public')->url($setting->logo) }}" alt="لوگو"
                                        class="h-9 w-9 rounded-lg border border-line object-cover">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="td">
                                @if ($setting->icon)
                                    <img src="{{ Storage::disk('public')->url($setting->icon) }}" alt="آیکون"
                                        class="h-9 w-9 rounded-lg border border-line object-cover">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="td"><span class="text-muted">{{ $setting->created_at->format('Y/m/d') }}</span></td>
                            <td class="td">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.setting.show', $setting) }}" title="مشاهده" aria-label="مشاهده"
                                        class="action-btn action-view"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg></a>
                                    <a href="{{ route('admin.setting.edit', $setting) }}" title="ویرایش" aria-label="ویرایش"
                                        class="action-btn action-edit"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                            <path d="m15 5 4 4" />
                                        </svg></a>
                                    @if (auth()->user()->isSuperAdmin())
<form method="POST" action="{{ route('admin.setting.destroy', $setting) }}" class="inline"
                                        data-confirm-delete data-confirm-title="حذف تنظیمات"
                                        data-confirm-message="تنظیمات «{{ $setting->title ?: 'بدون عنوان' }}» حذف شود؟ این عملیات قابل بازگشت نیست.">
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
                    @else
                        <tr>
                            <td colspan="6" class="td py-10 text-center text-muted">
                                هیچ تنظیماتی ثبت نشده است.
                                <a href="{{ route('admin.setting.create') }}" class="accent-text font-bold hover:underline">تنظیمات را ایجاد کن</a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
@endsection
