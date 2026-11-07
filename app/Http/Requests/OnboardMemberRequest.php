<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Xác thực dữ liệu tiếp nhận thành viên mới vào CLB (UC7). */
class OnboardMemberRequest extends FormRequest
{
    /** Phân quyền xử lý tại middleware. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'    => ['nullable', 'integer', 'exists:users,id'],
            'full_name'  => ['required', 'string', 'max:150'],
            'email'      => ['nullable', 'email', 'max:150'],
            'position'   => ['nullable', 'string', 'max:100'],
            'is_board'   => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99'],
            'joined_at'  => ['nullable', 'date'],
            'status'     => ['nullable', 'in:active,inactive,pending'],
            'ban_ids'    => ['nullable', 'array'],
            'ban_ids.*'  => [
                'integer',
                Rule::exists('bans', 'id')->where('club_id', $this->route('clubId')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Họ tên thành viên không được để trống.',
            'full_name.max'      => 'Họ tên không được vượt quá 150 ký tự.',
            'user_id.exists'     => 'Tài khoản người dùng không tồn tại.',
            'email.email'        => 'Địa chỉ email không hợp lệ.',
            'status.in'          => 'Trạng thái không hợp lệ.',
            'ban_ids.array'      => 'Danh sách ban không hợp lệ.',
            'ban_ids.*.integer'  => 'ID ban phải là số nguyên.',
            'ban_ids.*.exists'   => 'Một hoặc nhiều ban không thuộc câu lạc bộ này.',
        ];
    }

    /** Chuẩn hoá kiểu dữ liệu trước khi validate. */
    protected function prepareForValidation(): void
    {
        $this->merge(['is_board' => $this->boolean('is_board')]);
    }
}

