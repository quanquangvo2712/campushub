<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request xác thực tham số tìm kiếm & lọc danh sách CLB.
 * Dùng cho GET /clubs (không phải CRUD nên chỉ cần sanitize đầu vào).
 */
class ClubSearchRequest extends FormRequest
{
    /**
     * Sinh viên (bất kỳ ai) đều được phép xem danh sách CLB.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Từ khoá tìm kiếm: tối đa 100 ký tự
            'search'      => ['nullable', 'string', 'max:100'],
            // ID thể loại phải là số nguyên dương hợp lệ
            'category_id' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'search.max'          => 'Từ khoá tìm kiếm không được vượt quá 100 ký tự.',
            'category_id.integer' => 'Thể loại không hợp lệ.',
        ];
    }
}
