<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TuyChon extends Model
{
    protected $table = 'tuy_chon';

    protected $fillable = [
        'id',
        'nhom_tuy_chon_id',
        'ten',
        'gia_them',
        'hoat_dong',
        'thu_tu'
    ];

    protected $casts = [
        'gia_them' => 'integer',
        'hoat_dong' => 'boolean'
    ];

    public function nhomTuyChon(): BelongsTo
    {
        return $this->belongsTo(
            NhomTuyChon::class,
            'nhom_tuy_chon_id'
        );
    }
}