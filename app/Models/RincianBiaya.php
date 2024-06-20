<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RincianBiaya extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function pegawais(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'nama_yang_berpergian');
    }

    public function sppd(): BelongsTo
    {
        return $this->belongsTo(Sppd::class, 'sppd_id', 'id');
    }

    public function acuans(): HasMany
    {
        return $this->hasMany(AcuanBiaya::class, 'acuan_gol_pd');
    }

    public function golongans(): HasMany
    {
        return $this->hasMany(Golongan::class, 'pangkat_yang_berpergian');
    }
}
