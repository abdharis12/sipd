<?php

namespace App\Models;

use App\Models\Sppd;
use App\Models\Cetaksppd;
use App\Models\DasarHukum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dasar extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * Get the sppd that owns the Dasar
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sppd(): BelongsTo
    {
        return $this->belongsTo(Sppd::class, 'sppd_id');
    }

    public function cetaksppd()
    {
        return $this->belongsTo(Cetaksppd::class);
    }

    /**
     * The dasarhukum that belong to the Dasar
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function dasarhukum(): BelongsToMany
    {
        return $this->belongsToMany(DasarHukum::class);
    }
}
