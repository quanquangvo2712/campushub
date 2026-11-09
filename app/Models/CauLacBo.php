<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CauLacBo extends Model
{
    protected $table = 'cau_lac_bos';

    protected $primaryKey = 'MaCLB';

    public $timestamps = false;

    protected $fillable = [
        'TenCLB',
        'MoTa',
        'Email',
        'SDT',
        'TrangThai',
        'URLLogo',
        'URLAnhNen',
        'MaDanhMucCLB',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $cauLacBo): void {
            $cauLacBo->NgayTao ??= now();
        });
    }

    protected function casts(): array
    {
        return [
            'MaDanhMucCLB' => 'integer',
            'NgayTao' => 'datetime',
        ];
    }
}
