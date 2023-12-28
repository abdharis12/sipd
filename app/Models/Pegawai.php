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
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pegawai extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * Get the golongan that owns the Pegawai
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */

    public function pegawai(): HasOne
    {
        return $this->hasOne(Golongan::class, 'golongan',  'pangkat_gol');
    }

    /**
     * Get the jabatan that owns the Pegawai
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jabatan(): HasOne
    {
        return $this->hasOne(Jabatan::class, 'nama_jabatan', 'jab_nama_jabatan');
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
    public function sppdDiperintah()
    {
        return $this->hasMany(Sppd::class, 'diperintah_pegawai_nama', 'nama');
    }

    public function sppdMemerintah()
    {
        return $this->hasMany(Sppd::class, 'memerintah_pegawai_nama', 'jab_nama_jabatan');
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
