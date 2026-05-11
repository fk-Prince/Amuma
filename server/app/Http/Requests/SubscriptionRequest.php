<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubscriptionRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'token_id' => ['nullable', 'string'],
            'authentication_id' => ['nullable', 'string'],
            'plan_code' => ['required', 'string'],
            'billing_interval' => ['required'],
            'payment_method' => ['required'],
            'branch_name' => ['required'],
            'branch_address' => ['required'],
        ];
    }
}
