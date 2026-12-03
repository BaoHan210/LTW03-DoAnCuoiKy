<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class NhomTuyChon extends Model
{
    protected $table = 'nhom_tuy_chon';

    protected $fillable = [
        'id',
        'ten',
        'mo_ta',
        'hoat_dong'
    ];

    protected $casts = [
        'hoat_dong' => 'boolean'
    ];

    public function tuyChon(): HasMany
    {
        return $this->hasMany(
            TuyChon::class,
            'nhom_tuy_chon_id'
        );
    }

    public function mon(): BelongsToMany
    {
        return $this->belongsToMany(
            Mon::class,
            'mon_nhom_tuy_chon',
            'nhom_tuy_chon_id',
            'mon_id'
        )->withPivot([
            'bat_buoc',
            'so_luong_toi_thieu',
            'so_luong_toi_da',
            'thu_tu'
        ])->withTimestamps();
    }
}