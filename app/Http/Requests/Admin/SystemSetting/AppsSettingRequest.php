<?php

namespace App\Http\Requests\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class AppsSettingRequest extends FormRequest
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
            SystemSettingEnum::MAINTENANCE_MODE->value => 'nullable|in:on,off',
            'app_store_status' => 'nullable|in:on,off',
            'app_store_min_version' => 'required',
            'app_store_link' => 'required|url',
            'play_store_status' => 'nullable|in:on,off',
            'play_store_min_version' => 'required',
            'play_store_link' => 'required|url',
        ];
    }
}
