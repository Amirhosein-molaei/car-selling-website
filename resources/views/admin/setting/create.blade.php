@extends('admin.master')

@section('title', 'ایجاد تنظیمات')
@section('heading', 'فرم ایجاد تنظیمات')

@section('content')
    <form method="POST" action="{{ route('admin.setting.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">اطلاعات تنظیمات</h2>
            <p class="mb-6 mt-1 text-xs text-muted">عنوان، توضیحات و کلمات کلیدی سایت را وارد کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">عنوان</span>
                    <input type="text" name="title" value="{{ old('title') }}"
                        placeholder="مثلاً ماشین‌بان" class="input" @error('title') aria-invalid="true" @enderror>
                    @error('title')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">توضیحات</span>
                    <textarea name="description" rows="4" placeholder="توضیحات سایت…"
                        class="input leading-7" @error('description') aria-invalid="true" @enderror>{{ old('description') }}</textarea>
                    @error('description')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">کلمات کلیدی</span>
                    <textarea name="keywords" rows="2" placeholder="خرید خودرو، فروش خودرو، …"
                        class="input leading-7" @error('keywords') aria-invalid="true" @enderror>{{ old('keywords') }}</textarea>
                    @error('keywords')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        </section>

        <section data-reveal class="card reveal p-6" style="transition-delay: 80ms">
            <h2 class="text-lg font-black">فایل‌ها</h2>
            <p class="mb-6 mt-1 text-xs text-muted">لوگو و آیکون سایت را آپلود کن.</p>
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
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">آپلود آیکون</span>
                    <input type="file" name="icon" accept=".png,.jpg,.jpeg,.gif"
                        class="input cursor-pointer file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-mint-400 file:px-4 file:py-2 file:text-xs file:font-bold file:text-navy-900">
                    <span class="mt-1.5 block text-xs text-muted">PNG، JPG یا GIF — حداکثر ۱ مگابایت</span>
                    @error('icon')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <button type="reset" class="btn btn-ghost">پاک کردن</button>
            <a href="{{ route('admin.setting.index') }}" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>ذخیره</button>
        </div>
    </form>
@endsection
