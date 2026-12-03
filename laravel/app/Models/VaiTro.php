<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VaiTro extends Model
{
    protected $table = 'vai_tro';

    protected $primaryKey = 'id';

    public function nguoiDung(): HasMany
    {
        return $this->hasMany(
            NguoiDung::class,
            'vai_tro_id'
        );
    }
}