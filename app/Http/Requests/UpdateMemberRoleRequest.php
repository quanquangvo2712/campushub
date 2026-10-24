<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request xác thực dữ liệu khi Club Manager cập nhật
 * chức vụ (position) và vai trò ban chủ nhiệm (is_board) của thành viên.
 */
class UpdateMemberRoleRequest extends FormRequest
{
    /** Phân quyền sẽ được xử lý tại Controller/Middleware. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'position'      => ['required', 'string', 'max:100'],
            'is_board'      => ['required', 'boolean'],
            'sort_order'    => ['nullable', 'integer', 'min:0', 'max:99'],
            'academic_year' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'position.required'   => 'Chức vụ không được để trống.',
            'position.max'        => 'Chức vụ không được vượt quá 100 ký tự.',
            'is_board.required'   => 'Vui lòng chọn vai trò ban chủ nhiệm.',
            'is_board.boolean'    => 'Giá trị vai trò không hợp lệ.',
            'sort_order.integer'  => 'Thứ tự phải là số nguyên.',
            'sort_order.min'      => 'Thứ tự không được âm.',
            'sort_order.max'      => 'Thứ tự tối đa là 99.',
        ];
    }

    /**
     * Chuẩn hoá kiểu dữ liệu trước khi validate.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['is_board' => $this->boolean('is_board')]);
    }
}
