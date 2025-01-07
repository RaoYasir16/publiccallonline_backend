<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class FreelancerCategoryRequest extends FormRequest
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
        $validationRules = [
            'name' => 'required|string',
            'icon' => 'required|image|mimes:jpeg,png,jpg|max:1024|dimensions:ratio=1/1',
        ];

        if ($this->freelancer_category) {
            $validationRules['icon'] = 'nullable|image|mimes:jpeg,png,jpg|max:1024|dimensions:ratio=1/1';
        }

        return $validationRules;
    }
}
