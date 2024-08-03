<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inap extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function sppd(): BelongsTo
    {
        return $this->belongsTo(Sppd::class);
    }

    public function rincian_biaya(): BelongsTo
    {
        return $this->belongsTo(RincianBiaya::class);
    }
}
