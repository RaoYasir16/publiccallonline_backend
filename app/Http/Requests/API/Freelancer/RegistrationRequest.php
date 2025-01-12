<?php

namespace App\Http\Requests\API\Freelancer;

use App\Enums\Freelancer\RequestStatusEnum;
use App\Enums\User\UserTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class RegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = Auth::user();

        return ! (
            ! $user ||
            UserTypeEnum::FREELANCER === $user->user_type ||
            $user->freelancerRegistrationRequests()
                ->whereIn('status', [
                    RequestStatusEnum::PENDING->value,
                    RequestStatusEnum::NEEDS_MORE_DATA->value,
                ])
                ->exists()
        )



        ;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'about' => 'required|string',
            'category_id' => 'required|exists:freelancer_categories,id',
            'per_hour_charges' => 'required|integer'
        ];
    }
}
