<?php

namespace App\Models;

use App\Models\Sppd;
use App\Models\Dasar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cetaksppd extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function sppd()
    {
        return $this->belongsTo(Sppd::class);
    }

    public function dasar()
    {
        return $this->belongsTo(Dasar::class);
    }
}
