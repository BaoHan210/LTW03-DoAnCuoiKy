<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuatNhan extends Model
{
    protected $table = 'suat_nhan';

    protected $fillable = [
        'ngay_nhan',
        'gio_bat_dau',
        'gio_ket_thuc',
        'so_don_toi_da',
        'so_don_da_dat',
        'trang_thai'
    ];

    protected $casts = [
        'ngay_nhan' => 'date:Y-m-d',
        'so_don_toi_da' => 'integer',
        'so_don_da_dat' => 'integer'
    ];

    public function donHang(): HasMany
    {
        return $this->hasMany(
            DonHang::class,
            'suat_nhan_id'
        );
    }
}