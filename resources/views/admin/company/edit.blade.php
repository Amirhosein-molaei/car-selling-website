@extends('admin.master')

@section('title', 'ویرایش شرکت سازنده')
@section('heading', 'ویرایش شرکت سازنده')

@section('content')
    <form method="POST" action="{{ route('admin.company.update', $company) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">ویرایش اطلاعات {{ $company->persian_name }}</h2>
            <p class="mb-6 mt-1 text-xs text-muted">اطلاعات شرکت را تغییر بده و ذخیره کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نام فارسی <span class="text-rose-500">*</span></span>
                    <input type="text" name="persian_name" value="{{ old('persian_name', $company->persian_name) }}" required
                        placeholder="مثلاً تویوتا" class="input" @error('persian_name') aria-invalid="true" @enderror>
                    @error('persian_name')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نام انگلیسی <span class="text-rose-500">*</span></span>
                    <input type="text" name="english_name" value="{{ old('english_name', $company->english_name) }}" required
                        dir="ltr" placeholder="Toyota" class="input text-start" @error('english_name') aria-invalid="true" @enderror>
                    @error('english_name')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">کشور <span class="text-rose-500">*</span></span>
                    <select name="country_id" required class="field" @error('country_id') aria-invalid="true" @enderror>
                        <option value="">انتخاب کنید</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}"
                                @selected(old('country_id', $company->country_id) === $country->id)>{{ $country->persian_name }}</option>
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
                                @checked((string) old('status', $company->status) === '1')>
                            <span class="chip">فعال</span>
                        </label>
                        <label>
                            <input type="radio" name="status" value="0" class="peer sr-only"
                                @checked((string) old('status', $company->status) === '0')>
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
            <h2 class="text-lg font-black">لوگو</h2>
            <p class="mb-6 mt-1 text-xs text-muted">برای تغییر لوگو، فایل جدید انتخاب کن. اگر فایلی انتخاب نکنی، لوگوی فعلی می‌ماند.</p>
            <div class="grid items-center gap-5 sm:grid-cols-2">
                <div class="flex items-center gap-3">
                    @if ($company->logo)
                        <img src="{{ Storage::disk('public')->url($company->logo) }}" alt="{{ $company->persian_name }}"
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
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('admin.company.index') }}" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>ذخیره تغییرات</button>
        </div>
    </form>
@endsection
