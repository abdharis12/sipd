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
        Schema::create('pengikuts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sppd_id')->constrained('sppds')->onDelete('cascade');
            $table->string('nip_pengikut');
            $table->string('nama_pengikut');
            $table->string('jabatan_pengikut');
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
        Schema::dropIfExists('pengikuts');
    }
};
