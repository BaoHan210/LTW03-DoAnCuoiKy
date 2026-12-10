<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NguoiDung extends Authenticatable
{
    protected $table = 'nguoi_dung';

    protected $primaryKey = 'id';

    protected $hidden = [
        'mat_khau',
        'password',
        'remember_token',
        'phien_ban_phien'
    ];

    public function getAuthPasswordName()
    {
        return 'mat_khau';
    }

    public function vaiTro(): BelongsTo
    {
        return $this->belongsTo(
            VaiTro::class,
            'vai_tro_id'
        );
    }
}