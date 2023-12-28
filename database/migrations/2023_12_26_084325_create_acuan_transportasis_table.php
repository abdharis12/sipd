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
        Schema::create('acuan_transportasis', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_transportasi');
            $table->string('nama_transportasi');
            $table->string('kota_tujuan');
            $table->bigInteger('biaya_transportasi');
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
        Schema::dropIfExists('acuan_transportasis');
    }
};
