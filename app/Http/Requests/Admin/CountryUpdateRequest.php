<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CountryUpdateRequest extends FormRequest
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
            'persian_name' => ['required', 'string', 'max:100', 'regex:/^[\x{0600}-\x{06FF}\s]+$/u'],
            'english_name' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s\-]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'persian_name.regex' => 'نام فارسی باید فقط شامل حروف فارسی باشد.',
            'english_name.regex' => 'نام انگلیسی باید فقط شامل حروف انگلیسی باشد.',
        ];
    }
}
