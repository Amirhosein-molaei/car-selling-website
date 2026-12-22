@extends('admin.master')

@section('title', 'ویرایش تنظیمات')
@section('heading', 'ویرایش تنظیمات')

@section('content')
    <form method="POST" action="{{ route('admin.setting.update', $setting) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">ویرایش اطلاعات {{ $setting->title ?: 'تنظیمات' }}</h2>
            <p class="mb-6 mt-1 text-xs text-muted">اطلاعات را تغییر بده و ذخیره کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">عنوان</span>
                    <input type="text" name="title" value="{{ old('title', $setting->title) }}"
                        placeholder="مثلاً ماشین‌بان" class="input" @error('title') aria-invalid="true" @enderror>
                    @error('title')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">توضیحات</span>
                    <textarea name="description" rows="4" placeholder="توضیحات سایت…"
                        class="input leading-7" @error('description') aria-invalid="true" @enderror>{{ old('description', $setting->description) }}</textarea>
                    @error('description')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block sm:col-span-2">
                    <span class="mb-2 block text-xs font-bold text-muted">کلمات کلیدی</span>
                    <textarea name="keywords" rows="2" placeholder="خرید خودرو، فروش خودرو، …"
                        class="input leading-7" @error('keywords') aria-invalid="true" @enderror>{{ old('keywords', $setting->keywords) }}</textarea>
                    @error('keywords')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        </section>

        <section data-reveal class="card reveal p-6" style="transition-delay: 80ms">
            <h2 class="text-lg font-black">لوگو و آیکون</h2>
            <p class="mb-6 mt-1 text-xs text-muted">برای تغییر هر فایل، فایل جدید انتخاب کن. اگر فایلی انتخاب نکنی، فایل فعلی می‌ماند.</p>
            <div class="grid items-start gap-5 sm:grid-cols-2">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        @if ($setting->logo)
                            <img src="{{ Storage::disk('public')->url($setting->logo) }}" alt="لوگوی فعلی"
                                class="h-16 w-16 rounded-xl border border-line object-cover">
                        @else
                            <span class="grid h-16 w-16 place-items-center rounded-xl border border-line text-xs text-muted">بدون لوگو</span>
                        @endif
                        <span class="text-sm font-bold">لوگوی فعلی</span>
                    </div>
                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">آپلود لوگوی جدید</span>
                        <input type="file" name="logo" accept=".png,.jpg,.jpeg,.gif"
                            class="input cursor-pointer file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-mint-400 file:px-4 file:py-2 file:text-xs file:font-bold file:text-navy-900">
                        <span class="mt-1.5 block text-xs text-muted">PNG، JPG یا GIF — حداکثر ۳ مگابایت</span>
                        @error('logo')
                            <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        @if ($setting->icon)
                            <img src="{{ Storage::disk('public')->url($setting->icon) }}" alt="آیکون فعلی"
                                class="h-16 w-16 rounded-xl border border-line object-cover">
                        @else
                            <span class="grid h-16 w-16 place-items-center rounded-xl border border-line text-xs text-muted">بدون آیکون</span>
                        @endif
                        <span class="text-sm font-bold">آیکون فعلی</span>
                    </div>
                    <label class="block">
                        <span class="mb-2 block text-xs font-bold text-muted">آپلود آیکون جدید</span>
                        <input type="file" name="icon" accept=".png,.jpg,.jpeg,.gif"
                            class="input cursor-pointer file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-mint-400 file:px-4 file:py-2 file:text-xs file:font-bold file:text-navy-900">
                        <span class="mt-1.5 block text-xs text-muted">PNG، JPG یا GIF — حداکثر ۱ مگابایت</span>
                        @error('icon')
                            <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('admin.setting.index') }}" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>ذخیره تغییرات</button>
        </div>
    </form>
@endsection
