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
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Sppd extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */

    protected $casts = [
        'tgl_berangkat' => 'datetime',
        'tgl_kembali' => 'datetime',
        'tgl_surat' => 'datetime',
    ];

    // Relasi antar Tabel
    public function diperintahs()
    {
        return $this->hasMany(Diperintah::class, 'sppd_id');
    }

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

    public function memerintahPegawai()
    {
        return $this->hasOne(Pegawai::class, 'jab_nama_jabatan', 'memerintah_pegawai_nama');
    }

    /**
     * Get the rincianBiaya that owns the Sppd
     *
     * @return \Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function rincian(): hasMany
    {
        return $this->hasMany(RincianBiaya::class, 'sppd_id', 'id');
    }

    public function rincianProv(): hasMany
    {
        return $this->hasMany(RincianProv::class, 'sppd_id', 'id');
    }

    public function bbm(): BelongsTo
    {
        return $this->belongsTo(BiayaBbm::class, 'biaya_bbm_id', 'id');
    }

    // Booting the model untuk menggenerate full_no_sppd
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
                throw new \Exception('data SPPD gagal disimpan ' . $e->getMessage());
            }
        });
    }

    // Metode baru untuk menghasilkan no_sppd
    protected static function generateNoSppd($divisiId)
    {
        $maxNoSppd = static::where('divisi_id', $divisiId)->max('no_sppd') ?? 0;
        return $maxNoSppd + 1;
    }

    // Tambahkan metode untuk menggabungkan nama diperintah dan pengikut for dropdown rincian
    public function getCombinedNames()
    {
        $diperintahs = $this->diperintahs()->pluck('nama_diperintah')->toArray();
        $pengikuts = $this->pengikuts()->pluck('nama_pengikut')->toArray();

        return array_unique(array_merge($diperintahs, $pengikuts));
    }
}
