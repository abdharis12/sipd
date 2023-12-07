<?php

namespace App\Models;

use App\Models\Sppd;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\hasMany;

class Kegiatan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

// relasi antar tabel
    public function pegawai()
    {
        return $this->belongsToMany(Pegawai::class, 'pegawai_nama', 'nama');
    }

    public function sppds()
    {
        return $this->hasMany(Sppd::class, 'kegiatan_kode_rek', 'kode_rek');
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($kegiatan) {
            // Hapus relasi yang terkait sebelum model utama dihapus
            $kegiatan->sppds()->delete();
        });
    }

}
