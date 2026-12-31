<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $patientId = $this->input('id') ?? $this->route('Patient');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:patients,email,'.$patientId],
            'password' => ['nullable', 'string', 'min:6', 'max:255'],
            'Phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/', 'unique:patients,Phone,'.$patientId],
            'Date_Birth' => ['required', 'date', 'date_format:Y-m-d'],
            'Gender' => ['required', 'integer', 'in:1,2'],
            'Blood_Group' => ['required', 'string', 'in:O-,O+,A+,A-,B+,B-,AB+,AB-'],
            'Address' => ['required', 'string', 'max:500'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'اسم المريض مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.unique' => 'البريد الإلكتروني مسجل لمريض آخر.',
            'password.min' => 'كلمة المرور يجب أن لا تقل عن 6 أحرف.',
            'Phone.required' => 'رقم الهاتف مطلوب.',
            'Phone.regex' => 'رقم الهاتف غير صالح.',
            'Phone.unique' => 'رقم الهاتف مسجل لمريض آخر.',
            'Date_Birth.required' => 'تاريخ الميلاد مطلوب.',
            'Date_Birth.date' => 'تاريخ الميلاد غير صحيح.',
            'Date_Birth.date_format' => 'صيغة تاريخ الميلاد يجب أن تكون YYYY-MM-DD.',
            'Gender.required' => 'يرجى اختيار الجنس.',
            'Gender.in' => 'قيمة الجنس غير صالحة.',
            'Blood_Group.required' => 'يرجى اختيار فصيلة الدم.',
            'Blood_Group.in' => 'فصيلة الدم المختارة غير صالحة.',
            'Address.required' => 'العنوان مطلوب.',
        ];
    }
}
