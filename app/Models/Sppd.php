<?php

namespace App\Models;


use App\Models\Dasar;
use App\Models\Pegawai;
use App\Models\Kegiatan;
use App\Models\Pengikut;
use App\Models\Cetaksppd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\hasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Sppd extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $dates = ['tgl_berangkat' , 'tgl_kembali'];

    // Relasi antar Tabel
    public function pegawai()
    {
        return $this->belongsToMany(Pegawai::class, 'nama', 'memerintah_pegawai_nama');
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_kode_rek', 'kode_rek');
    }

    public function dasar(): HasMany
    {
        return $this->hasMany(Dasar::class, 'sppd_id');
    }

    public function pengikuts(): HasMany
    {
        return $this->hasMany(Pengikut::class, 'sppd_id');
    }


    public function cetaksppd()
    {
        return $this->hasMany(Cetaksppd::class);
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'sppd_id');
    }

}


