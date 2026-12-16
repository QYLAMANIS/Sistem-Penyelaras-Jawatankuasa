<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sesis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sesi');
            $table->integer('tahun');
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('tidak_aktif');
            $table->date('tarikh_mula')->nullable();
            $table->date('tarikh_tamat')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sesis');
    }
};