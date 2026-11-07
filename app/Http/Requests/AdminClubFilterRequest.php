<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Xác thực tham số bộ lọc trang danh sách CLB dành cho Admin. */
class AdminClubFilterRequest extends FormRequest
{
    /** Phân quyền Admin sẽ xử lý tại middleware. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['nullable', Rule::in(['all', 'active', 'inactive', 'pending'])],
            'search' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in'     => 'Trạng thái lọc không hợp lệ.',
            'search.max'    => 'Từ khoá tìm kiếm không vượt quá 100 ký tự.',
        ];
    }
}
