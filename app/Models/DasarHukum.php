<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DasarHukum extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * Get all of the dasar for the DasarHukum
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function dasar(): HasMany
    {
        return $this->hasMany(Dasar::class);
    }
}
