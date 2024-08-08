<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InapProv extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function sppd(): BelongsTo
    {
        return $this->belongsTo(Sppd::class);
    }

    public function rincianProv(): BelongsTo
    {
        return $this->belongsTo(RincianProv::class, 'rincian_prov_id', 'id');
    }
}
