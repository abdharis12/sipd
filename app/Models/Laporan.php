<?php

namespace App\Models;

use App\Models\Sppd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Laporan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class, 'pengikuts', 'sppd_id');
    }
}
