<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BedRequest extends FormRequest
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
            'branch_uuid' => ['required', 'string', 'exists:branches,uuid'],
            'room_id' => ['required', 'exists:rooms,id'],
            'bed_no' => ['required', 'array', 'min:1'],
            'bed_no.*' => ['required', 'string'],
        ];
    }
}
