<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model câu lạc bộ.
 */
class Club extends Model
{
    protected $fillable = [
        'club_category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'logo',
        'email',
        'facebook_url',
        'founded_year',
        'status',
        'member_count',
    ];

    /**
     * Quan hệ: CLB thuộc một thể loại.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ClubCategory::class, 'club_category_id');
    }

    /**
     * Quan hệ: CLB có nhiều thành viên/ban chủ nhiệm.
     */
    public function members(): HasMany
    {
        return $this->hasMany(ClubMember::class);
    }

    /**
     * Lấy riêng danh sách ban chủ nhiệm (is_board = true), sắp xếp theo sort_order.
     */
    public function boardMembers(): HasMany
    {
        return $this->hasMany(ClubMember::class)
                    ->where('is_board', true)
                    ->orderBy('sort_order');
    }

    /**
     * Scope lọc CLB đang hoạt động.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
