<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',
            'avatar' => 'nullable|image|max:2048',
            'sport_type' => 'required|in:1,2',
            'win_streak' => 'integer|min:0',
            'total_hits' => 'integer|min:0',
            'total_plans' => 'integer|min:0',
            'hit_rate' => 'numeric|min:0|max:100',
            'expertise' => 'nullable|string|max:255',
            'predict_type' => 'nullable|string|max:50',
            'rank' => 'integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '专家名称不能为空',
            'sport_type.required' => '请选择类型',
        ];
    }
}
