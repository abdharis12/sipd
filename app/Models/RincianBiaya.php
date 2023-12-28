<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RincianBiaya extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function pegawais(){
        return $this->hasMany(Pegawai::class, 'nama_yang_berpergian');
    }

    public function sppd(){
        return $this->hasOne(Sppd::class, 'sppd_id');
    }

    public function acuans(){
        return $this->hasMany(AcuanBiaya::class, 'acuan_gol_pd');
    }

    public function golongans(){
        return $this->hasMany(Golongan::class, 'pangkat_yang_berpergian');
    }

}
