<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('peranan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_peranan')->unique();
            $table->string('kategori')->default('Jawatankuasa');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        
        // Insert default peranan options
        DB::table('peranan')->insert([
            ['nama_peranan' => 'Pengerusi', 'kategori' => 'Jawatankuasa', 'sort_order' => 1, 'is_active' => true],
            ['nama_peranan' => 'Timbalan Pengerusi', 'kategori' => 'Jawatankuasa', 'sort_order' => 2, 'is_active' => true],
            ['nama_peranan' => 'Setiausaha', 'kategori' => 'Teras', 'sort_order' => 3, 'is_active' => true],
            ['nama_peranan' => 'Penolong Setiausaha', 'kategori' => 'Teras', 'sort_order' => 4, 'is_active' => true],
            ['nama_peranan' => 'Ahli Jawatankuasa', 'kategori' => 'Teras', 'sort_order' => 5, 'is_active' => true],
            ['nama_peranan' => 'Felo', 'kategori' => 'Lain-lain', 'sort_order' => 10, 'is_active' => true],
            ['nama_peranan' => 'Penyelaras', 'kategori' => 'Lain-lain', 'sort_order' => 11, 'is_active' => true],
            ['nama_peranan' => 'Juruaudit', 'kategori' => 'Lain-lain', 'sort_order' => 12, 'is_active' => true],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peranan');  // ← TUKAR ke 'peranan'
    }
};