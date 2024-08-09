<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RincianProv extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class);
    }

    public function inaps(): HasMany
    {
        return $this->hasMany(InapProv::class, 'rincian_prov_id', 'id');
    }

    public function transport(): BelongsTo
    {
        return $this->belongsTo(AcuanTransportasi::class, 'acuan_transportasi_id', 'id');
    }
}
