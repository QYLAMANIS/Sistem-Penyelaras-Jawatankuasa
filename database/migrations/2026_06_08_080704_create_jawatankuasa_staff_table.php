<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jawatankuasa_staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jawatankuasa_id')->constrained('jawatankuasas')->onDelete('cascade');
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->foreignId('sesi_id')->nullable()->constrained('sesis')->onDelete('set null');
            $table->string('peranan')->default('ahli');
            $table->decimal('pemberat', 5, 2)->default(1.00);
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jawatankuasa_staff');
    }
};