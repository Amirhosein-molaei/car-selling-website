<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SettingUpdateRequest extends FormRequest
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
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,gif', 'max:3072'],
            'icon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,gif', 'max:1024'],
        ];
    }

    public function messages(): array
    {
        return [
            'logo.mimes' => 'فرمت لوگو باید PNG، JPG یا GIF باشد.',
            'logo.max' => 'حجم لوگو نباید بیشتر از ۳ مگابایت باشد.',
            'icon.mimes' => 'فرمت آیکون باید PNG، JPG یا GIF باشد.',
            'icon.max' => 'حجم آیکون نباید بیشتر از ۱ مگابایت باشد.',
        ];
    }
}
