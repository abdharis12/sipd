<?php

namespace App\Models;

use App\Models\Sppd;
use App\Models\Laporan;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengikut extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function sppd(): BelongsTo
    {
        return $this->belongsTo(Sppd::class, 'sppd_id');
    }

    /**
     * Get all of the pegawai for the Pengikut
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'pegawai_id');
    }

    /**
     * Get all of the laporan for the Pengikut
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }
}
