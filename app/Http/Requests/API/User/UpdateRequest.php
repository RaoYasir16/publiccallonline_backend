<?php

namespace App\Http\Requests\API\User;

use App\Enums\User\UserTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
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
        $user = $this->user();
        $countryId = $this->input('country_id');
        $validationRules = [
            'name' => 'nullable|string',
            'email' => 'nullable|email|unique:users,email,' . $user?->id,
            'phone' => 'nullable|string|unique:users,phone,' . $user?->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024|dimensions:ratio=1/1',
            'country_id' => 'nullable|exists:countries,id',
            'city_id' => ['nullable', 'required_with:country_id', Rule::exists('cities', 'id')->where('country_id', $countryId),],
        ];

        if (UserTypeEnum::FREELANCER === $user?->user_type) {
            $validationRules['about'] = 'nullable|string';
            $validationRules['category_id'] = 'nullable|exists:freelancer_categories,id';
            $validationRules['whatsapp_number'] = 'nullable|string';
        }

        return $validationRules;
    }
}
