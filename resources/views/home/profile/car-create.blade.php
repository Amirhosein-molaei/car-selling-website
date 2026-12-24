@extends('home.master')

@section('title', isset($post) ? 'ویرایش آگهی' : 'ثبت آگهی جدید')
@section('account-href', route('dashboard'))
@section('account-label', 'حساب کاربری')

@push('scripts')
    <script src="{{ asset('js/imagePreview.js') }}" defer></script>
    <script src="{{ asset('js/vehicleType.js') }}" defer></script>
@endpush

@section('content')
    @php
        $editing = isset($post);
        $title = $editing ? 'ویرایش آگهی' : 'ثبت آگهی جدید';
        $selectedFeatures = old('features', $editing && $post->options ? array_filter(array_map('trim', explode('،', $post->options))) : []);
        $carBrands = ['پژو', 'سمند', 'تویوتا', 'هیوندای', 'کیا', 'رنو', 'چری', 'جک', 'سایپا', 'ام‌وی‌ام'];
        $carModels = ['۲۰۶', '۲۰۷', 'پارس', '۴۰۵', 'سمند', 'دنا', 'رانا', 'تیبا', 'ساینا', 'شاهین', 'سراتو', 'توسان', 'تیگو ۸ پرو', 'کمری', 'ساندرو'];
        $carBodies = ['سدان', 'شاسی‌بلند', 'هاچ‌بک', 'کوپه', 'وانت'];
        $motoBrands = ['هوندا', 'یاماها', 'سوزوکی', 'کاوازاکی', 'BMW', 'KTM', 'دوکاتی', 'بنلی', 'پالس', 'آپاچی', 'ام‌وی‌ام', 'هارلی دیویدسون'];
        $motoModels = ['CBR', 'R1', 'GSX', 'نینجا', 'پالس ۲۰۰', 'آپاچی ۲۰۰', 'بنلی ۲۵۰', 'KTM 390', 'اسکوتر', 'ولار'];
        $motoBodies = ['اسپرت', 'استریت', 'آفرود', 'کروزر', 'اسکوتر'];
        $brands = array_values(array_unique(array_merge($carBrands, $motoBrands)));
        $models = array_values(array_unique(array_merge($carModels, $motoModels)));
        $bodies = array_values(array_unique(array_merge($carBodies, $motoBodies)));
        $years = ['۱۴۰۳', '۱۴۰۲', '۱۴۰۱', '۱۴۰۰', '۱۳۹۹', '۱۳۹۸', '۱۳۹۷', '۱۳۹۶', '۱۳۹۵', '۱۳۹۴', '۱۳۹۳', '۱۳۹۲', '۱۳۹۱', '۱۳۹۰'];
        $cities = ['تهران', 'اصفهان', 'شیراز', 'مشهد', 'تبریز', 'کرج'];
        $currentType = old('vehicle_type', $post->vehicle_type ?? 'car');
        $fuels = ['بنزین', 'دوگانه‌سوز', 'هیبرید', 'برقی', 'دیزل'];
        $motoFuels = ['بنزین', 'برقی'];
        $gearboxes = ['اتوماتیک', 'دنده‌ای'];
        $colors = ['سفید' => '#ffffff', 'مشکی' => '#111827', 'نقره‌ای' => '#c0c5ce', 'خاکستری' => '#6b7280', 'آبی' => '#2a4699', 'قرمز' => '#b91c1c'];
        $carFeatures = ['سقف پانوراما', 'دوربین دنده عقب', 'کروز کنترل', 'سنسور پارک', 'صندلی گرم‌کن‌دار'];
        $motoFeatures = ['کیلس استارت', 'ABS', 'کلاچ ضدلغزش', 'گرمکن دسته', 'پایه‌ی گوشی'];
        $features = array_merge($carFeatures, $motoFeatures);
        $vehicleOf = fn (string $item, array $carItems, array $motoItems): string => in_array($item, $carItems, true) && in_array($item, $motoItems, true)
            ? 'both'
            : (in_array($item, $motoItems, true) ? 'motorcycle' : 'car');
        $currentBrand = old('brand', $post->brand ?? '');
        $currentModel = old('model', $post->model ?? '');
        $currentYear = old('year', $post->year ?? '');
        $currentCity = old('city', $post->city ?? '');
        $currentBody = old('body', $post->body ?? '');
        $currentFuel = old('fuel', $post->fuel ?? '');
        $currentGearbox = old('gearbox', $post->gearbox ?? '');
        $currentColor = old('color', $post->color ?? '');
    @endphp

    <div class="container-site grid items-start gap-6 py-8 lg:grid-cols-[17rem_1fr]">
        @include('home.profile.partials.sidebar', ['active' => 'profile-car-create'])

        <div class="min-w-0 space-y-6">
            <div data-reveal class="reveal">
                <h1 class="text-2xl font-black sm:text-3xl" data-vehicle-text
                    data-text-car="{{ $editing ? 'ویرایش آگهی خودرو' : 'ثبت آگهی خودرو' }}"
                    data-text-moto="{{ $editing ? 'ویرایش آگهی موتورسیکلت' : 'ثبت آگهی موتورسیکلت' }}">{{ $title }}</h1>
                <p class="mt-2 text-sm text-muted" data-vehicle-text
                    data-text-car="مشخصات خودرو را کامل وارد کن تا آگهی‌ات سریع‌تر دیده شود."
                    data-text-moto="مشخصات موتورسیکلت را کامل وارد کن تا آگهی‌ات سریع‌تر دیده شود.">مشخصات خودرو را کامل وارد کن تا آگهی‌ات سریع‌تر دیده شود.</p>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm font-bold text-rose-500">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $editing ? route('dashboard.car-update', $post) : route('dashboard.car-store') }}"
                enctype="multipart/form-data" class="space-y-6" data-vehicle-form>
                @csrf
                @if ($editing)
                    @method('PATCH')
                @endif

                <section data-reveal class="card reveal p-6">
                    <h2 class="mb-6 flex items-center gap-3 text-lg font-black">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-mint-400 text-sm text-navy-900">۱</span>
                        مشخصات <span data-vehicle-word>{{ $currentType === 'motorcycle' ? 'موتورسیکلت' : 'خودرو' }}</span>
                    </h2>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <fieldset class="sm:col-span-2">
                            <legend class="mb-2 text-xs font-bold text-muted">نوع وسیله</legend>
                            <div class="flex flex-wrap gap-2">
                                <label><input type="radio" name="vehicle_type" value="car" class="peer sr-only"
                                        @checked($currentType !== 'motorcycle')><span class="chip">خودرو</span></label>
                                <label><input type="radio" name="vehicle_type" value="motorcycle" class="peer sr-only"
                                        @checked($currentType === 'motorcycle')><span class="chip">موتورسیکلت</span></label>
                            </div>
                        </fieldset>
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">برند</span>
                            <select name="brand" required class="field" data-vehicle-select>
                                <option value="">انتخاب کن</option>
                                @foreach (array_unique(array_merge($brands, $currentBrand ? [$currentBrand] : [])) as $brand)
                                    <option value="{{ $brand }}" data-vehicle="{{ $vehicleOf($brand, $carBrands, $motoBrands) }}"
                                        @selected($currentBrand === $brand)>{{ $brand }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">مدل</span>
                            <select name="model" required class="field" data-vehicle-select>
                                <option value="">انتخاب کن</option>
                                @foreach (array_unique(array_merge($models, $currentModel ? [$currentModel] : [])) as $model)
                                    <option value="{{ $model }}" data-vehicle="{{ $vehicleOf($model, $carModels, $motoModels) }}"
                                        @selected($currentModel === $model)>{{ $model }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">سال ساخت</span>
                            <select name="year" required class="field">
                                <option value="">انتخاب کن</option>
                                @foreach (array_unique(array_merge($years, $currentYear ? [$currentYear] : [])) as $year)
                                    <option value="{{ $year }}" @selected($currentYear === $year)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">کارکرد (کیلومتر)</span>
                            <input type="text" inputmode="numeric" name="mileage" required
                                value="{{ old('mileage', $post->mileage ?? '') }}" placeholder="مثلاً ۱۸۰۰۰" class="input">
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted" data-vehicle-text data-text-car="نوع بدنه"
                                data-text-moto="سبک موتور">نوع بدنه</span>
                            <select name="body" class="field" data-vehicle-select>
                                <option value="">انتخاب کن</option>
                                @foreach ($bodies as $body)
                                    <option value="{{ $body }}" data-vehicle="{{ $vehicleOf($body, $carBodies, $motoBodies) }}"
                                        @selected($currentBody === $body)>{{ $body }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted" data-vehicle-text data-text-car="سوخت"
                                data-text-moto="نوع سوخت">سوخت</span>
                            <select name="fuel" class="field" data-vehicle-select>
                                @foreach ($fuels as $fuel)
                                    <option value="{{ $fuel }}" data-vehicle="{{ $vehicleOf($fuel, $fuels, $motoFuels) }}"
                                        @selected($currentFuel === $fuel)>{{ $fuel }}</option>
                                @endforeach
                            </select>
                        </label>
                        <fieldset class="sm:col-span-2">
                            <legend class="mb-2 text-xs font-bold text-muted">گیربکس</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($gearboxes as $gearbox)
                                    <label><input type="radio" name="gearbox" value="{{ $gearbox }}" class="peer sr-only"
                                            @checked($currentGearbox === $gearbox)><span class="chip">{{ $gearbox }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset class="sm:col-span-2">
                            <legend class="mb-2 text-xs font-bold text-muted">رنگ بدنه</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($colors as $color => $hex)
                                    <label title="{{ $color }}"><input type="radio" name="color" value="{{ $color }}"
                                            class="peer sr-only" @checked($currentColor === $color)><span class="swatch"
                                            style="background: {{ $hex }}"></span><span class="sr-only">{{ $color }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                </section>

                <section data-reveal class="card reveal p-6" style="transition-delay: 80ms">
                    <h2 class="mb-6 flex items-center gap-3 text-lg font-black">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-mint-400 text-sm text-navy-900">۲</span>
                        قیمت و موقعیت
                    </h2>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">قیمت (تومان)</span>
                            <input type="text" inputmode="numeric" name="price" required
                                value="{{ old('price', $post->price ?? '') }}" placeholder="مثلاً ۱۱۵۰۰۰۰۰۰۰" class="input">
                        </label>
                        <label class="block">
                            <span class="mb-2 block text-xs font-bold text-muted">شهر</span>
                            <select name="city" required class="field">
                                @foreach (array_unique(array_merge($cities, $currentCity ? [$currentCity] : [])) as $city)
                                    <option value="{{ $city }}" @selected($currentCity === $city)>{{ $city }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="mb-2 block text-xs font-bold text-muted">محله (اختیاری)</span>
                            <input type="text" name="district" value="{{ old('district', $post->district ?? '') }}"
                                placeholder="مثلاً سعادت‌آباد" class="input">
                        </label>
                    </div>
                </section>

                <section data-reveal class="card reveal p-6" style="transition-delay: 160ms">
                    <h2 class="mb-6 flex items-center gap-3 text-lg font-black">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-mint-400 text-sm text-navy-900">۳</span>
                        توضیحات و امکانات
                    </h2>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <label class="block sm:col-span-2">
                            <span class="mb-2 block text-xs font-bold text-muted">توضیحات</span>
                            <textarea name="description" rows="5" data-vehicle-placeholder
                                data-placeholder-car="وضعیت بدنه، سرویس‌ها، بیمه و هر نکته‌ای که خریدار باید بداند…"
                                data-placeholder-moto="وضعیت موتور، سرویس‌ها، مدارک و هر نکته‌ای که خریدار باید بداند…"
                                placeholder="وضعیت بدنه، سرویس‌ها، بیمه و هر نکته‌ای که خریدار باید بداند…" class="input leading-7">{{ old('description', $post->description ?? '') }}</textarea>
                        </label>
                        <fieldset class="sm:col-span-2">
                            <legend class="mb-2 text-xs font-bold text-muted">امکانات</legend>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($features as $feature)
                                    <label data-vehicle-feature="{{ $vehicleOf($feature, $carFeatures, $motoFeatures) }}"><input
                                            type="checkbox" name="features[]" value="{{ $feature }}"
                                            class="peer sr-only" @checked(in_array($feature, $selectedFeatures, true))><span
                                            class="chip">{{ $feature }}</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                </section>

                <section data-reveal class="card reveal p-6" style="transition-delay: 240ms">
                    <h2 class="mb-6 flex items-center gap-3 text-lg font-black">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-mint-400 text-sm text-navy-900">۴</span>
                        تصاویر <span data-vehicle-word>{{ $currentType === 'motorcycle' ? 'موتورسیکلت' : 'خودرو' }}</span>
                    </h2>

                    @if ($editing && $post->images->isNotEmpty())
                        <p class="mb-3 text-xs font-bold text-muted">تصاویر فعلی (برای حذف، تیک بزن)</p>
                        <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            @foreach ($post->images as $image)
                                <label class="relative block overflow-hidden rounded-xl border border-line">
                                    <img src="{{ Storage::disk('public')->url($image->address) }}" alt="تصویر آگهی"
                                        class="h-24 w-full object-cover">
                                    <span class="flex items-center gap-1.5 bg-surface px-2 py-1.5 text-xs font-bold">
                                        <input type="checkbox" name="delete_images[]" value="{{ $image->id }}">
                                        حذف
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif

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
                    <a href="{{ route('dashboard.cars', ['type' => $currentType === 'motorcycle' ? 'motorcycle' : 'car']) }}"
                        class="btn btn-ghost">انصراف</a>
                    <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>{{ $editing ? 'ذخیره تغییرات' : 'ثبت آگهی' }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
