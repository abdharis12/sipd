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
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rek')->unique();
            $table->string('nama_kegiatan');
            $table->string('pegawai_nama');
            $table->string('pegawai_jab_nama_jabatan');
            $table->string('ben_pegawai_nama');
            $table->string('ben_pegawai_jab_nama_jabatan');
            $table->decimal('jumlah', 20, 2)->nullable();
            $table->string('ket');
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
        Schema::dropIfExists('kegiatans');
    }
};
