<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('committee_staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jawatankuasa_id')->constrained()->onDelete('cascade');
            $table->foreignId('staff_id')->constrained()->onDelete('cascade');
            $table->string('role')->default('ahli');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('committee_staff');
    }
};