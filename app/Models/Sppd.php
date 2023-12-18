<?php

namespace App\Models;


use App\Models\Dasar;
use App\Models\Pegawai;
use App\Models\Kegiatan;
use App\Models\Pengikut;
use App\Models\Cetaksppd;
use App\Models\Divisi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\hasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Sppd extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $dates = ['tgl_berangkat' , 'tgl_kembali'];

    // Relasi antar Tabel
    // public function pegawai()
    // {
    //     return $this->belongsToMany(Pegawai::class, 'nama', 'memerintah_pegawai_nama');
    // }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_kode_rek', 'kode_rek');
    }

    public function dasar(): HasMany
    {
        return $this->hasMany(Dasar::class, 'sppd_id');
    }

    public function pengikuts(): HasMany
    {
        return $this->hasMany(Pengikut::class, 'sppd_id');
    }


    public function cetaksppd()
    {
        return $this->hasMany(Cetaksppd::class);
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class, 'sppd_id');
    }

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }

    public function diperintahPegawai()
    {
        return $this->belongsTo(Pegawai::class, 'diperintah_pegawai_nama', 'nama');
    }

    public function memerintahPegawai()
    {
        return $this->belongsTo(Pegawai::class, 'memerintah_pegawai_nama', 'jab_nama_jabatan');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::beginTransaction();

            try {
                $model->no_sppd = static::generateNoSppd($model->divisi_id);
                $model->full_no_sppd = '094/' . str_pad($model->no_sppd, 4, '0', STR_PAD_LEFT) . '/' . $model->divisi->kode_bidang . '/' . date('Y');

                DB::commit();
            } catch (\Exception $e) {
                // Tangani exception, log, atau batalkan transaksi
                DB::rollBack();
                throw $e;
            }
        });
    }

    // Metode baru untuk menghasilkan no_sppd
    protected static function generateNoSppd($divisiId)
    {
        $maxNoSppd = static::where('divisi_id', $divisiId)->max('no_sppd') ?? 0;
        return $maxNoSppd + 1;
    }

}


