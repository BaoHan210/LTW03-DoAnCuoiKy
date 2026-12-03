<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichSuTrangThai extends Model
{
    protected $table = 'lich_su_trang_thai';

    protected $fillable = [
        'don_hang_id',
        'nguoi_dung_id',
        'trang_thai_cu',
        'trang_thai_moi',
        'ghi_chu'
    ];

    public function donHang(): BelongsTo
    {
        return $this->belongsTo(
            DonHang::class,
            'don_hang_id'
        );
    }

    public function nguoiDung(): BelongsTo
    {
        return $this->belongsTo(
            NguoiDung::class,
            'nguoi_dung_id'
        );
    }
}