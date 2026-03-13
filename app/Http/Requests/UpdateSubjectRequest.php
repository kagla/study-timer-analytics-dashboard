<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '과목명을 입력해주세요.',
            'name.max' => '과목명은 최대 50자까지 입력할 수 있습니다.',
            'color.required' => '색상을 선택해주세요.',
            'color.regex' => '올바른 색상 코드를 선택해주세요.',
        ];
    }
}
