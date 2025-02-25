<?php

namespace App\Http\Requests\API\User;

use App\Enums\User\AddressTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class AddressRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'contact_person_name' => '',
            'contact_person_number' => '',
            'floor' => 'nullable|numeric',
            'house' => 'nullable|numeric',
            'road' => 'nullable|numeric',
            'address_type' => ['required', new Enum(AddressTypeEnum::class)],
            'address' => 'required|string',
            'is_default' => 'required|in:0,1',
            'longitude' => 'required|numeric',
            'latitude' => 'required|numeric',
        ];
    }
}
