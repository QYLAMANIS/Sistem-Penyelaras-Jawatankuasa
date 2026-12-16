<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawatan_tersedia', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jawatan'); // e.g., Pengerusi, Setiausaha, etc.
            $table->string('kategori'); // Akademik, Pengurusan, Teknikal, Pentadbiran
            $table->integer('pemberat_default'); // 1-5
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawatan_tersedia');
    }
};