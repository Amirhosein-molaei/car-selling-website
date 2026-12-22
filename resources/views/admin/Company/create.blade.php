{{-- Form template: copy the sections/fields you need into your own forms. --}}
@extends('admin.master')

@section('title', 'ایجاد کمپانی')
@section('heading', 'فرم ایجاد کمپانی')

@push('scripts')
    <script src="{{ asset('js/imagePreview.js') }}" defer></script>
@endpush

@section('content')
    <form method="POST" action="#" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">ایجاد شرکت سازنده جدید</h2>
            <p class="mb-6 mt-1 text-xs text-muted">در فرم زیر اطلاعات خواسته شده برای ایجاد شرکت سازنده را وارد کنید</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">نام فارسی <span
                            class="text-rose-500">*</span></span>
                    <input type="text" name="persian_name" value="{{ old('persian_name') }}" required
                        placeholder="مثلاً تویوتا" class="input">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">نام انگلیسی <span
                            class="text-rose-500">*</span></span>
                    <input type="text" name="english_name" value="{{ old('english_name') }}" required
                        placeholder="مثلاً تویوتا" class="input">
                </label>
                <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">
                        کشور
                        <span class="text-rose-500">*</span>
                    </span>
                    <select name="select" required class="field">
                        <option value="">انتخاب کنید</option>
                        <option value="1">گزینه اول</option>
                        <option value="2">گزینه دوم</option>
                        <option value="3">گزینه سوم</option>
                    </select>
                </label>
                <label class="block">
                    <fieldset class="sm:col-span-2">
                        <legend class="mb-2 text-xs font-bold text-muted">
                            وضعیت نمایش
                        </legend>
                        <div class="flex flex-wrap gap-2">
                            <label>
                                <input type="radio" name="chip_one" value="1" class="peer sr-only" checked>
                                <span class="chip">فعال
                                </span>
                            </label>
                            <label>
                                <input type="radio" name="chip_one" value="0" class="peer sr-only">
                                <span class="chip">
                                    غیرفعال
                                </span>
                            </label>

                        </div>
                    </fieldset>
                </label>
                {{-- <label class="block ">
                    <span class="mb-2 block text-xs font-bold text-muted">حالت خطا</span>
                    <input type="text" name="invalid" value="مقدار نادرست" aria-invalid="true"
                        class="input !border-rose-500 focus:!ring-rose-500">
                    -- Laravel: @error('invalid') ... @enderror --
                    <span class="mt-1.5 flex items-center gap-1 text-xs font-bold text-rose-500"><svg class="h-3.5 w-3.5"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" x2="12" y1="8" y2="12" />
                            <line x1="12" x2="12.01" y1="16" y2="16" />
                        </svg>این فیلد معتبر نیست.</span>
                </label> --}}
            </div>
        </section>
        <section data-reveal class="card reveal p-6" style="transition-delay: 180ms">
            <h2 class="text-lg font-black">فایل‌ها</h2>
            <p class="mb-6 mt-1 text-xs text-muted">آپلود تک‌فایل و چندتصویر با پیش‌نمایش</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">آپلود لوگو</span>
                    <input type="file" name="logo" accept=".png,.jpg,.jpeg,.gif"
                        class="input cursor-pointer file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-mint-400 file:px-4 file:py-2 file:text-xs file:font-bold file:text-navy-900">
                    <span class="mt-1.5 block text-xs text-muted">
                        لوگو کمپانی - حداکثر 3 مگابایت
                    </span>
                </label>
            </div>
        </section>
        <div class="flex flex-wrap justify-end gap-3">
            <button type="reset" class="btn btn-ghost">پاک کردن</button>
            <a href="{{ back() }}" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5" /></svg>ذخیره</button>
        </div>
    </form>
@endsection
