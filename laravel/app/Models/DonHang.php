<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonHang extends Model
{
    protected $table = 'don_hang';

    protected $fillable = [
        'ma_don',
        'nguoi_dung_id',
        'suat_nhan_id',
        'hinh_thuc_nhan',
        'vi_tri_giao',
        'ghi_chu',
        'tong_tien',
        'phuong_thuc_thanh_toan',
        'trang_thai_thanh_toan',
        'han_thanh_toan',
        'trang_thai'
    ];

    protected $casts = [
        'tong_tien' => 'integer',
        'han_thanh_toan' => 'datetime'
    ];

    public function nguoiDung(): BelongsTo
    {
        return $this->belongsTo(
            NguoiDung::class,
            'nguoi_dung_id'
        );
    }

    public function suatNhan(): BelongsTo
    {
        return $this->belongsTo(
            SuatNhan::class,
            'suat_nhan_id'
        );
    }

    public function chiTietDon(): HasMany
    {
        return $this->hasMany(
            ChiTietDon::class,
            'don_hang_id'
        );
    }

    public function lichSuTrangThai(): HasMany
    {
        return $this->hasMany(
            LichSuTrangThai::class,
            'don_hang_id'
        );
    }

    public function thanhToan(): HasMany
    {
        return $this->hasMany(
            ThanhToan::class,
            'don_hang_id'
        );
    }
}