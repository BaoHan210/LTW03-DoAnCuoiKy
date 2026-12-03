<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DanhMuc extends Model
{
    protected $table = 'danh_muc';

    protected $fillable = [
        'ten',
        'mo_ta',
        'thu_tu',
        'hoat_dong'
    ];

    protected $casts = [
        'hoat_dong' => 'boolean'
    ];

    public function mon(): HasMany
    {
        return $this->hasMany(
            Mon::class,
            'danh_muc_id'
        );
    }
}