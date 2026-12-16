<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
Schema::create('keahlian', function (Blueprint $table) {
    $table->id();
    $table->foreignId('staff_id')->constrained();
    $table->foreignId('peranan_id')->constrained();
    $table->integer('pemberat')->default(3); // 1-6
    $table->string('tempoh_perlantikan'); // 28-JAN-25-31-DEC-26
    $table->text('catatan')->nullable();
    $table->enum('status', ['Aktif', 'Tamat'])->default('Aktif');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('keahlian');
    }
};