{{-- Form template: copy the sections/fields you need into your own forms. --}}
@extends('admin.master')

@section('title', 'فرم نمونه')
@section('heading', 'فرم نمونه')

@push('scripts')
    <script src="{{ asset('js/imagePreview.js') }}" defer></script>
@endpush

@section('content')
    <form method="POST" action="#" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">ورودی‌های متنی</h2>
            <p class="mb-6 mt-1 text-xs text-muted">متن، ایمیل، موبایل، رمز، عدد، آیکون‌دار و حالت‌های مختلف</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">متن ساده <span class="text-rose-500">*</span></span>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="مثلاً ماشین‌بان" class="input">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">ایمیل</span>
                    <input type="email" name="email" dir="ltr" placeholder="info@example.com" class="input text-start">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">شماره موبایل</span>
                    <input type="tel" name="phone" dir="ltr" inputmode="numeric" maxlength="11" placeholder="09123456789" class="input text-center tracking-widest">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">رمز عبور</span>
                    <input type="password" name="password" dir="ltr" autocomplete="new-password" class="input">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">آدرس وب‌سایت</span>
                    <input type="url" name="website" dir="ltr" placeholder="https://" class="input text-start">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">عدد</span>
                    <input type="number" name="count" min="0" step="1" class="input">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">ورودی با آیکون</span>
                    <div class="relative"><input type="search" name="q" placeholder="جستجو…" class="input pe-10"><span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-muted"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 21-4.34-4.34" /><circle cx="11" cy="11" r="8" /></svg></span></div>
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">فقط خواندنی</span>
                    <input type="text" value="این مقدار قابل تغییر نیست" readonly class="input cursor-not-allowed opacity-70">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">غیرفعال</span>
                    <input type="text" value="غیرفعال" disabled class="input cursor-not-allowed opacity-50">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">حالت خطا</span>
                    <input type="text" name="invalid" value="مقدار نادرست" aria-invalid="true" class="input !border-rose-500 focus:!ring-rose-500">
                    {{-- Laravel: @error('invalid') ... @enderror --}}
                    <span class="mt-1.5 flex items-center gap-1 text-xs font-bold text-rose-500"><svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10" /><line x1="12" x2="12" y1="8" y2="12" /><line x1="12" x2="12.01" y1="16" y2="16" /></svg>این فیلد معتبر نیست.</span>
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">متن چندخطی</span>
                    <textarea name="description" rows="4" placeholder="توضیحات…" class="input leading-7"></textarea>
                    <span class="mt-1.5 block text-xs text-muted">برای متن‌های طولانی</span>
                </label>
            </div>
        </section>
        <section data-reveal class="card reveal p-6" style="transition-delay: 60ms">
            <h2 class="text-lg font-black">انتخاب‌ها</h2>
            <p class="mb-6 mt-1 text-xs text-muted">لیست کشویی، رادیو، چک‌باکس، چیپ، رنگ و کلید روشن/خاموش</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">لیست کشویی <span class="text-rose-500">*</span></span>
                    <select name="select" required class="field"><option value="">انتخاب کنید</option><option value="1">گزینه اول</option><option value="2">گزینه دوم</option><option value="3">گزینه سوم</option></select>
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">لیست کشویی گروه‌بندی‌شده</span>
                    <select name="grouped" class="field"><optgroup label="گروه اول"><option>مورد ۱</option><option>مورد ۲</option></optgroup><optgroup label="گروه دوم"><option>مورد ۳</option></optgroup></select>
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">انتخاب چندتایی</span>
                    <select name="multi[]" multiple size="4" class="field !bg-none !pl-4"><option value="1">گزینه اول</option><option value="2">گزینه دوم</option><option value="3">گزینه سوم</option></select>
                    <span class="mt-1.5 block text-xs text-muted">با نگه داشتن Ctrl چند مورد انتخاب کنید</span>
                </label>
                <fieldset class="sm:col-span-1">
                    <legend class="mb-2 text-xs font-bold text-muted">دکمه رادیویی (کلاسیک)</legend>
                    <div class="flex flex-wrap gap-2">
                        <label class="flex items-center gap-2 text-sm"><input type="radio" name="radio" value="1" class="checkbox rounded-full" checked>گزینه اول</label>
                        <label class="flex items-center gap-2 text-sm"><input type="radio" name="radio" value="2" class="checkbox rounded-full">گزینه دوم</label>
                        <label class="flex items-center gap-2 text-sm"><input type="radio" name="radio" value="3" class="checkbox rounded-full">گزینه سوم</label>
                    </div>
                </fieldset>
                <fieldset class="sm:col-span-1">
                    <legend class="mb-2 text-xs font-bold text-muted">چک‌باکس (کلاسیک)</legend>
                    <div class="flex flex-wrap gap-2">
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="agree" value="1" class="checkbox">با قوانین موافقم</label>
                        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="news" value="1" class="checkbox" checked>دریافت خبرنامه</label>
                    </div>
                </fieldset>
                <fieldset class="sm:col-span-2">
                    <legend class="mb-2 text-xs font-bold text-muted">انتخاب تکی (چیپ)</legend>
                    <div class="flex flex-wrap gap-2">
                        <label><input type="radio" name="chip_one" value="1" class="peer sr-only" checked><span class="chip">گزینه اول</span></label><label><input type="radio" name="chip_one" value="2" class="peer sr-only"><span class="chip">گزینه دوم</span></label><label><input type="radio" name="chip_one" value="3" class="peer sr-only"><span class="chip">گزینه سوم</span></label>
                    </div>
                </fieldset>
                <fieldset class="sm:col-span-2">
                    <legend class="mb-2 text-xs font-bold text-muted">انتخاب چندتایی (چیپ)</legend>
                    <div class="flex flex-wrap gap-2">
                        <label><input type="checkbox" name="chip_many[]" value="1" class="peer sr-only"><span class="chip">گزینه اول</span></label><label><input type="checkbox" name="chip_many[]" value="2" class="peer sr-only"><span class="chip">گزینه دوم</span></label><label><input type="checkbox" name="chip_many[]" value="3" class="peer sr-only"><span class="chip">گزینه سوم</span></label>
                    </div>
                </fieldset>
                <fieldset class="sm:col-span-2">
                    <legend class="mb-2 text-xs font-bold text-muted">انتخاب رنگ</legend>
                    <div class="flex flex-wrap gap-2">
                        <label title="سفید"><input type="radio" name="color" value="white" class="peer sr-only" checked><span class="swatch" style="background: #ffffff"></span><span class="sr-only">سفید</span></label><label title="مشکی"><input type="radio" name="color" value="black" class="peer sr-only"><span class="swatch" style="background: #111827"></span><span class="sr-only">مشکی</span></label><label title="آبی"><input type="radio" name="color" value="blue" class="peer sr-only"><span class="swatch" style="background: #2a4699"></span><span class="sr-only">آبی</span></label><label title="قرمز"><input type="radio" name="color" value="red" class="peer sr-only"><span class="swatch" style="background: #b91c1c"></span><span class="sr-only">قرمز</span></label>
                    </div>
                </fieldset>
                <label class="flex cursor-pointer items-center gap-3 text-sm font-bold sm:col-span-2"><input type="checkbox" name="active" value="1" class="peer sr-only" checked><span class="relative h-6 w-11 shrink-0 rounded-full bg-line transition peer-checked:bg-mint-400 peer-focus-visible:ring-2 peer-focus-visible:ring-mint-400 after:absolute after:start-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-all peer-checked:after:-translate-x-5"></span>کلید روشن / خاموش (فعال باشد)</label>
            </div>
        </section>
        <section data-reveal class="card reveal p-6" style="transition-delay: 120ms">
            <h2 class="text-lg font-black">تاریخ، رنگ و اسلایدر</h2>
            <p class="mb-6 mt-1 text-xs text-muted">ورودی‌های بومی مرورگر</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">تاریخ</span>
                    <input type="date" name="date" class="input">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">ساعت</span>
                    <input type="time" name="time" class="input">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">تاریخ و ساعت</span>
                    <input type="datetime-local" name="datetime" class="input">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">رنگ (انتخابگر)</span>
                    <input type="color" name="picker" value="#4ade9a" class="h-[46px] w-full cursor-pointer rounded-xl border border-line bg-bg p-1">
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">اسلایدر</span>
                    <input type="range" name="range" min="0" max="100" value="40" class="w-full accent-mint-400">
                    <span class="mt-1.5 block text-xs text-muted">مقدار بین ۰ تا ۱۰۰</span>
                </label>
            </div>
        </section>
        <section data-reveal class="card reveal p-6" style="transition-delay: 180ms">
            <h2 class="text-lg font-black">فایل‌ها</h2>
            <p class="mb-6 mt-1 text-xs text-muted">آپلود تک‌فایل و چندتصویر با پیش‌نمایش</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">آپلود تک‌فایل</span>
                    <input type="file" name="document" accept=".pdf,.doc,.docx" class="input cursor-pointer file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-mint-400 file:px-4 file:py-2 file:text-xs file:font-bold file:text-navy-900">
                    <span class="mt-1.5 block text-xs text-muted">PDF یا Word، حداکثر ۲ مگابایت</span>
                </label>

                <div data-image-preview class="sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">آپلود چندتصویر با پیش‌نمایش</span>
                    <label class="group flex cursor-pointer flex-col items-center gap-3 rounded-2xl border-2 border-dashed border-line p-8 text-center transition hover:border-mint-400 hover:bg-mint-400/5">
                        <span class="icon-tile bg-mint-400/15 text-mint-600 transition-transform duration-300 group-hover:-translate-y-1 group-hover:scale-110 dark:text-mint-400"><svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 5h6" /><path d="M19 2v6" /><path d="M21 11.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7.5" /><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" /><circle cx="9" cy="9" r="2" /></svg></span>
                        <span class="text-sm font-bold">عکس‌ها را انتخاب کن</span>
                        <span class="text-xs text-muted">حداکثر ۱۰ عکس، فرمت JPG یا PNG</span>
                        <input data-preview-input type="file" name="photos[]" accept="image/jpeg,image/png" multiple class="sr-only">
                    </label>
                    <ul data-preview-list class="mt-4 grid grid-cols-3 gap-3 empty:hidden sm:grid-cols-5"></ul>
                    <template data-preview-template>
                        <li class="h-20 overflow-hidden rounded-xl border border-line"><img src="" alt="" class="h-full w-full object-cover"></li>
                    </template>
                </div>
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <button type="reset" class="btn btn-ghost">پاک کردن</button>
            <a href="#" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>ذخیره</button>
        </div>
    </form>
@endsection
