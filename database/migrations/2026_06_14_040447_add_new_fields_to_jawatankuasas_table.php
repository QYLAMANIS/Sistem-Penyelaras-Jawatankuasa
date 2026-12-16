<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            // Tambah 3 column baru
            $table->string('peringkat_jawatankuasa')->nullable()->after('group');
            $table->integer('pemberat_jawatankuasa')->default(1)->after('peringkat_jawatankuasa');
            $table->text('bidang_tugas')->nullable()->after('status');
            
            // OPTIONAL: Jika nak buang column lama (kategori, peranan, objektif)
            // Uncomment baris di bawah jika nak buang column lama
            // $table->dropColumn(['kategori', 'peranan', 'objektif']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jawatankuasas', function (Blueprint $table) {
            // Rollback - drop column yang ditambah
            $table->dropColumn(['peringkat_jawatankuasa', 'pemberat_jawatankuasa', 'bidang_tugas']);
            
            // OPTIONAL: Kalau ada drop column lama, restore balik
            // $table->string('kategori')->nullable();
            // $table->text('peranan')->nullable();
            // $table->text('objektif')->nullable();
        });
    }
};