<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuKien extends Model
{
    protected $table = 'su_kiens';

    protected $primaryKey = 'MaSuKien';

    protected $fillable = [
        'TenSuKien',
        'MoTa',
        'URLAnhNen',
        'DiaDiem',
        'SoLuongToiDa',
        'ThoiGianMoDangKy',
        'ThoiGianDongDangKy',
        'ThoiGianBatDau',
        'ThoiGianKetThuc',
        'TrangThai',
        'MaCLB',
        'MaDanhMucSuKien',
        'DaDanhDau',
    ];

    protected function casts(): array
    {
        return [
            'SoLuongToiDa' => 'integer',
            'MaCLB' => 'integer',
            'MaDanhMucSuKien' => 'integer',
            'ThoiGianMoDangKy' => 'datetime',
            'ThoiGianDongDangKy' => 'datetime',
            'ThoiGianBatDau' => 'datetime',
            'ThoiGianKetThuc' => 'datetime',
            'DaDanhDau' => 'boolean',
        ];
    }
}
