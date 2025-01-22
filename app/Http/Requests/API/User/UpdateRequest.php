<?php

namespace App\Http\Requests\API\User;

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
        $userId = $this->user()?->id;
        $countryId = $this->input('country_id');
        return [
            'name' => 'nullable|string',
            'email' => 'nullable|email|unique:users,email,' . $userId,
            'phone' => 'nullable|string|unique:users,phone,' . $userId,
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024|dimensions:ratio=1/1',
            'fcm_token' => 'nullable',
            'country_id' => 'nullable|exists:countries,id',
            'city_id' => ['nullable', 'required_with:country_id', Rule::exists('cities', 'id')->where('country_id', $countryId),],
        ];
    }
}
