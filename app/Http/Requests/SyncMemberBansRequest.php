<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Xác thực danh sách ban_id khi phân ban thành viên. */
class SyncMemberBansRequest extends FormRequest
{
    /** Phân quyền xử lý tại middleware. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ban_ids'   => ['nullable', 'array'],
            'ban_ids.*' => [
                'integer',
                Rule::exists('bans', 'id')->where('club_id', $this->route('clubId')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'ban_ids.array'      => 'Danh sách ban không hợp lệ.',
            'ban_ids.*.integer'  => 'ID ban phải là số nguyên.',
            'ban_ids.*.exists'   => 'Một hoặc nhiều ban không thuộc câu lạc bộ này.',
        ];
    }
}

