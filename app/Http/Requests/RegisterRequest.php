<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'gender' => 'required|in:Male,Female',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'gender.required' => 'حقل الجنس مطلوب',
            'gender.in' => 'قيمة الجنس غير صالحة',
            'first_name.required' => 'حقل الاسم الأول مطلوب',
            'first_name.string' => 'حقل الاسم الأول يجب أن يكون نصاً',
            'first_name.max' => 'حقل الاسم الأول يجب ألا يزيد عن 255 حرف',
            'last_name.required' => 'حقل اسم العائلة مطلوب',
            'last_name.string' => 'حقل اسم العائلة يجب أن يكون نصاً',
            'last_name.max' => 'حقل اسم العائلة يجب ألا يزيد عن 255 حرف',
            'country.required' => 'حقل الدولة مطلوب',
            'city.required' => 'حقل المدينة مطلوب',
            'email.required' => 'حقل البريد الإلكتروني مطلوب',
            'email.email' => 'البريد الإلكتروني يجب أن يكون عنوان بريد إلكتروني صالح',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل',
            'password.required' => 'حقل كلمة المرور مطلوب',
            'password.min' => 'كلمة المرور يجب أن تتكون من 6 أحرف على الأقل',
        ];
    }
}
