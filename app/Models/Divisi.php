<?php

namespace App\Models;

use App\Models\Sppd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Divisi extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function sppds (){
        return $this->hasMany(Sppd::class);
    }
}
