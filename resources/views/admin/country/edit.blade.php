@extends('admin.master')

@section('title', 'ویرایش کشور')
@section('heading', 'ویرایش کشور')

@section('content')
    <form method="POST" action="{{ route('admin.country.update', $country) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">ویرایش اطلاعات {{ $country->persian_name }}</h2>
            <p class="mb-6 mt-1 text-xs text-muted">اطلاعات کشور را تغییر بده و ذخیره کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نام فارسی <span class="text-rose-500">*</span></span>
                    <input type="text" name="persian_name" value="{{ old('persian_name', $country->persian_name) }}" required
                        placeholder="مثلاً ژاپن" class="input" @error('persian_name') aria-invalid="true" @enderror>
                    @error('persian_name')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نام انگلیسی <span class="text-rose-500">*</span></span>
                    <input type="text" name="english_name" value="{{ old('english_name', $country->english_name) }}" required
                        dir="ltr" placeholder="Japan" class="input text-start" @error('english_name') aria-invalid="true" @enderror>
                    @error('english_name')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('admin.country.index') }}" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>ذخیره تغییرات</button>
        </div>
    </form>
@endsection
