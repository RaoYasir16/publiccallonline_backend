<?php

namespace App\Http\Requests\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ContentSettingRequest extends FormRequest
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
            SystemSettingEnum::TERMS_AND_CONDITIONS->value => 'required',
            SystemSettingEnum::PRIVACY_POLICY->value => 'required',
            SystemSettingEnum::ABOUT_US->value => 'required',
        ];
    }
}
