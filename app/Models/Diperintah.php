<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diperintah extends Model
{
    use HasFactory;

    protected $table = 'diperintahs';
    protected $guarded = ['id'];

    public function sppd(){
        return $this->belongsTo(Sppd::class, 'sppd_id', 'id');
    }

    public function pegawai(){
        return $this->hasOne(Pegawai::class);
    }

    public function acuanbiaya(){
        return $this->hasOne(Acuanbiaya::class, 'acuan_biaya_id', 'id');
    }

    public function acuantransportasi(){
        return $this->hasOne(Acuantransportasi::class, 'acuan_transportasi_id', 'id');
    }
}
