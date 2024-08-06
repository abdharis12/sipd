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
        Schema::create('rincian_biayas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppd_id')->constrained('sppds')->onDelete('cascade');
            // $table->foreignId('biaya_bbm_id')->constrained('biaya_bbms')->onDelete('cascade');
            $table->string('nama');
            $table->string('no_rek')->nullable();
            $table->string('kode_rek_kegiatan');
            $table->string('gol_perjalanan_dinas');
            $table->bigInteger('uang_harian');
            $table->integer('selama_hari');
            $table->bigInteger('total_uang_harian');
            $table->string('tingkat_jabatan')->nullable();
            $table->bigInteger('uang_malam')->nullable();
            $table->bigInteger('malam_inap')->nullable();
            $table->bigInteger('total_inap')->nullable();
            $table->string('tujuan');
            $table->string('jenisbbm');
            $table->string('literasi');
            $table->bigInteger('hargabbm');
            $table->bigInteger('biaya_bbm');
            $table->bigInteger('jumlah');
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
        Schema::dropIfExists('rincian_biayas');
    }
};
