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
            $table->unsignedBigInteger('sppd_id')->constrained('sppds')->onDelete('cascade');
            $table->unsignedBigInteger('acuan_biaya_id')->constrained('acuan_biayas')->onDelete('cascade');
            $table->unsignedBigInteger('diperintah_id')->constrained('diperintahs')->onDelete('cascade');
            $table->unsignedBigInteger('acuan_transportasi_id')->constrained('acuan_transportasis')->onDelete('cascade');
            $table->bigInteger('jumlah_nilai_kegiatan')->nullable();
            $table->bigInteger('biaya_kendaraan')->nullable();
            $table->string('nama_yang_berpergian');
            $table->string('nama_menyetujui');
            $table->string('nama_menerima');
            $table->string('nama_bendahara');
            $table->string('nama_verifikator');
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
