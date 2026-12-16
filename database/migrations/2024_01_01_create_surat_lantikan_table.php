<?php
// database/migrations/2024_01_01_create_surat_lantikan_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('surat_lantikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jawatankuasa_id')->constrained('jawatankuasas')->onDelete('cascade');
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->string('tajuk');
            $table->date('tarikh_lantikan');
            $table->string('rujukan')->nullable();
            $table->date('tempoh_mula');
            $table->date('tempoh_tamat')->nullable();
            $table->enum('status', ['aktif', 'tamat', 'draf'])->default('aktif');
            $table->string('file_path')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('surat_lantikan');
    }
};