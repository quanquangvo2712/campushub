<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model thành viên / ban chủ nhiệm câu lạc bộ.
 */
class ClubMember extends Model
{
    protected $fillable = [
        'club_id',
        'user_id',
        'full_name',
        'position',
        'avatar',
        'email',
        'sort_order',
        'is_board',
        'academic_year',
    ];

    protected $casts = [
        'is_board' => 'boolean',
    ];

    /**
     * Quan hệ: thành viên thuộc một CLB.
     */
    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    /**
     * Quan hệ: thành viên có thể liên kết với tài khoản User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
