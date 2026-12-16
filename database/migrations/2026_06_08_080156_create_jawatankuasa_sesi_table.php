<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jawatankuasa_sesi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jawatankuasa_id')->constrained()->onDelete('cascade');
            $table->foreignId('sesi_id')->constrained()->onDelete('cascade');
            $table->foreignId('pengerusi_id')->nullable()->constrained('staff')->onDelete('set null');
            $table->foreignId('setiausaha_id')->nullable()->constrained('staff')->onDelete('set null');
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jawatankuasa_sesi');
    }
};