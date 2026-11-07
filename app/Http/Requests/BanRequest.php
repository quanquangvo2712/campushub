<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Xác thực dữ liệu khi tạo / cập nhật ban trực thuộc CLB. */
class BanRequest extends FormRequest
{
    /** Phân quyền xử lý tại middleware. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên ban không được để trống.',
            'name.max'      => 'Tên ban không được vượt quá 100 ký tự.',
        ];
    }
}

