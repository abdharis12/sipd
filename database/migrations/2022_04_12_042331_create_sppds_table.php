<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sppds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('biaya_bbm_id')->constrained('biaya_bbms')->onDelete('cascade');
            $table->string('no_sppd');
            $table->string('memerintah_pegawai_nama');
            $table->string('tingkat_perjalanan_dinas');
            $table->string('maksud');
            $table->string('kendaraan');
            $table->string('tempat_berangkat');
            $table->string('tempat_tujuan');
            $table->integer('lama_perjalanan');
            $table->timestamp('tgl_berangkat')->nullable();
            $table->timestamp('tgl_kembali')->nullable();
            $table->string('kegiatan_kode_rek');
            $table->timestamp('tgl_surat')->nullable();
            $table->string('ket');
            $table->unsignedBigInteger('divisi_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('full_no_sppd')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sppds');
    }
};
