<?php

namespace App\Http\Requests\API\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $userId = $this->user()?->id;
        return [
            'name' => 'nullable|string',
            'email' => 'nullable|email|unique:users,email,' . $userId,
            'phone' => 'nullable|string|unique:users,phone,' . $userId,
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg|max:1024|dimensions:ratio=1/1',
            'fcm_token' => 'nullable'
        ];
    }
}
