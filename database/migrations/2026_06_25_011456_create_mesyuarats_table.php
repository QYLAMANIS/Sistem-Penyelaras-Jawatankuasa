<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesyuarats', function (Blueprint $table) {
            $table->id();
            $table->string('tajuk');
            $table->enum('jenis', ['biasa', 'agung', 'khas', 'jawatankuasa']);
            $table->date('tarikh');
            $table->time('masa');
            $table->string('tempat');
            $table->enum('status', ['akan_datang', 'sedang_berlangsung', 'selesai', 'ditunda'])->default('akan_datang');
            $table->string('path_surat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesyuarats');
    }
};