<?php

namespace App\Models;

use App\Models\Sppd;
use App\Models\Jabatan;
use App\Models\Golongan;
use App\Models\Kegiatan;
use App\Models\Pengikut;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pegawai extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * Get the golongan that owns the Pegawai
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function golongan(): BelongsTo
    {
        return $this->belongsTo(Golongan::class);
    }

    /**
     * Get the jabatan that owns the Pegawai
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    /**
     * Get the pegawai that owns the Pegawai
     *
     * @return \Illuminate\Database\Eloquent\Relations\hasOne
     */
    public function kegiatan()
    {
        return $this->hasOne(Kegiatan::class, 'pegawai_nama', 'nama');
    }

    /**
     * Get all of the sppds for the Pegawai
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function sppd(): HasOne
    {
        return $this->hasOne(Sppd::class, 'memerintah_pegawai_nama', 'nama');
    }

    /**
     * Get the pengikut that owns the Pegawai
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function pengikut(): BelongsTo
    {
        return $this->belongsTo(Pengikut::class, 'pegawai_id');
    }
}
