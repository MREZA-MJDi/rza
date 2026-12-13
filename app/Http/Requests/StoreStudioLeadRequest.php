<?php

namespace App\Http\Requests;

use App\Enums\LeadScope;
use App\Enums\LeadService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudioLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand'   => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'min:5', 'max:120'],
            'service' => ['required', Rule::enum(LeadService::class)],
            'scope'   => ['required', Rule::enum(LeadScope::class)],
            'brief'   => ['nullable', 'string', 'max:2000'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'وارد کردن :attribute الزامی است.',
            'min'      => ':attribute خیلی کوتاه است.',
            'max'      => ':attribute خیلی طولانی است.',
            'enum'     => ':attribute انتخاب‌شده معتبر نیست.',
            'website.prohibited' => 'ارسال فرم پذیرفته نشد.',
        ];
    }

    public function attributes(): array
    {
        return [
            'brand' => 'نام کسب‌وکار', 'contact' => 'راه ارتباطی',
            'service' => 'خدمت', 'scope' => 'مقیاس پروژه', 'brief' => 'توضیحات',
        ];
    }
}
