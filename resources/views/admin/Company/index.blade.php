@extends('admin.master')

@section('title', 'لیست کمپانی ها')
@section('heading', 'شرکت های سازنده')

@section('content')
    <section data-reveal class="card reveal overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div>
                <h2 class="text-lg font-black">آخرین آگهی‌ها</h2>
                <p class="mt-1 text-xs text-muted">مدیریت آگهی‌های ثبت‌شده</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <label class="relative"><span class="sr-only">جستجو</span>
                    <input type="search" placeholder="جستجو…" class="input w-48 py-2.5 pe-10">
                    <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-muted"><svg
                            class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m21 21-4.34-4.34" />
                            <circle cx="11" cy="11" r="8" />
                        </svg></span>
                </label>
                <a href="#" class="btn btn-primary py-2.5"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>خودروی جدید</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[40rem] text-sm">
                <thead class="bg-bg text-xs text-muted">
                    <tr>
                        <th scope="col" class="th">خودرو</th>
                        <th scope="col" class="th">فروشنده</th>
                        <th scope="col" class="th">قیمت</th>
                        <th scope="col" class="th">وضعیت</th>
                        <th scope="col" class="th">تاریخ ثبت</th>
                        <th scope="col" class="th text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-sky-500/15 text-sky-600 dark:text-sky-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">پژو ۲۰۷ پانوراما</span></div>
                        </td>
                        <td class="td">علی محمدی</td>
                        <td class="td"><span class="font-bold">۱٬۱۵۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-active">فعال</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۵</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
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
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">هیوندای توسان</span></div>
                        </td>
                        <td class="td">سارا کریمی</td>
                        <td class="td"><span class="font-bold">۳٬۸۵۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-pending">در انتظار</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۴</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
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
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-plum-500/15 text-plum-500 dark:bg-plum-500/30 dark:text-white"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">چری تیگو ۸ پرو</span></div>
                        </td>
                        <td class="td">رضا احمدی</td>
                        <td class="td"><span class="font-bold">۲٬۴۸۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-active">فعال</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۳</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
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
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-amber-500/15 text-amber-600 dark:text-amber-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">تویوتا کمری</span></div>
                        </td>
                        <td class="td">مریم حسینی</td>
                        <td class="td"><span class="font-bold">۴٬۲۰۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-sold">فروخته‌شده</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۱</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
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
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-sky-500/15 text-sky-600 dark:text-sky-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">سمند سورن پلاس</span></div>
                        </td>
                        <td class="td">حسین رضایی</td>
                        <td class="td"><span class="font-bold">۷۲۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-danger">رد شده</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۲۰</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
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
                            </div>
                        </td>
                    </tr>
                    <tr class="transition-colors hover:bg-bg/70">
                        <td class="td">
                            <div class="flex items-center gap-3"><span
                                    class="icon-tile h-9 w-9 bg-mint-400/15 text-mint-600 dark:text-mint-400"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                        <path d="M7 14h.01" />
                                        <path d="M17 14h.01" />
                                        <rect width="18" height="8" x="3" y="10" rx="2" />
                                        <path d="M5 18v2" />
                                        <path d="M19 18v2" />
                                    </svg></span><span class="font-bold">کیا سراتو</span></div>
                        </td>
                        <td class="td">نگار موسوی</td>
                        <td class="td"><span class="font-bold">۲٬۶۵۰٬۰۰۰٬۰۰۰</span> <span
                                class="text-xs text-muted">تومان</span></td>
                        <td class="td"><span class="badge badge-active">فعال</span></td>
                        <td class="td"><span class="text-muted">۱۴۰۳/۰۹/۱۹</span></td>
                        <td class="td">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="#" title="مشاهده" aria-label="مشاهده" class="action-btn action-view"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></a>
                                <a href="#" title="ویرایش" aria-label="ویرایش" class="action-btn action-edit"><svg
                                        class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                                        <path d="m15 5 4 4" />
                                    </svg></a>
                                <button type="button" title="حذف" aria-label="حذف"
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
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="flex flex-col items-center justify-between gap-3 border-t border-line p-4 sm:flex-row">
            <p class="text-xs text-muted">نمایش ۱ تا ۶ از ۴۸ آگهی</p>
            <nav aria-label="صفحه‌بندی" class="flex flex-wrap items-center justify-center gap-1.5">
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                    aria-label="صفحه قبل"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg></a>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                    aria-current="page">۱</a>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۲</a>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۳</a>
                <span class="px-1 text-muted">…</span>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900">۸</a>
                <a href="#"
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-line px-2.5 text-sm font-bold transition hover:border-mint-400 aria-[current=page]:border-transparent aria-[current=page]:bg-navy-700 aria-[current=page]:text-white dark:aria-[current=page]:bg-mint-400 dark:aria-[current=page]:text-navy-900"
                    aria-label="صفحه بعد"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg></a>
            </nav>
        </div>
    </section>
@endsection
