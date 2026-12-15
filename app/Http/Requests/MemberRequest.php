<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100', 'regex:/\p{L}/u'],
            'phone' => ['required', 'string', 'regex:/\A05[69][0-9]{7}\z/', Rule::unique('members')->ignore($this->route('member'))],
            'email' => ['nullable', 'string', 'email', 'max:200'],
            'plan_id' => [$this->isMethod('post') ? 'nullable' : 'prohibited', 'integer', 'exists:plans,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => __('أدخل رقمًا من 10 خانات يبدأ بـ059 أو 056.'),
            'name.regex' => __('يجب أن يحتوي الاسم على حروف.'),
        ];
    }
}
