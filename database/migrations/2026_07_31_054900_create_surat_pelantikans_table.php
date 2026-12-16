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
        Schema::create('surat_pelantikans', function (Blueprint $table) {
            $table->id();
            $table->string('no_rujukan')->unique();
            $table->string('tajuk');
            $table->foreignId('jawatankuasa_id')->constrained('jawatankuasas')->onDelete('cascade');
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->string('peranan');
            $table->string('pengerusi')->nullable();
            $table->string('setiausaha')->nullable();
            $table->string('timbalan_pengerusi')->nullable();
            $table->json('ahli_biasa')->nullable();
            $table->json('ahli_eksekutif')->nullable();
            $table->date('tarikh_lantikan');
            $table->date('tarikh_tamat')->nullable();
            $table->string('tempat')->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status', ['draf', 'diterbitkan', 'ditandatangani'])->default('draf');
            $table->foreignId('ditandatangani_oleh')->nullable()->constrained('staff')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_pelantikans');
    }
};