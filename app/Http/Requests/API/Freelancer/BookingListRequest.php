<?php

namespace App\Http\Requests\API\Freelancer;

use App\Enums\Booking\StatusEnum;
use App\Enums\User\UserTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class BookingListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return UserTypeEnum::FREELANCER === Auth::user()->user_type;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $status = implode(',', array_merge(array_column(StatusEnum::cases(), 'value'), ['history']));
        return [
            'status' => 'required|in:' . $status,
            'limit' => 'nullable|integer',
            'offset' => 'nullable|integer',
        ];
    }
}
