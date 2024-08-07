<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BiayaBbm extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function sppd(): HasOne
    {
        return $this->hasOne(Sppd::class, 'sppd_id');
    }
}
