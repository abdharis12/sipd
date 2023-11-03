<?php

namespace App\Models;

use App\Models\Sppd;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kegiatan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

// relasi antar tabel
    public function pegawai()
    {
        return $this->belongsToMany(Pegawai::class, 'pegawai_nama', 'nama');
    }

    /**
         * Get the sppd that owns the Kegiatan
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
         */
        public function sppd(): BelongsTo
        {
            return $this->belongsTo(Sppd::class, 'kode_rek');
        }

}
