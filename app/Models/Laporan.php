<?php

namespace App\Models;

use App\Models\Sppd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Laporan extends Model
{
    use HasFactory;

    public function sppd(): BelongsToMany
    {
        return $this->belongsToMany(Sppd::class, 'pengikuts', 'sppd_id');
    }
}
