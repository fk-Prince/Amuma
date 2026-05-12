<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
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
            'service_id' => ['nullable', 'numeric'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'gte:0'],
            'category_id' => ['nullable', 'exists:categories,category_id'],
            'category_name' => ['nullable', 'exists:categories,category_name'],
            'branch_uuid' => ['required', 'exists:branches,branch_uuid'],
            'service_name' => ['required', 'max:255'],
            'maximum_duration' => ['required'],
            'type' => ['required', 'string', 'in:online,facility,both'],
        ];
    }
}
