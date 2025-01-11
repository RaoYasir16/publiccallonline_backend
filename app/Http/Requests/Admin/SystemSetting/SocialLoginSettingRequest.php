<?php

namespace App\Http\Requests\Admin\SystemSetting;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class SocialLoginSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'apple_status' => 'nullable|in:on,off',
            'apple_client_id' => 'nullable',
            'apple_team_id' => 'nullable',
            'apple_key' => 'nullable',
            'apple_service_file' => 'nullable',
            'google_status' => 'nullable|in:on,off',
        ];
    }
}
