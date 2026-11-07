<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/** Pivot model cho bảng liên kết club_member_bans (THANHVIEN_BAN). */
class ClubMemberBan extends Pivot
{
    public $table = 'club_member_bans';

    public $incrementing = true;    // Bảng có cột id riêng

    /** Quan hệ: pivot thuộc về một thành viên CLB. */
    public function clubMember(): BelongsTo
    {
        return $this->belongsTo(ClubMember::class);
    }

    /** Quan hệ: pivot thuộc về một ban. */
    public function ban(): BelongsTo
    {
        return $this->belongsTo(Ban::class);
    }
}

