<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcuanTransportasi extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'acuan_transportasis';

    public function rincian(): BelongsTo
    {
        return $this->belongsTo(RincianBiaya::class, 'rincian_biaya_id', 'id');
    }

    public function kota(): HasMany
    {
        return $this->hasMany(Kota::class, 'kota_id', 'id');
    }
}
