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
        Schema::create('panjar_sppds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rincian_biaya_id')->constrained('rincian_biayas')->onDelete('cascade');
            $table->bigInteger('jumlah_rincian');
            $table->bigInteger('nominal_panjar')->nullable();
            $table->bigInteger('sisa')->nullable();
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
        Schema::dropIfExists('panjar_sppds');
    }
};
