<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model thể loại câu lạc bộ.
 */
class ClubCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
    ];

    /**
     * Quan hệ: một thể loại có nhiều CLB.
     */
    public function clubs(): HasMany
    {
        return $this->hasMany(Club::class);
    }
}
