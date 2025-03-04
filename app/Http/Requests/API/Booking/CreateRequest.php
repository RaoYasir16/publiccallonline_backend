<?php

namespace App\Http\Requests\API\Booking;

use App\Enums\Booking\TimeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class CreateRequest extends FormRequest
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
            'freelancer_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'time' => ['required', new Enum(TimeEnum::class)],
            'description' => 'nullable|string',
            'address_id' => 'required|exists:user_addresses,id',
            'attachments' => 'nullable|array',
            'attachments.*' => 'nullable|file|max:5000',
        ];
    }
}
