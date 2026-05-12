<?php

namespace App\Http\Requests;

use App\Enum\RoomType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class RoomRequest extends FormRequest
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
            'room_type'  => ['required',  new Enum(RoomType::class)],
            'branch_uuid' => ['required'],
            'room_no' => ['required'],
            'capacity' => ['required'],
        ];
    }
}
