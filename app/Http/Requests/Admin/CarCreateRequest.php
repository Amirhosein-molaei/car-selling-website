<?php

namespace App\Http\Requests\Admin;

use App\Models\Car;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        //todo: if user's admin gets the permission
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'company_id' => ['required', 'uuid', 'exists:companies,id'],
            'year' => ['required', 'integer', 'min:1300', 'max:2100'],
            'gearbox' => ['required', 'string', Rule::in(Car::GEARBOXES)],
            'fuel_type' => ['required', 'integer', Rule::in(array_keys(Car::FUEL_TYPES))],
            'type' => ['required', 'integer', Rule::in(array_keys(Car::TYPES))],
            'powertrain' => ['required', 'string', 'max:100'],
            'engine_displacement' => ['required', 'string', 'max:100'],
            'drive_axle' => ['required', 'string', 'max:100'],
            'horse_power' => ['required', 'string', 'max:100'],
            'torque' => ['required', 'string', 'max:100'],
            'acceleration' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'company_id.exists' => 'شرکت سازنده انتخاب‌شده معتبر نیست.',
            'fuel_type.in' => 'نوع سوخت انتخاب‌شده معتبر نیست.',
            'type.in' => 'نوع بدنه انتخاب‌شده معتبر نیست.',
            'gearbox.in' => 'گیربکس انتخاب‌شده معتبر نیست.',
            'year.integer' => 'سال ساخت باید عدد باشد.',
        ];
    }
}
