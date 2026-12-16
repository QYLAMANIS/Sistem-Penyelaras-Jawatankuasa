<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawatan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jawatan');
            $table->string('kod_jawatan')->nullable();
            $table->integer('default_pemberat')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawatan');
    }
};