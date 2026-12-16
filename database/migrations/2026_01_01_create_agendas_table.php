<?php
// database/migrations/2026_01_01_create_agendas_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('reference_no')->unique();
            $table->string('department');
            $table->string('faculty');
            $table->date('meeting_date');
            $table->time('meeting_time');
            $table->string('venue');
            $table->string('chairperson')->nullable();
            $table->integer('sequence_number');
            $table->year('year');
            $table->json('items')->nullable(); // Agenda items as JSON
            $table->text('description')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();
        });

        Schema::create('agenda_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->constrained()->onDelete('cascade');
            $table->string('item_number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('sub_items')->nullable();
            $table->integer('level')->default(1);
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('meeting_minutes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->constrained()->onDelete('cascade');
            $table->string('minutes_reference')->nullable();
            $table->text('content')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('meeting_minutes');
        Schema::dropIfExists('agenda_items');
        Schema::dropIfExists('agendas');
    }
};