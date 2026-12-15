<?php

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'quoted_end' => ['sometimes', 'required', 'string', 'date_format:Y-m-d'],
            'version' => ['required', 'integer', 'min:1'],
            'purpose' => ['required', Rule::in(array_keys(Payment::PURPOSES))],
            'method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'amount' => ['required', 'string', 'regex:/\A[0-9]{1,7}(?:\.[0-9]{1,2})?\z/'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.regex' => __('اكتب المبلغ بالأرقام مع منزلتين عشريتين كحد أقصى.'),
        ];
    }
}
