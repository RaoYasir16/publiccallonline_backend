<?php

namespace App\Http\Requests\Admin;

use App\Enums\Freelancer\RequestStatusEnum;
use App\Enums\StatusEnum;
use App\Enums\User\UserTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class FreelancerProfileUpdateRequest extends FormRequest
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
            'status' => 'required|in:' . implode(',', array_column(RequestStatusEnum::profileUpdateCases(), 'value')),
        ];
    }
}
