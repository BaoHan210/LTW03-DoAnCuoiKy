<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Mon extends Model
{
    protected $table = 'mon';

    protected $fillable = [
        'id',
        'danh_muc_id',
        'ma_mon',
        'ten',
        'mo_ta',
        'gia',
        'hinh_anh',
        'tinh_trang'
    ];

    protected $casts = [
        'gia' => 'integer'
    ];

    public function danhMuc(): BelongsTo
    {
        return $this->belongsTo(
            DanhMuc::class,
            'danh_muc_id'
        );
    }

    public function nhomTuyChon(): BelongsToMany
    {
        return $this->belongsToMany(
            NhomTuyChon::class,
            'mon_nhom_tuy_chon',
            'mon_id',
            'nhom_tuy_chon_id'
        )->withPivot([
            'bat_buoc',
            'so_luong_toi_thieu',
            'so_luong_toi_da',
            'thu_tu'
        ])->withTimestamps();
    }
}