// database/migrations/2024_01_01_create_surats_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesyuarat_id')->constrained()->onDelete('cascade');
            $table->string('tajuk');
            $table->enum('jenis_surat', ['panggilan', 'minit', 'edaran', 'lain']);
            $table->text('catatan')->nullable();
            $table->boolean('include_agenda')->default(false);
            $table->boolean('include_attendance')->default(false);
            $table->boolean('include_minutes')->default(false);
            $table->string('file_path')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};