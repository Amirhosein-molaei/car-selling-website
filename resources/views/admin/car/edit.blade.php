@extends('admin.master')

@section('title', 'ویرایش خودرو')
@section('heading', 'ویرایش خودرو')

@section('content')
    <form method="POST" action="{{ route('admin.car.update', $car) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <section data-reveal class="card reveal p-6" style="transition-delay: 0ms">
            <h2 class="text-lg font-black">ویرایش اطلاعات {{ $car->name }}</h2>
            <p class="mb-6 mt-1 text-xs text-muted">اطلاعات خودرو را تغییر بده و ذخیره کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نام خودرو <span class="text-rose-500">*</span></span>
                    <input type="text" name="name" value="{{ old('name', $car->name) }}" required
                        placeholder="مثلاً پژو ۲۰۷" class="input" @error('name') aria-invalid="true" @enderror>
                    @error('name')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">مدل</span>
                    <input type="text" name="model" value="{{ old('model', $car->model) }}"
                        placeholder="مثلاً پانوراما" class="input" @error('model') aria-invalid="true" @enderror>
                    @error('model')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">شرکت سازنده <span class="text-rose-500">*</span></span>
                    <select name="company_id" required class="field" @error('company_id') aria-invalid="true" @enderror>
                        <option value="">انتخاب کنید</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}"
                                @selected(old('company_id', $car->company_id) === $company->id)>{{ $company->persian_name }}</option>
                        @endforeach
                    </select>
                    @error('company_id')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">سال ساخت <span class="text-rose-500">*</span></span>
                    <input type="number" name="year" value="{{ old('year', $car->year) }}" required inputmode="numeric"
                        min="1300" max="2100" placeholder="مثلاً 1403" class="input" @error('year') aria-invalid="true" @enderror>
                    @error('year')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نوع بدنه <span class="text-rose-500">*</span></span>
                    <select name="type" required class="field" @error('type') aria-invalid="true" @enderror>
                        <option value="">انتخاب کنید</option>
                        @foreach (App\Models\Car::TYPES as $value => $label)
                            <option value="{{ $value }}"
                                @selected((string) old('type', $car->type) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">نوع سوخت <span class="text-rose-500">*</span></span>
                    <select name="fuel_type" required class="field" @error('fuel_type') aria-invalid="true" @enderror>
                        <option value="">انتخاب کنید</option>
                        @foreach (App\Models\Car::FUEL_TYPES as $value => $label)
                            <option value="{{ $value }}"
                                @selected((string) old('fuel_type', $car->fuel_type) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('fuel_type')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <fieldset class="block">
                    <legend class="mb-2 block text-xs font-bold text-muted">گیربکس <span class="text-rose-500">*</span></legend>
                    <div class="flex flex-wrap gap-2">
                        @foreach (App\Models\Car::GEARBOXES as $gearbox)
                            <label>
                                <input type="radio" name="gearbox" value="{{ $gearbox }}" class="peer sr-only"
                                    @checked(old('gearbox', $car->gearbox) === $gearbox)>
                                <span class="chip">{{ $gearbox }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('gearbox')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </fieldset>
                <fieldset class="block">
                    <legend class="mb-2 block text-xs font-bold text-muted">وضعیت نمایش</legend>
                    <div class="flex flex-wrap gap-2">
                        <label>
                            <input type="radio" name="status" value="1" class="peer sr-only"
                                @checked((string) old('status', $car->status) === '1')>
                            <span class="chip">فعال</span>
                        </label>
                        <label>
                            <input type="radio" name="status" value="0" class="peer sr-only"
                                @checked((string) old('status', $car->status) === '0')>
                            <span class="chip">غیرفعال</span>
                        </label>
                    </div>
                    @error('status')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </fieldset>
            </div>
        </section>

        <section data-reveal class="card reveal p-6" style="transition-delay: 80ms">
            <h2 class="text-lg font-black">مشخصات فنی</h2>
            <p class="mb-6 mt-1 text-xs text-muted">مشخصات موتور و عملکرد خودرو را وارد کن.</p>
            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">پیشرانه <span class="text-rose-500">*</span></span>
                    <input type="text" name="powertrain" value="{{ old('powertrain', $car->powertrain) }}" required
                        placeholder="مثلاً توربوشارژ بنزینی" class="input" @error('powertrain') aria-invalid="true" @enderror>
                    @error('powertrain')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">حجم موتور <span class="text-rose-500">*</span></span>
                    <input type="text" name="engine_displacement" value="{{ old('engine_displacement', $car->engine_displacement) }}" required
                        placeholder="مثلاً 1600 سی‌سی" class="input" @error('engine_displacement') aria-invalid="true" @enderror>
                    @error('engine_displacement')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">محور محرک <span class="text-rose-500">*</span></span>
                    <input type="text" name="drive_axle" value="{{ old('drive_axle', $car->drive_axle) }}" required
                        placeholder="مثلاً دیفرانسیل جلو" class="input" @error('drive_axle') aria-invalid="true" @enderror>
                    @error('drive_axle')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">قدرت موتور <span class="text-rose-500">*</span></span>
                    <input type="text" name="horse_power" value="{{ old('horse_power', $car->horse_power) }}" required
                        placeholder="مثلاً 110 اسب بخار" class="input" @error('horse_power') aria-invalid="true" @enderror>
                    @error('horse_power')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">گشتاور <span class="text-rose-500">*</span></span>
                    <input type="text" name="torque" value="{{ old('torque', $car->torque) }}" required
                        placeholder="مثلاً 150 نیوتون‌متر" class="input" @error('torque') aria-invalid="true" @enderror>
                    @error('torque')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
                <label class="block">
                    <span class="mb-2 block text-xs font-bold text-muted">شتاب ۰ تا ۱۰۰ <span class="text-rose-500">*</span></span>
                    <input type="text" name="acceleration" value="{{ old('acceleration', $car->acceleration) }}" required
                        placeholder="مثلاً 11.5 ثانیه" class="input" @error('acceleration') aria-invalid="true" @enderror>
                    @error('acceleration')
                        <span class="mt-1.5 block text-xs font-bold text-rose-500">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('admin.car.index') }}" class="btn btn-ghost">انصراف</a>
            <button type="submit" class="btn btn-primary px-8"><svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 6 9 17l-5-5" />
                </svg>ذخیره تغییرات</button>
        </div>
    </form>
@endsection
