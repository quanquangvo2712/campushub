<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/** Model ban trực thuộc câu lạc bộ (BAN). */
class Ban extends Model
{
    protected $fillable = [
        'club_id',
        'name',
        'description',
    ];

    /** Quan hệ: ban thuộc một CLB. */
    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    /** Quan hệ: ban có nhiều thành viên CLB qua bảng pivot club_member_bans. */
    public function clubMembers(): BelongsToMany
    {
        return $this->belongsToMany(ClubMember::class, 'club_member_bans')
                    ->using(ClubMemberBan::class)
                    ->withTimestamps();
    }
}
