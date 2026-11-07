<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Model câu lạc bộ. */
class Club extends Model
{
    public const STATUS_ACTIVE   = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_PENDING  = 'pending';

    protected $fillable = [
        'club_category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'logo',
        'cover_image',
        'phone',
        'email',
        'facebook_url',
        'founded_year',
        'status',
        'member_count',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /** Quan hệ: CLB thuộc một thể loại. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ClubCategory::class, 'club_category_id');
    }

    /** Quan hệ: CLB có nhiều thành viên. */
    public function members(): HasMany
    {
        return $this->hasMany(ClubMember::class);
    }

    /** Quan hệ: CLB có nhiều ban trực thuộc. */
    public function bans(): HasMany
    {
        return $this->hasMany(Ban::class);
    }

    /** Lấy riêng danh sách ban chủ nhiệm (is_board = true), sắp xếp theo sort_order. */
    public function boardMembers(): HasMany
    {
        return $this->hasMany(ClubMember::class)
                    ->where('is_board', true)
                    ->orderBy('sort_order');
    }

    /** Scope lọc CLB đang hoạt động. */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /** Scope lọc CLB chờ duyệt. */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /** Scope lọc CLB bị khoá. */
    public function scopeInactive($query)
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }
}
