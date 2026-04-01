<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'expert_id' => 'required|exists:experts,id',
            'sport_type' => 'required|in:1,2',
            'title' => 'required|string|max:255',
            'match_name' => 'nullable|string|max:50',
            'match_time' => 'nullable|date',
            'home_team' => 'required|string|max:50',
            'home_logo' => 'nullable|image|max:2048',
            'away_team' => 'required|string|max:50',
            'away_logo' => 'nullable|image|max:2048',
            'content' => 'nullable|string',
            'predict_type' => 'nullable|string|max:50',
            'handicap' => 'nullable|string|max:50',
            'status' => 'in:0,1,2',
        ];
    }

    public function messages(): array
    {
        return [
            'expert_id.required' => '请选择关联专家',
            'title.required' => '方案标题不能为空',
            'home_team.required' => '主队不能为空',
            'away_team.required' => '客队不能为空',
        ];
    }
}
