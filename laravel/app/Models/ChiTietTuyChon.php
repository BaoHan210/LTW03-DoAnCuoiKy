<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiTietTuyChon extends Model
{
    protected $table = 'chi_tiet_tuy_chon';

    protected $fillable = [
        'chi_tiet_don_id',
        'tuy_chon_id',
        'ten_tuy_chon',
        'gia_cong_them'
    ];

    protected $casts = [
        'gia_cong_them' => 'integer'
    ];

    public function chiTietDon(): BelongsTo
    {
        return $this->belongsTo(
            ChiTietDon::class,
            'chi_tiet_don_id'
        );
    }

    public function tuyChon(): BelongsTo
    {
        return $this->belongsTo(
            TuyChon::class,
            'tuy_chon_id'
        );
    }
}