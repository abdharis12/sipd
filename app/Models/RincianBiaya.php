<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RincianBiaya extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function sppd(): BelongsTo
    {
        return $this->belongsTo(Sppd::class, 'sppd_id', 'id');
    }

    public function biayaharian(): BelongsTo
    {
        return $this->belongsTo(AcuanBiaya::class, 'gol_perjalanan_dinas', 'tingkat_jabatan_struktural');
    }

    public function biayabbm(): BelongsTo
    {
        return $this->belongsTo(BiayaBbm::class, 'tujuan', 'kota_tujuan');
    }

    public function inaps(): HasMany
    {
        return $this->hasMany(Inap::class, 'rincian_biaya_id', 'id');
    }
}
