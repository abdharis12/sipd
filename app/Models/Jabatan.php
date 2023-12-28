<?php

namespace App\Models;

use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jabatan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * Get the pegawai associated with the Jabatan
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}
