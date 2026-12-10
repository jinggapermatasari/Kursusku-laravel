<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:20|unique:courses,code',
            'name' => 'required|string|min:3|max:120',
            'description' => 'nullable|string|max:2000',
            'fee' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1|max:500',
            'start_date' => 'required|date',
            'status' => 'required|in:draft,open,closed',

            // Validasi foto cover
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            // Validasi icon
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ];
    }

    public function messages(): array
    {
        return [
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.mimes' => 'Cover harus berformat JPG, JPEG, PNG, atau WEBP.',
            'cover.max' => 'Ukuran cover maksimal 2 MB.',

            'icon.image' => 'Icon harus berupa gambar.',
            'icon.mimes' => 'Icon harus berformat JPG, JPEG, PNG, atau WEBP.',
            'icon.max' => 'Ukuran icon maksimal 1 MB.',
        ];
    }
}
