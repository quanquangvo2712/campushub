<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** Model thành viên câu lạc bộ (THANHVIENCLB). */
class ClubMember extends Model
{
    public const STATUS_ACTIVE   = 'active';
    public const STATUS_PENDING  = 'pending';
    public const STATUS_INACTIVE = 'inactive';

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
        'joined_at',
        'status',
    ];

    protected $casts = [
        'is_board'  => 'boolean',
        'joined_at' => 'datetime',
    ];

    /** Quan hệ: thành viên thuộc một CLB. */
    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    /** Quan hệ: thành viên có thể liên kết với tài khoản User. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Quan hệ: thành viên được phân vào nhiều ban qua bảng pivot club_member_bans. */
    public function bans(): BelongsToMany
    {
        return $this->belongsToMany(Ban::class, 'club_member_bans')
                    ->using(ClubMemberBan::class)
                    ->withTimestamps();
    }
}
