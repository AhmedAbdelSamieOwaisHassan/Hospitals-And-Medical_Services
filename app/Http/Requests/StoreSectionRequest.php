<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('DELETE')) {
            return [];
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'hospital_id' => ['required', 'exists:hospitals,id'],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم القسم مطلوب.',
            'name.string' => 'اسم القسم يجب أن يكون نصًا.',
            'name.max' => 'اسم القسم يجب ألا يتجاوز 255 حرفًا.',

            'description.string' => 'وصف القسم يجب أن يكون نصًا.',

            'hospital_id.required' => 'يجب اختيار المستشفى.',
            'hospital_id.exists' => 'المستشفى المحددة غير موجودة.',
        ];
    }
}
