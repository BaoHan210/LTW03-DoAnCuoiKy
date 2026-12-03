<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChiTietDon extends Model
{
    protected $table = 'chi_tiet_don';

    protected $fillable = [
        'don_hang_id',
        'mon_id',
        'ten_mon',
        'so_luong',
        'gia_mon',
        'gia_tuy_chon',
        'don_gia',
        'thanh_tien',
        'ghi_chu'
    ];

    protected $casts = [
        'so_luong' => 'integer',
        'gia_mon' => 'integer',
        'gia_tuy_chon' => 'integer',
        'don_gia' => 'integer',
        'thanh_tien' => 'integer'
    ];

    public function donHang(): BelongsTo
    {
        return $this->belongsTo(
            DonHang::class,
            'don_hang_id'
        );
    }

    public function mon(): BelongsTo
    {
        return $this->belongsTo(
            Mon::class,
            'mon_id'
        );
    }

    public function chiTietTuyChon(): HasMany
    {
        return $this->hasMany(
            ChiTietTuyChon::class,
            'chi_tiet_don_id'
        );
    }
}