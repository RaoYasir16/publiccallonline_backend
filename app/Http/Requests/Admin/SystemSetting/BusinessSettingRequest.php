<?php

namespace App\Http\Requests\Admin\SystemSetting;

use App\Enums\SystemSettingEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BusinessSettingRequest extends FormRequest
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
            SystemSettingEnum::COMPANY_LOGO->value => 'nullable|image|mimes:jpeg,png,jpg|max:1024|dimensions:ratio=1/1',
            SystemSettingEnum::COMPANY_NAME->value => 'required|string|max:190',
            SystemSettingEnum::COMPANY_PHONE->value => 'required|string|max:190',
            SystemSettingEnum::COMPANY_EMAIL->value => 'required|email|max:190',
            SystemSettingEnum::COMPANY_WHATSAPP->value => 'required|url|max:190',
            SystemSettingEnum::COMPANY_ADDRESS->value => 'required|string|max:190',
        ];
    }
}
