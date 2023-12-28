<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcuanBiaya extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function rincian_biaya(){
        return $this->belongsTo(RincianBiaya::class);
    }
}
