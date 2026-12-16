<?php
// database/migrations/2026_07_27_xxxxxx_create_surat_pelantikan_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_pelantikan', function (Blueprint $table) {
            $table->id();
            $table->string('no_rujukan')->unique();
            $table->string('tajuk');
            $table->string('jawatankuasa_id');
            $table->string('pengerusi');
            $table->string('timbalan_pengerusi')->nullable();
            $table->string('setiausaha');
            $table->json('ahli_biasa')->nullable();
            $table->json('ahli_eksekutif')->nullable();
            $table->date('tarikh_lantikan');
            $table->date('tarikh_tamat')->nullable();
            $table->string('tempat')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['draf', 'diterbitkan', 'ditandatangani'])->default('draf');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_pelantikan');
    }
};