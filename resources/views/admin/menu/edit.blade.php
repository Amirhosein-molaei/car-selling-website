@extends('admin.master')

@section('title', 'ویرایش منو')
@section('heading', 'ویرایش منو')

@section('content')
    <form method="POST" action="{{ route('admin.menu.update', $menu) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">ویرایش اطلاعات {{ $menu->name }}</h2>
            <p class="mb-6 mt-1 text-xs text-muted">اطلاعات منو را تغییر بده و ذخیره کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نام منو <span class="text-rose-500">*</span></span>
                    <input type="text" name="name" value="{{ old('name', $menu->name) }}" required
                        placeholder="مثلاً خودروها" class="input" @error('name') aria-invalid="true" @enderror>
                    @error('name')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">آدرس منو <span class="text-rose-500">*</span></span>
                    <input type="text" name="url" value="{{ old('url', $menu->url) }}" required dir="ltr"
                        placeholder="/cars یا https://" class="input text-start" @error('url') aria-invalid="true" @enderror>
                    @error('url')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <fieldset class="block">
                    <legend class="mb-2 block text-xs font-bold text-muted">وضعیت نمایش</legend>
                    <div class="flex flex-wrap gap-2">
                        <label>
                            <input type="radio" name="status" value="1" class="peer sr-only"
                                @checked((string) old('status', $menu->status) === '1')>
                            <span class="chip">فعال</span>
                        </label>
                        <label>
                            <input type="radio" name="status" value="0" class="peer sr-only"
                                @checked((string) old('status', $menu->status) === '0')>
                            <span class="chip">غیرفعال</span>
                        </label>
                    </div>
                    @error('status')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </fieldset>
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('admin.menu.index') }}" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>ذخیره تغییرات</button>
        </div>
    </form>
@endsection
