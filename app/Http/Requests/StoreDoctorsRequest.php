<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => 'required|email|unique:doctors,email,'.$this->id,
            'password' => 'required|sometimes',
            'phone' => 'required|numeric|unique:doctors,phone,'.$this->id,
            'name' => 'required|regex:/^[A-Za-z0-9-أ-ي-pL\s\-]+$/u',
            'number_of_statements' => 'required|integer|min:1',
            'appointments' => 'required',
            'section_id' => 'required',
            'bio_ar' => 'nullable|string|max:3000',
            'bio_en' => 'nullable|string|max:3000',
            'availability_ar' => 'nullable|string|max:2000',
            'availability_en' => 'nullable|string|max:2000',
        ];
    }

    public function messages()
    {
        return [
            'email.required' => trans('validation.required'),
            'email.email' => trans('validation.email'),
            'email.unique' => trans('validation.unique'),
            'password.required' => trans('validation.required'),
            'phone.required' => trans('validation.required'),
            'phone.numeric' => trans('validation.numeric'),
            'phone.unique' => trans('validation.unique'),
            'name.required' => trans('validation.required'),
            'name.regex' => trans('validation.regex'),
            'section_id.required' => trans('validation.required'),
        ];
    }
}
