<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('biaya_bbms', function (Blueprint $table) {
            $table->id();
            $table->string('kota_tujuan');
            $table->string('liter');
            $table->string('jenis_bbm');
            $table->bigInteger('harga_bbm');
            $table->bigInteger('biaya');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biaya_bbms');
    }
};
