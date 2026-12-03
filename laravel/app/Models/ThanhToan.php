<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThanhToan extends Model
{
    protected $table = 'thanh_toan';

    protected $fillable = [
        'don_hang_id',
        'cong_thanh_toan',
        'ma_yeu_cau',
        'ma_don_momo',
        'ma_giao_dich_momo',
        'so_tien',
        'trang_thai',
        'ma_ket_qua',
        'thong_bao',
        'thoi_gian_thanh_toan'
    ];

    protected $casts = [
        'so_tien' => 'integer',
        'thoi_gian_thanh_toan' => 'datetime'
    ];

    public function donHang(): BelongsTo
    {
        return $this->belongsTo(
            DonHang::class,
            'don_hang_id'
        );
    }
}