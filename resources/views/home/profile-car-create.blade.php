@extends('home.master')

@section('title', 'ثبت آگهی جدید')
@section('account-href', 'profile.html')
@section('account-label', 'حساب کاربری')

@push('scripts')
        <script src="{{ asset('js/imagePreview.js') }}" defer></script>
@endpush

@section('content')
            <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
    @include('home.partials.profile-sidebar', ['active' => 'profile-car-create'])


                <div class="min-w-0 space-y-6">
                    <div data-reveal class="reveal">
                        <h1 class="text-2xl font-black sm:text-3xl">ثبت آگهی جدید</h1>
                        <p class="mt-2 text-sm text-muted">مشخصات خودرو را کامل وارد کن تا آگهی‌ات سریع‌تر دیده شود.</p>
                    </div>

                    <form method="POST" action="#" enctype="multipart/form-data" class="space-y-6">
                        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
                            <h2 class="mb-6 flex items-center gap-3 text-lg font-black">
                                <span
                                    class="grid h-8 w-8 place-items-center rounded-lg bg-mint-400 text-sm text-navy-900">۱</span>
                                مشخصات خودرو
                            </h2>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="block ">
                                    <span class="mb-2 block text-xs font-bold text-muted">برند</span>
                                    <select name="brand" required class="field">
                                        <option value="">انتخاب کن</option>
                                        <option>پژو</option>
                                        <option>سمند</option>
                                        <option>تویوتا</option>
                                        <option>هیوندای</option>
                                        <option>کیا</option>
                                        <option>رنو</option>
                                        <option>چری</option>
                                        <option>جک</option>
                                    </select>
                                </label>
                                <label class="block ">
                                    <span class="mb-2 block text-xs font-bold text-muted">مدل</span>
                                    <select name="model" required class="field">
                                        <option value="">انتخاب کن</option>
                                        <option>۲۰۶</option>
                                        <option>۲۰۷</option>
                                        <option>پارس</option>
                                        <option>۴۰۵</option>
                                    </select>
                                </label>
                                <label class="block ">
                                    <span class="mb-2 block text-xs font-bold text-muted">سال ساخت</span>
                                    <select name="year" required class="field">
                                        <option value="">انتخاب کن</option>
                                        <option>۱۴۰۳</option>
                                        <option>۱۴۰۲</option>
                                        <option>۱۴۰۱</option>
                                        <option>۱۴۰۰</option>
                                        <option>۱۳۹۹</option>
                                        <option>۱۳۹۸</option>
                                        <option>۱۳۹۷</option>
                                        <option>۱۳۹۶</option>
                                        <option>۱۳۹۵</option>
                                        <option>۱۳۹۴</option>
                                        <option>۱۳۹۳</option>
                                        <option>۱۳۹۲</option>
                                        <option>۱۳۹۱</option>
                                        <option>۱۳۹۰</option>
                                    </select>
                                </label>
                                <label class="block ">
                                    <span class="mb-2 block text-xs font-bold text-muted">کارکرد (کیلومتر)</span>
                                    <input type="text" inputmode="numeric" name="mileage" required
                                        placeholder="مثلاً ۱۸۰۰۰" class="input">
                                </label>
                                <label class="block ">
                                    <span class="mb-2 block text-xs font-bold text-muted">نوع بدنه</span>
                                    <select name="body" class="field">
                                        <option>سدان</option>
                                        <option>شاسی‌بلند</option>
                                        <option>هاچ‌بک</option>
                                        <option>کوپه</option>
                                        <option>وانت</option>
                                    </select>
                                </label>
                                <label class="block ">
                                    <span class="mb-2 block text-xs font-bold text-muted">سوخت</span>
                                    <select name="fuel" class="field">
                                        <option>بنزین</option>
                                        <option>دوگانه‌سوز</option>
                                        <option>هیبرید</option>
                                        <option>برقی</option>
                                        <option>دیزل</option>
                                    </select>
                                </label>
                                <fieldset class="sm:col-span-2">
                                    <legend class="mb-2 text-xs font-bold text-muted">گیربکس</legend>
                                    <div class="flex flex-wrap gap-2">
                                        <label><input type="radio" name="gearbox" value="اتوماتیک" class="peer sr-only"
                                                checked><span class="chip">اتوماتیک</span></label>
                                        <label><input type="radio" name="gearbox" value="دنده‌ای"
                                                class="peer sr-only"><span class="chip">دنده‌ای</span></label>
                                    </div>
                                </fieldset>
                                <fieldset class="sm:col-span-2">
                                    <legend class="mb-2 text-xs font-bold text-muted">رنگ بدنه</legend>
                                    <div class="flex flex-wrap gap-2">
                                        <label title="سفید"><input type="radio" name="color" value="white"
                                                class="peer sr-only" checked><span class="swatch"
                                                style="background: #ffffff"></span><span
                                                class="sr-only">سفید</span></label>
                                        <label title="مشکی"><input type="radio" name="color" value="black"
                                                class="peer sr-only"><span class="swatch"
                                                style="background: #111827"></span><span
                                                class="sr-only">مشکی</span></label>
                                        <label title="نقره‌ای"><input type="radio" name="color" value="silver"
                                                class="peer sr-only"><span class="swatch"
                                                style="background: #c0c5ce"></span><span
                                                class="sr-only">نقره‌ای</span></label>
                                        <label title="خاکستری"><input type="radio" name="color" value="gray"
                                                class="peer sr-only"><span class="swatch"
                                                style="background: #6b7280"></span><span
                                                class="sr-only">خاکستری</span></label>
                                        <label title="آبی"><input type="radio" name="color" value="blue"
                                                class="peer sr-only"><span class="swatch"
                                                style="background: #2a4699"></span><span
                                                class="sr-only">آبی</span></label>
                                        <label title="قرمز"><input type="radio" name="color" value="red"
                                                class="peer sr-only"><span class="swatch"
                                                style="background: #b91c1c"></span><span
                                                class="sr-only">قرمز</span></label>
                                    </div>
                                </fieldset>
                            </div>
                        </section>

                        <section data-reveal class="card reveal p-6" style="transition-delay: 80ms">
                            <h2 class="mb-6 flex items-center gap-3 text-lg font-black">
                                <span
                                    class="grid h-8 w-8 place-items-center rounded-lg bg-mint-400 text-sm text-navy-900">۲</span>
                                قیمت و موقعیت
                            </h2>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="block ">
                                    <span class="mb-2 block text-xs font-bold text-muted">قیمت (تومان)</span>
                                    <input type="text" inputmode="numeric" name="price" required
                                        placeholder="مثلاً ۱۱۵۰۰۰۰۰۰۰" class="input">
                                </label>
                                <label class="block ">
                                    <span class="mb-2 block text-xs font-bold text-muted">شهر</span>
                                    <select name="city" required class="field">
                                        <option>تهران</option>
                                        <option>اصفهان</option>
                                        <option>شیراز</option>
                                        <option>مشهد</option>
                                        <option>تبریز</option>
                                        <option>کرج</option>
                                    </select>
                                </label>
                                <label class="block sm:col-span-2">
                                    <span class="mb-2 block text-xs font-bold text-muted">محله (اختیاری)</span>
                                    <input type="text" name="district" placeholder="مثلاً سعادت‌آباد" class="input">
                                </label>
                            </div>
                        </section>

                        <section data-reveal class="card reveal p-6" style="transition-delay: 160ms">
                            <h2 class="mb-6 flex items-center gap-3 text-lg font-black">
                                <span
                                    class="grid h-8 w-8 place-items-center rounded-lg bg-mint-400 text-sm text-navy-900">۳</span>
                                توضیحات و امکانات
                            </h2>
                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="block sm:col-span-2">
                                    <span class="mb-2 block text-xs font-bold text-muted">توضیحات</span>
                                    <textarea name="description" rows="5"
                                        placeholder="وضعیت بدنه، سرویس‌ها، بیمه و هر نکته‌ای که خریدار باید بداند…"
                                        class="input leading-7"></textarea>
                                </label>
                                <fieldset class="sm:col-span-2">
                                    <legend class="mb-2 text-xs font-bold text-muted">امکانات</legend>
                                    <div class="flex flex-wrap gap-2">
                                        <label><input type="checkbox" name="features[]" value="سقف پانوراما"
                                                class="peer sr-only"><span class="chip">سقف پانوراما</span></label>
                                        <label><input type="checkbox" name="features[]" value="دوربین دنده عقب"
                                                class="peer sr-only"><span class="chip">دوربین دنده عقب</span></label>
                                        <label><input type="checkbox" name="features[]" value="کروز کنترل"
                                                class="peer sr-only"><span class="chip">کروز کنترل</span></label>
                                        <label><input type="checkbox" name="features[]" value="سنسور پارک"
                                                class="peer sr-only"><span class="chip">سنسور پارک</span></label>
                                        <label><input type="checkbox" name="features[]" value="صندلی گرم‌کن‌دار"
                                                class="peer sr-only"><span class="chip">صندلی گرم‌کن‌دار</span></label>
                                        <label><input type="checkbox" name="features[]" value="کیلس استارت"
                                                class="peer sr-only"><span class="chip">کیلس استارت</span></label>
                                    </div>
                                </fieldset>
                            </div>
                        </section>

                        <section data-reveal class="card reveal p-6" style="transition-delay: 240ms">
                            <h2 class="mb-6 flex items-center gap-3 text-lg font-black">
                                <span
                                    class="grid h-8 w-8 place-items-center rounded-lg bg-mint-400 text-sm text-navy-900">۴</span>
                                تصاویر خودرو
                            </h2>
                            <div data-image-preview>
                                <label
                                    class="group flex cursor-pointer flex-col items-center gap-3 rounded-2xl border-2 border-dashed border-line p-8 text-center transition hover:border-mint-400 hover:bg-mint-400/5">
                                    <span
                                        class="icon-tile bg-mint-400/15 text-mint-600 transition-transform duration-300 group-hover:-translate-y-1 group-hover:scale-110 dark:text-mint-400"><svg
                                            class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M16 5h6" />
                                            <path d="M19 2v6" />
                                            <path d="M21 11.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7.5" />
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                            <circle cx="9" cy="9" r="2" />
                                        </svg></span>
                                    <span class="text-sm font-bold">عکس‌ها را انتخاب کن</span>
                                    <span class="text-xs text-muted">حداکثر ۱۰ عکس، فرمت JPG یا PNG</span>
                                    <input data-preview-input type="file" name="photos[]" accept="image/jpeg,image/png"
                                        multiple class="sr-only">
                                </label>

                                <ul data-preview-list class="mt-4 grid grid-cols-3 gap-3 empty:hidden sm:grid-cols-5">
                                </ul>

                                <template data-preview-template>
                                    <li class="h-20 overflow-hidden rounded-xl border border-line">
                                        <img src="" alt="" class="h-full w-full object-cover">
                                    </li>
                                </template>
                            </div>
                        </section>

                        <div class="flex flex-wrap justify-end gap-3">
                            <a href="profile-cars.html" class="btn btn-ghost">انصراف</a>
                            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>ثبت آگهی</button>
                        </div>
                    </form>
                </div>
            </div>
@endsection
