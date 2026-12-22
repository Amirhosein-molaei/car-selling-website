@extends('admin.master')

@section('title', 'ایجاد شرکت سازنده')
@section('heading', 'فرم ایجاد شرکت سازنده')

@section('content')
    <form method="POST" action="{{ route('admin.company.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">ایجاد شرکت سازنده جدید</h2>
            <p class="mb-6 mt-1 text-xs text-muted">اطلاعات خواسته‌شده را وارد کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نام فارسی <span class="text-rose-500">*</span></span>
                    <input type="text" name="persian_name" value="{{ old('persian_name') }}" required
                        placeholder="مثلاً تویوتا" class="input" @error('persian_name') aria-invalid="true" @enderror>
                    @error('persian_name')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نام انگلیسی <span class="text-rose-500">*</span></span>
                    <input type="text" name="english_name" value="{{ old('english_name') }}" required dir="ltr"
                        placeholder="Toyota" class="input text-start" @error('english_name') aria-invalid="true" @enderror>
                    @error('english_name')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">کشور <span class="text-rose-500">*</span></span>
                    <select name="country_id" required class="field" @error('country_id') aria-invalid="true" @enderror>
                        <option value="">انتخاب کنید</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected(old('country_id') === $country->id)>{{ $country->persian_name }}</option>
                        @endforeach
                    </select>
                    @error('country_id')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <fieldset class="block">
                    <legend class="mb-2 block text-xs font-bold text-muted">وضعیت نمایش</legend>
                    <div class="flex flex-wrap gap-2">
                        <label>
                            <input type="radio" name="status" value="1" class="peer sr-only"
                                @checked(old('status', '1') === '1')>
                            <span class="chip">فعال</span>
                        </label>
                        <label>
                            <input type="radio" name="status" value="0" class="peer sr-only"
                                @checked(old('status') === '0')>
                            <span class="chip">غیرفعال</span>
                        </label>
                    </div>
                    @error('status')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </fieldset>
            </div>
        </section>

        <section data-reveal class="card reveal p-6" style="transition-delay: 180ms">
            <h2 class="text-lg font-black">فایل‌ها</h2>
            <p class="mb-6 mt-1 text-xs text-muted">لوگوی شرکت را آپلود کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">آپلود لوگو</span>
                    <input type="file" name="logo" accept=".png,.jpg,.jpeg,.gif"
                        class="input cursor-pointer file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-mint-400 file:px-4 file:py-2 file:text-xs file:font-bold file:text-navy-900">
                    <span class="mt-1.5 block text-xs text-muted">PNG، JPG یا GIF — حداکثر ۳ مگابایت</span>
                    @error('logo')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <button type="reset" class="btn btn-ghost">پاک کردن</button>
            <a href="{{ route('admin.company.index') }}" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>ذخیره</button>
        </div>
    </form>
@endsection
