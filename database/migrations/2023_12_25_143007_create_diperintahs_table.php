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
        Schema::create('diperintahs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sppd_id')->constrained('sppds')->onDelete('cascade');
            $table->foreignId('acuan_biaya_id')->constrained('acuan_biayas')->onDelete('cascade');
            $table->unsignedBigInteger('acuan_trasportasi_id')->constrained('acuan_transportasis')->onDelete('cascade');
            $table->string('nip_diperintah');
            $table->string('nama_diperintah');
            $table->string('pangkat_gol_diperintah');
            $table->string('jabatan_diperintah');
            $table->integer('no_rek')->nullable();
            $table->string('gol_perjalanan_dinas');
            $table->bigInteger('uang_harian');
            $table->integer('selama_hari');
            $table->bigInteger('total_uang_harian');
            $table->string('transport_diperintah');
            $table->string('diperintah_kota_asal');
            $table->string('diperintah_kota_tujuan');
            $table->bigInteger('acuan_biaya_biaya_transportasi');
            $table->string('tingkat_struktural_diperintah');
            $table->integer('acuan_biaya_penginapan');
            $table->bigInteger('malam_inap');
            $table->bigInteger('total_inap');
            $table->bigInteger('persen');
            $table->bigInteger('jumlah_diperintah');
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
        Schema::dropIfExists('diperintahs');
    }
};
